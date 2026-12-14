<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('categories')->nullable();
                $table->text('excerpt')->nullable();
                $table->longText('content')->nullable();
                $table->string('image')->nullable();
                $table->string('author')->nullable();
                $table->string('author_photo')->nullable();
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->boolean('status')->default(true);
                $table->unsignedInteger('views')->default(0);
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
        }

        if (DB::table('blogs')->exists()) {
            return;
        }

        $posts = app(\App\Services\InqordHomeContent::class)->all()['blog']['items'] ?? [];

        foreach (array_values($posts) as $i => $post) {
            $title = trim($post['title'] ?? '');
            if ($title === '') {
                continue;
            }
            $slug = Str::slug($title) ?: 'post-' . ($i + 1);
            while (DB::table('blogs')->where('slug', $slug)->exists()) {
                $slug .= '-' . ($i + 1);
            }
            $date = now()->subDays(7 * ($i + 1));
            DB::table('blogs')->insert([
                'title' => $title,
                'slug' => $slug,
                'categories' => $post['categories'] ?? null,
                'excerpt' => $title,
                'content' => '<p>' . e($title) . '</p>',
                'image' => $post['image'] ?? null,
                'author' => $post['author'] ?? null,
                'author_photo' => $post['author_photo'] ?? null,
                'status' => true,
                'published_at' => $date,
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
