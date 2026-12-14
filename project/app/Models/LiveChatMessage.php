<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

class LiveChatMessage extends Model
{
    public const IMAGE_DIR = 'assets/images/live-chat';

    protected $fillable = [
        'conversation_id',
        'sender',
        'admin_id',
        'message',
        'image',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function conversation()
    {
        return $this->belongsTo(LiveChatConversation::class, 'conversation_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function imageUrl(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        return asset_image(self::IMAGE_DIR . '/' . $this->image);
    }

    public function deleteImageFile(): void
    {
        if (!empty($this->image)) {
            admin_delete_image(self::IMAGE_DIR, $this->image);
        }
    }

    public static function storeUpload(?UploadedFile $file): ?string
    {
        if (!$file) {
            return null;
        }

        return admin_upload_image($file, self::IMAGE_DIR, [
            'convert' => true,
            'max_bytes' => 819200,
            'min_bytes' => 102400,
        ]);
    }

    public function toChatArray(?LiveChatConversation $conversation = null): array
    {
        if (!$conversation) {
            $conversation = $this->relationLoaded('conversation') ? $this->conversation : null;
        }

        if ($this->sender === 'admin') {
            $admin = $this->relationLoaded('admin') ? $this->admin : $this->admin()->with('role')->first();
            if ($admin && !$admin->relationLoaded('role')) {
                $admin->load('role');
            }

            $name = $admin->name ?? 'সাপোর্ট টিম';
            $title = 'সাপোর্ট';
            if ($admin) {
                if ($admin->IsSuper()) {
                    $title = 'সুপার অ্যাডমিন';
                } elseif (!empty($admin->role?->name) && $admin->role->name !== 'Deleted') {
                    $title = $admin->role->name;
                } else {
                    $title = 'অ্যাডমিন';
                }
            }

            $avatar = ($admin && !empty($admin->photo))
                ? asset_image('assets/images/admin/' . $admin->photo)
                : asset_image('assets/images/noimage.png');
            $avatarType = 'image';
        } else {
            $name = $conversation?->visitor_name ?: 'কাস্টমার';
            $title = 'কাস্টমার';
            $avatar = null;
            $avatarType = 'icon';
        }

        return [
            'id' => $this->id,
            'sender' => $this->sender,
            'sender_name' => $name,
            'sender_title' => $title,
            'avatar' => $avatar,
            'avatar_type' => $avatarType,
            'message' => $this->message,
            'image' => $this->imageUrl(),
            'created_at' => optional($this->created_at)->format('d M, h:i A'),
            'created_ts' => optional($this->created_at)->timestamp,
        ];
    }
}
