<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Comment;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      $users =   User::factory()->count(10)->create();
       $categries =  Category::factory()->count(5)->create();

         Post::factory(20)->make()->each(function($post)
          use ($users,$categries){
            if ($post) {

                $post->user_id   =   $users->random()->id;
               $post->category_id  =  $categries->random()->id;
               $post->save();
            }

         });
      Comment::factory()->count(10)->create();
    }
}
