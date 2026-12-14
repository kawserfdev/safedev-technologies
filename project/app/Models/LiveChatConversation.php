<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LiveChatConversation extends Model
{
    protected $fillable = [
        'session_key',
        'user_id',
        'visitor_name',
        'visitor_email',
        'visitor_phone',
        'status',
        'admin_unread',
        'visitor_unread',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
        'admin_unread' => 'integer',
        'visitor_unread' => 'integer',
    ];

    public static function ensureTables(): void
    {
        if (!Schema::hasTable('live_chat_conversations')) {
            Schema::create('live_chat_conversations', function ($table) {
                $table->id();
                $table->string('session_key', 64)->unique();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('visitor_name', 120)->nullable();
                $table->string('visitor_email', 180)->nullable();
                $table->string('visitor_phone', 40)->nullable();
                $table->string('status', 20)->default('open')->index();
                $table->unsignedInteger('admin_unread')->default(0);
                $table->unsignedInteger('visitor_unread')->default(0);
                $table->timestamp('last_message_at')->nullable()->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('live_chat_messages')) {
            Schema::create('live_chat_messages', function ($table) {
                $table->id();
                $table->unsignedBigInteger('conversation_id')->index();
                $table->string('sender', 20);
                $table->unsignedBigInteger('admin_id')->nullable();
                $table->text('message')->nullable();
                $table->string('image', 255)->nullable();
                $table->boolean('is_read')->default(false);
                $table->timestamps();
            });
        } elseif (!Schema::hasColumn('live_chat_messages', 'image')) {
            Schema::table('live_chat_messages', function ($table) {
                $table->string('image', 255)->nullable()->after('message');
            });
        }

        // allow empty text when image-only. ALTER implicitly commits any open MySQL transaction,
        // so only run it while the column is still NOT NULL.
        try {
            $nullable = \Illuminate\Support\Facades\DB::selectOne(
                "SELECT IS_NULLABLE AS n FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'live_chat_messages' AND COLUMN_NAME = 'message'"
            );
            if ($nullable && $nullable->n === 'NO') {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE live_chat_messages MODIFY message TEXT NULL');
            }
        } catch (\Throwable $e) {
            // ignore if unsupported
        }
    }

    public function messages()
    {
        return $this->hasMany(LiveChatMessage::class, 'conversation_id')->orderBy('id');
    }

    public function latestMessage()
    {
        return $this->hasOne(LiveChatMessage::class, 'conversation_id')->latestOfMany();
    }

    public static function findOrStartForSession(string $sessionKey, array $meta = []): self
    {
        self::ensureTables();

        $conversation = self::where('session_key', $sessionKey)->first();
        if ($conversation) {
            $updates = [];
            foreach (['visitor_name', 'visitor_email', 'visitor_phone', 'user_id'] as $field) {
                if (!empty($meta[$field]) && empty($conversation->{$field})) {
                    $updates[$field] = $meta[$field];
                }
            }
            if ($conversation->status === 'closed') {
                $updates['status'] = 'open';
            }
            if ($updates) {
                $conversation->update($updates);
            }
            return $conversation->fresh();
        }

        return self::create([
            'session_key' => $sessionKey ?: Str::random(40),
            'user_id' => $meta['user_id'] ?? null,
            'visitor_name' => $meta['visitor_name'] ?? null,
            'visitor_email' => $meta['visitor_email'] ?? null,
            'visitor_phone' => $meta['visitor_phone'] ?? null,
            'status' => 'open',
            'admin_unread' => 0,
            'visitor_unread' => 0,
        ]);
    }

    public function displayName(): string
    {
        return $this->visitor_name
            ?: ($this->visitor_email ?: ('ভিজিটর #' . $this->id));
    }
}
