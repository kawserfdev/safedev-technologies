<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LiveChatConversation;
use App\Models\LiveChatMessage;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class LiveChatAdminController extends Controller
{
    public function index()
    {
        LiveChatConversation::ensureTables();

        $conversations = LiveChatConversation::query()
            ->with('latestMessage')
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->paginate(30);

        $openCount = LiveChatConversation::where('status', 'open')->count();
        $unreadCount = LiveChatConversation::sum('admin_unread');

        return view('admin.live-chat.index', compact('conversations', 'openCount', 'unreadCount'));
    }

    public function show($id)
    {
        LiveChatConversation::ensureTables();
        $conversation = LiveChatConversation::with(['messages.admin.role'])->findOrFail($id);

        LiveChatMessage::where('conversation_id', $conversation->id)
            ->where('sender', 'visitor')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($conversation->admin_unread > 0) {
            $conversation->update(['admin_unread' => 0]);
        }

        return view('admin.live-chat.show', compact('conversation'));
    }

    public function reply(Request $request, $id)
    {
        LiveChatConversation::ensureTables();

        $validated = $request->validate([
            'message' => 'nullable|string|max:2000',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
        ]);

        $text = trim((string) ($validated['message'] ?? ''));
        $hasImage = $request->hasFile('image');

        if ($text === '' && !$hasImage) {
            return response()->json(['ok' => false, 'message' => 'মেসেজ বা ইমেজ দিন।'], 422);
        }

        $conversation = LiveChatConversation::findOrFail($id);
        $imageName = null;

        try {
            $imageName = LiveChatMessage::storeUpload($request->file('image'));
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => 'ইমেজ আপলোড ব্যর্থ: ' . $e->getMessage()], 422);
        }

        $msg = LiveChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender' => 'admin',
            'admin_id' => auth('admin')->id(),
            'message' => $text !== '' ? $text : null,
            'image' => $imageName,
            'is_read' => false,
        ]);
        $msg->load('admin.role');

        $conversation->update([
            'status' => 'open',
            'visitor_unread' => ($conversation->visitor_unread ?? 0) + 1,
            'admin_unread' => 0,
            'last_message_at' => now(),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => true, 'message' => $msg->toChatArray($conversation)]);
        }

        Toastr::success('রিপ্লাই পাঠানো হয়েছে।', 'Success');
        return redirect()->back();
    }

    public function poll(Request $request, $id)
    {
        $afterId = (int) $request->query('after_id', 0);
        $conversation = LiveChatConversation::findOrFail($id);

        $messages = LiveChatMessage::with('admin.role')
            ->where('conversation_id', $conversation->id)
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->get();

        LiveChatMessage::where('conversation_id', $conversation->id)
            ->where('sender', 'visitor')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($conversation->admin_unread > 0) {
            $conversation->update(['admin_unread' => 0]);
        }

        return response()->json([
            'ok' => true,
            'status' => $conversation->status,
            'messages' => $messages->map(fn ($m) => $m->toChatArray($conversation))->values()->all(),
        ]);
    }

    public function close($id)
    {
        $conversation = LiveChatConversation::findOrFail($id);
        $conversation->update(['status' => 'closed']);
        Toastr::success('চ্যাট ক্লোজ করা হয়েছে।', 'Success');
        return redirect()->route('admin.live-chat.index');
    }

    public function reopen($id)
    {
        $conversation = LiveChatConversation::findOrFail($id);
        $conversation->update(['status' => 'open']);
        Toastr::success('চ্যাট আবার খোলা হয়েছে।', 'Success');
        return redirect()->back();
    }

    public function destroy($id)
    {
        LiveChatConversation::ensureTables();
        $conversation = LiveChatConversation::with('messages')->findOrFail($id);

        foreach ($conversation->messages as $message) {
            $message->deleteImageFile();
        }

        $conversation->delete();
        Toastr::success('চ্যাট ও সংশ্লিষ্ট ইমেজ মুছে ফেলা হয়েছে।', 'Success');
        return redirect()->route('admin.live-chat.index');
    }
}
