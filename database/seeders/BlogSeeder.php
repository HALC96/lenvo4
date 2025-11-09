<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogComment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('blog_categories')->truncate();
        // S'assurer d'avoir des utilisateurs
        // Dans votre BlogSeeder.php, au début de la méthode run()
DB::statement('SET FOREIGN_KEY_CHECKS=0;');
DB::table('blog_categories')->truncate();
DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        if (User::count() === 0) {
            User::factory()->count(10)->create();
        }
        
        // 1. Créer les catégories de santé et bien-être
        $this->command->info('Création des catégories de blog...');
        BlogCategory::factory()
            ->count(15)
            ->health()
            ->create();
        
        // 2. Créer des articles génériques
        $this->command->info('Création des articles de blog...');
        $genericPosts = BlogPost::factory()
            ->count(30)
            ->create();
            
        // 3. Créer des articles spécifiques
        $nutritionPosts = BlogPost::factory()
            ->count(10)
            ->nutrition()
            ->create();
            
        $fitnessPosts = BlogPost::factory()
            ->count(10)
            ->fitness()
            ->create();
        
        // 4. Créer des commentaires pour les articles
        $this->command->info('Création des commentaires...');
        $allPosts = $genericPosts->merge($nutritionPosts)->merge($fitnessPosts);
        
        foreach ($allPosts as $post) {
            // Commentaires approuvés (3-8 par article)
            $commentsCount = rand(3, 8);
            BlogComment::factory()
                ->count($commentsCount)
                ->approved()
                ->for($post, 'post')
                ->create();
                
            // Commentaires en attente (0-3 par article)
            $pendingCount = rand(0, 3);
            if ($pendingCount > 0) {
                BlogComment::factory()
                    ->count($pendingCount)
                    ->pending()
                    ->for($post, 'post')
                    ->create();
            }
            
            // 20% de chance d'avoir des commentaires récents
            if ($this->faker()->boolean(20)) {
                BlogComment::factory()
                    ->count(rand(1, 3))
                    ->recent()
                    ->for($post, 'post')
                    ->create();
            }
        }
        
        $this->command->info('Seeding du blog terminé!');
    }
    
    /**
     * Get a new Faker instance.
     *
     * @return \Faker\Generator
     */
    protected function faker()
    {
        return app(\Faker\Generator::class);
    }
}