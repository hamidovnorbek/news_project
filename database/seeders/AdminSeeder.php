<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        \App\Models\Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
        ]);

        // Create sample menus
        $homeMenu = \App\Models\Menu::create([
            'title' => 'Home',
            'slug' => 'home',
            'url' => '/',
            'order' => 1,
        ]);

        $aboutMenu = \App\Models\Menu::create([
            'title' => 'About',
            'slug' => 'about',
            'url' => null,
            'order' => 2,
        ]);

        // Create sub-menus
        \App\Models\Menu::create([
            'title' => 'Our Story',
            'slug' => 'our-story',
            'url' => null,
            'parent_id' => $aboutMenu->id,
            'order' => 1,
        ]);

        \App\Models\Menu::create([
            'title' => 'Our Team',
            'slug' => 'our-team',
            'url' => null,
            'parent_id' => $aboutMenu->id,
            'order' => 2,
        ]);

        $servicesMenu = \App\Models\Menu::create([
            'title' => 'Services',
            'slug' => 'services',
            'url' => null,
            'order' => 3,
        ]);

        \App\Models\Menu::create([
            'title' => 'Contact',
            'slug' => 'contact',
            'url' => null,
            'order' => 4,
        ]);

        // Create sample news posts
        for ($i = 1; $i <= 5; $i++) {
            \App\Models\News::create([
                'title' => "Sample News Article {$i}",
                'slug' => "sample-news-article-{$i}",
                'content' => "This is the content for sample news article {$i}. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.\n\nDuis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\n\nSed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.",
                'excerpt' => "This is a brief excerpt for sample news article {$i}. It provides a quick overview of the article content.",
                'is_published' => true,
                'published_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        echo "✅ Admin seeder completed successfully!\n";
        echo "📧 Admin login: admin@admin.com\n";
        echo "🔑 Password: password\n";
        echo "🔗 Admin panel: /admin/login\n";
    }
}
