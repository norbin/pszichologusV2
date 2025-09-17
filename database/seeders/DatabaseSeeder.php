<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Contact;
use App\Models\Event;
use App\Models\Image;
use App\Models\Link;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Review;
use App\Models\Role;
use App\Models\Seo;
use App\Models\Subscription;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = Role::factory()->admin()->create();
        Role::factory()->editor()->create();
        $userRole = Role::factory()->user()->create();

        $adminUser = User::factory()->create([
            'name' => 'Gati Norbert',
            'email' => 'gatinorbert@gmail.com',
            'password' => bcrypt('1Nagyhajo1'),
            'role_id' => $adminRole->id,
        ]);
        /*
                $user = User::factory()->create(['role_id' => $userRole->id]);

                User::factory()->count(4)->create(['role_id' => $userRole->id]);

                Contact::factory()->count(2)->create();

                Menu::factory()->count(2)->create();

                Review::factory()->count(5)->create(['user_id' => $user->id]);

                $pages = Page::factory()->count(4)->create();

                foreach ($pages as $page) {
                    Image::factory()->forImageable($page)->create();
                    Link::factory()->forLinkable($page)->create();
                    Seo::factory()->forSeoable($page)->create();
                }

                $articles = Article::factory()->count(4)->create();

                foreach ($articles as $article) {
                    Image::factory()->forImageable($article)->create();
                    Link::factory()->forLinkable($article)->create();
                    Seo::factory()->forSeoable($article)->create();
                }

                $events = Event::factory()->count(2)->create();

                foreach ($events as $event) {
                    Image::factory()->forImageable($event)->create();
                    Seo::factory()->forSeoable($event)->create();
                    Subscription::factory()->forEvent($event)->forUser($user)->create();
                }
        */
    }
}
