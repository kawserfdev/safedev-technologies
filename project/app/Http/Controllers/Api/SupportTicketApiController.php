<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\License;
use App\Services\TicketLicenseInspector;
use App\Support\CustomerMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * Support tickets opened from a customer's own site (theme / script admin panel).
 * Auth: license key + the site's domain. A site only ever sees tickets it opened itself.
 */
class SupportTicketApiController extends Controller
{
    private const PRIORITIES = ['low', 'medium', 'high'];

    public function status(Request $request): JsonResponse
    {
        if (!$ctx = $this->context($request)) {
            return $this->unauthorized();
        }
        $check = TicketLicenseInspector::inspect($ctx['license'], $ctx['domain']);

        return response()->json([
            'ok'      => true,
            'domain'  => $ctx['domain'],
            'license' => [
                'valid'       => $check['valid'],
                'state'       => $check['state'],
                'label'       => $check['label'],
                'product'     => $ctx['license']->product?->name,
                'expiry_date' => optional($ctx['license']->expiry_date)->toDateString() ?? 'lifetime',
            ],
            'open_tickets' => $this->scope($ctx)->where('status', '!=', 'closed')->count(),
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        if (!$ctx = $this->context($request)) {
            return $this->unauthorized();
        }

        $tickets = $this->scope($ctx)
            ->orderByDesc('updated_at')
            ->limit(min(100, max(1, (int) $request->input('limit', 50))))
            ->get()
            ->map(fn ($t) => $this->ticketPayload($t));

        return response()->json(['ok' => true, 'tickets' => $tickets]);
    }

    public function store(Request $request): JsonResponse
    {
        if (!$ctx = $this->context($request)) {
            return $this->unauthorized();
        }

        $v = Validator::make($request->all(), [
            'subject'  => 'required|string|max:200',
            'message'  => 'required|string|max:10000',
            'priority' => 'nullable|in:' . implode(',', self::PRIORITIES),
            'name'     => 'nullable|string|max:120',
            'email'    => 'nullable|email|max:191',
            'site_url' => 'nullable|string|max:255',
        ]);
        if ($v->fails()) {
            return $this->fail($v->errors()->first());
        }

        $id = DB::table('tickets')->insertGetId([
            'user_id'       => $ctx['license']->user_id,
            'subject'       => $this->clean($request->subject),
            'message'       => $this->clean($request->message),
            'priority'      => $request->input('priority', 'medium'),
            'status'        => 'pending',
            'source'        => 'remote',
            'license_id'    => $ctx['license']->id,
            'remote_domain' => $ctx['domain'],
            'remote_url'    => $this->clean((string) $request->input('site_url')) ?: null,
            'contact_name'  => $this->clean((string) $request->input('name')) ?: null,
            'contact_email' => $request->input('email') ?: null,
            'client_ip'     => $request->ip(),
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        $this->notifyAdmins($id, $ctx);

        return response()->json([
            'ok'      => true,
            'message' => 'Ticket created.',
            'ticket'  => $this->ticketPayload(DB::table('tickets')->find($id)),
        ], 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        if (!$ctx = $this->context($request)) {
            return $this->unauthorized();
        }
        if (!$ticket = $this->scope($ctx)->where('id', $id)->first()) {
            return $this->fail('Ticket not found.', 404);
        }

        return response()->json([
            'ok'       => true,
            'ticket'   => $this->ticketPayload($ticket),
            'messages' => $this->messages($ticket),
        ]);
    }

    public function reply(Request $request, int $id): JsonResponse
    {
        if (!$ctx = $this->context($request)) {
            return $this->unauthorized();
        }
        if (!$ticket = $this->scope($ctx)->where('id', $id)->first()) {
            return $this->fail('Ticket not found.', 404);
        }

        $v = Validator::make($request->all(), [
            'message' => 'required|string|max:10000',
            'name'    => 'nullable|string|max:120',
        ]);
        if ($v->fails()) {
            return $this->fail($v->errors()->first());
        }

        DB::table('ticket_replies')->insert([
            'ticket_id'   => $ticket->id,
            'user_id'     => $ticket->user_id,
            'admin_id'    => null,
            'author_name' => $this->clean((string) $request->input('name')) ?: ($ticket->contact_name ?: null),
            'message'     => $this->clean($request->message),
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
        DB::table('tickets')->where('id', $ticket->id)->update(['status' => 'open', 'updated_at' => now()]);

        $ticket = DB::table('tickets')->find($ticket->id);

        return response()->json([
            'ok'       => true,
            'message'  => 'Reply sent.',
            'ticket'   => $this->ticketPayload($ticket),
            'messages' => $this->messages($ticket),
        ]);
    }

    public function close(Request $request, int $id): JsonResponse
    {
        if (!$ctx = $this->context($request)) {
            return $this->unauthorized();
        }
        if (!$this->scope($ctx)->where('id', $id)->exists()) {
            return $this->fail('Ticket not found.', 404);
        }
        DB::table('tickets')->where('id', $id)->update(['status' => 'closed', 'updated_at' => now()]);

        return response()->json(['ok' => true, 'message' => 'Ticket closed.']);
    }

    /** @return array{license: License, domain: string}|null */
    private function context(Request $request): ?array
    {
        $key = (string) ($request->header('X-License-Key') ?: $request->input('license_key'));
        $domain = License::normalizeHostInput($request->header('X-Site-Domain') ?: $request->input('domain'));
        if ($key === '' || !$domain || strlen($domain) > 191) {
            return null;
        }
        $license = TicketLicenseInspector::findLicense($key, $domain);

        return $license ? ['license' => $license, 'domain' => $domain] : null;
    }

    private function scope(array $ctx)
    {
        return DB::table('tickets')
            ->where('source', 'remote')
            ->where('license_id', $ctx['license']->id)
            ->where('remote_domain', $ctx['domain']);
    }

    private function ticketPayload(object $t): array
    {
        $last = DB::table('ticket_replies')->where('ticket_id', $t->id)->orderByDesc('id')->first();

        return [
            'id'            => (int) $t->id,
            'subject'       => $t->subject,
            'status'        => $t->status,
            'priority'      => $t->priority,
            'awaiting'      => $last && $last->admin_id ? 'customer' : 'support',
            'replies_count' => DB::table('ticket_replies')->where('ticket_id', $t->id)->count(),
            'created_at'    => optional($t->created_at ? \Carbon\Carbon::parse($t->created_at) : null)->toIso8601String(),
            'updated_at'    => optional($t->updated_at ? \Carbon\Carbon::parse($t->updated_at) : null)->toIso8601String(),
        ];
    }

    private function messages(object $ticket): array
    {
        $first = [[
            'id'         => 0,
            'from'       => 'customer',
            'author'     => $ticket->contact_name ?: 'Customer',
            'message'    => $ticket->message,
            'created_at' => \Carbon\Carbon::parse($ticket->created_at)->toIso8601String(),
        ]];

        return array_merge($first, DB::table('ticket_replies')->where('ticket_id', $ticket->id)->orderBy('id')->get()
            ->map(fn ($r) => [
                'id'         => (int) $r->id,
                'from'       => $r->admin_id ? 'support' : 'customer',
                'author'     => $r->admin_id ? 'Support Team' : ($r->author_name ?: 'Customer'),
                'message'    => $r->message,
                'created_at' => \Carbon\Carbon::parse($r->created_at)->toIso8601String(),
            ])->all());
    }

    private function notifyAdmins(int $ticketId, array $ctx): void
    {
        try {
            $ticket = DB::table('tickets')->find($ticketId);
            $check = TicketLicenseInspector::inspect($ctx['license'], $ctx['domain']);
            $data = [
                'tone'     => $check['valid'] ? 'info' : 'danger',
                'badge'    => 'নতুন সাপোর্ট টিকেট',
                'title'    => 'ক্লায়েন্টের সাইট থেকে নতুন টিকেট #' . $ticketId,
                'name'     => 'অ্যাডমিন',
                'intro'    => ['একজন ক্লায়েন্ট তার নিজের সাইটের অ্যাডমিন প্যানেল থেকে সাপোর্ট টিকেট খুলেছেন।'],
                'rows'     => [
                    ['label' => 'বিষয়', 'value' => $ticket->subject],
                    ['label' => 'ডোমেইন', 'value' => $ctx['domain'], 'mono' => true],
                    ['label' => 'লাইসেন্স', 'value' => $check['label']],
                    ['label' => 'প্রায়োরিটি', 'value' => ucfirst((string) $ticket->priority)],
                    ['label' => 'যোগাযোগ', 'value' => trim(($ticket->contact_name ?? '') . ' ' . ($ticket->contact_email ? '<' . $ticket->contact_email . '>' : '')) ?: '—'],
                ],
                'sections' => [['title' => 'সমস্যার বিবরণ', 'text' => \Illuminate\Support\Str::limit($ticket->message, 1500), 'box' => true]],
                'buttons'  => [['label' => 'টিকেট দেখুন ও রিপ্লাই দিন', 'url' => route('admin.tickets.view', $ticketId)]],
            ];
            foreach (CustomerMail::adminRecipients() as $to) {
                CustomerMail::send($to, "নতুন টিকেট #{$ticketId} — {$ctx['domain']} | " . CustomerMail::brand()['name'], $data);
            }
        } catch (\Throwable $e) {
            Log::error('Remote ticket admin mail failed: ' . $e->getMessage());
        }
    }

    private function clean(string $text): string
    {
        return trim(strip_tags($text));
    }

    private function unauthorized(): JsonResponse
    {
        return $this->fail('Invalid license key or domain.', 401);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['ok' => false, 'message' => $message], $status);
    }
}
