<?php

namespace App\Services;

use App\Support\CustomerMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/** E-mails the ticket owner when support (admin) replies. */
class TicketReplyMailService
{
    public function send(int $ticketId, string $message): void
    {
        try {
            $ticket = DB::table('tickets')->where('id', $ticketId)->first();
            $user = $ticket ? DB::table('users')->where('id', $ticket->user_id)->first() : null;
            if (!$user || !filter_var((string) $user->email, FILTER_VALIDATE_EMAIL)) {
                return;
            }

            $text = trim(html_entity_decode(strip_tags(preg_replace('/<br\s*\/?>|<\/p>/i', "\n", $message)), ENT_QUOTES, 'UTF-8'));
            $site = CustomerMail::brand()['name'];
            $subject = (string) ($ticket->subject ?? '');

            CustomerMail::send($user->email, "টিকেট #{$ticketId} — সাপোর্ট টিমের নতুন রিপ্লাই | {$site}", [
                'tone'      => 'info',
                'badge'     => 'সাপোর্ট টিকেট',
                'title'     => 'আপনার টিকেটে নতুন রিপ্লাই এসেছে',
                'preheader' => \Illuminate\Support\Str::limit($text, 90),
                'name'      => $user->name ?: 'গ্রাহক',
                'intro'     => ['আপনার সাপোর্ট টিকেটে আমাদের সাপোর্ট টিম রিপ্লাই দিয়েছে। রিপ্লাইটি নিচে দেওয়া হলো।'],
                'rows'      => array_values(array_filter([
                    ['label' => 'টিকেট নং', 'value' => '#' . $ticketId, 'mono' => true],
                    $subject !== '' ? ['label' => 'বিষয়', 'value' => $subject] : null,
                    ['label' => 'সময়', 'value' => now()->format('d M Y, h:i A')],
                ])),
                'sections'  => [[
                    'title' => 'সাপোর্ট টিমের রিপ্লাই',
                    'text'  => $text,
                    'box'   => true,
                ]],
                'buttons'   => [['label' => 'টিকেট দেখুন ও উত্তর দিন', 'url' => route('user.support.view', $ticketId)]],
                'notes'     => ['এই ইমেইলে সরাসরি রিপ্লাই করবেন না — উত্তর দিতে উপরের বাটনে ক্লিক করে ড্যাশবোর্ড থেকে রিপ্লাই দিন।'],
            ]);
        } catch (\Throwable $e) {
            Log::error('Ticket reply mail failed: ' . $e->getMessage(), ['ticket_id' => $ticketId]);
        }
    }
}
