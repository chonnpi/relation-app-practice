<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Comment;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //タグを３つ作成
        $tags = Tag::factory()->count(3)->create();
        //投稿を３件作成
        Post::factory()->count(3)->create()->each(function ($post) use ($tags) {
            //この投稿に紐付くコメントを３つ作成
            Comment::factory()->count(3)->create([
                'post_id' => $post->id
            ]);
            //さっき作った３つのタグから、ランダムに２つをこの投稿に紐付ける
            $post->tags()->attach(
                $tags->random(2)->pluck('id')
            );
        });
    }
}
