<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\LiveChatConversation;
use App\Models\LiveChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LiveChatController extends Controller
{
    protected function sessionKey(Request $request): string
    {
        $key = $request->session()->get('live_chat_session_key');
        if (!$key) {
            $key = Str::random(40);
            $request->session()->put('live_chat_session_key', $key);
        }
        return $key;
    }

    public function bootstrap(Request $request)
    {
        LiveChatConversation::ensureTables();
        $key = $this->sessionKey($request);
        $conversation = LiveChatConversation::where('session_key', $key)->first();

        $messages = [];
        if ($conversation) {
            $messages = $conversation->messages()
                ->with('admin.role')
                ->orderBy('id')
                ->get()
                ->map(fn ($m) => $m->toChatArray($conversation))
                ->values()
                ->all();
        }

        return response()->json([
            'ok' => true,
            'conversation_id' => $conversation?->id,
            'status' => $conversation?->status ?? 'new',
            'visitor_name' => $conversation?->visitor_name,
            'visitor_phone' => $conversation?->visitor_phone,
            'messages' => $messages,
            'welcome' => 'হ্যালো! চ্যাট শুরু করতে নাম ও মোবাইল নম্বর দিন — আমাদের টিম উত্তর দেবে।',
        ]);
    }

    public function send(Request $request)
    {
        LiveChatConversation::ensureTables();

        $validated = $request->validate([
            'message' => 'nullable|string|max:2000',
            'visitor_name' => 'required|string|min:2|max:120',
            'visitor_phone' => ['required', 'string', 'max:20', 'regex:/^(\+?88)?01[3-9]\d{8}$|^\+?\d{10,14}$/'],
            'visitor_email' => 'nullable|email|max:180',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
        ], [
            'visitor_name.required' => 'নাম আবশ্যক।',
            'visitor_phone.required' => 'মোবাইল নম্বর আবশ্যক।',
            'visitor_phone.regex' => 'সঠিক মোবাইল নম্বর দিন।',
        ]);

        $text = trim((string) ($validated['message'] ?? ''));
        $hasImage = $request->hasFile('image');
        if ($text === '' && !$hasImage) {
            return response()->json(['ok' => false, 'message' => 'মেসেজ বা ইমেজ দিন।'], 422);
        }

        $key = $this->sessionKey($request);

        $meta = [
            'visitor_name' => trim($validated['visitor_name']),
            'visitor_email' => $validated['visitor_email'] ?? null,
            'visitor_phone' => trim($validated['visitor_phone']),
            'user_id' => auth()->check() ? auth()->id() : null,
        ];

        $conversation = LiveChatConversation::findOrStartForSession($key, $meta);

        $conversation->update([
            'visitor_name' => $meta['visitor_name'],
            'visitor_phone' => $meta['visitor_phone'],
            'visitor_email' => $meta['visitor_email'] ?: $conversation->visitor_email,
        ]);
        $conversation->refresh();

        try {
            $imageName = LiveChatMessage::storeUpload($request->file('image'));
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => 'ইমেজ আপলোড ব্যর্থ।'], 422);
        }

        $msg = LiveChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender' => 'visitor',
            'admin_id' => null,
            'message' => $text !== '' ? $text : null,
            'image' => $imageName,
            'is_read' => false,
        ]);

        $conversation->update([
            'status' => 'open',
            'admin_unread' => ($conversation->admin_unread ?? 0) + 1,
            'last_message_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'conversation_id' => $conversation->id,
            'message' => $msg->toChatArray($conversation),
        ]);
    }

    public function poll(Request $request)
    {
        $afterId = (int) $request->query('after_id', 0);
        $key = $this->sessionKey($request);
        $conversation = LiveChatConversation::where('session_key', $key)->first();

        if (!$conversation) {
            return response()->json(['ok' => true, 'messages' => [], 'status' => 'new']);
        }

        $messages = LiveChatMessage::with('admin.role')
            ->where('conversation_id', $conversation->id)
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->get();

        LiveChatMessage::where('conversation_id', $conversation->id)
            ->where('sender', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($conversation->visitor_unread > 0) {
            $conversation->update(['visitor_unread' => 0]);
        }

        return response()->json([
            'ok' => true,
            'status' => $conversation->status,
            'messages' => $messages->map(fn ($m) => $m->toChatArray($conversation))->values()->all(),
        ]);
    }
}
