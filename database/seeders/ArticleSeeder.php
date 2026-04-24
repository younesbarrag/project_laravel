<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;


class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
   $user = User::first();

        $articles = [
            ['title' => 'Débuter avec Laravel 11', 'category' => 'Laravel', 'status' => 'published'],
            ['title' => 'Les migrations en profondeur', 'category' => 'Laravel', 'status' => 'published'],
            ['title' => 'PHP 8.3 : les nouveautés', 'category' => 'PHP', 'status' => 'published'],
            ['title' => 'Introduction à Docker', 'category' => 'DevOps', 'status' => 'draft'],
            ['title' => 'Mon premier job freelance', 'category' => 'Career', 'status' => 'published'],
        ];

        foreach ($articles as $data) {
            $category = Category::where('name', $data['category'])->first();

            Article::create([
                'title'        => $data['title'],
                'slug'         => Str::slug($data['title']),
                'content'      => "Contenu détaillé de l'article : " . $data['title'] . ". Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.",
                'status'       => $data['status'],
                'category_id'  => $category->id,
                'user_id'      => $user->id,
                'published_at' => $data['status'] === 'published' ? now() : null,
            ]);
        }
    }
    }

