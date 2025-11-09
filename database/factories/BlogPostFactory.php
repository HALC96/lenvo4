<?php

namespace Database\Factories;

use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BlogPostFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BlogPost::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $title = $this->faker->sentence(rand(6, 10));
        $isPublished = $this->faker->boolean(80); // 80% chance d'être publié
        
        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'content' => $this->generateHealthContent(),
            'blog_category_id' => BlogCategory::inRandomOrder()->first()->id ?? BlogCategory::factory(),
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'image' => 'blog/default-' . rand(1, 5) . '.jpg', // Supposant que vous avez des images par défaut
            'is_published' => $isPublished,
            'published_at' => $isPublished ? $this->faker->dateTimeBetween('-6 months', 'now') : null,
            'created_at' => $this->faker->dateTimeBetween('-1 year', '-6 months'),
            'updated_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }

    /**
     * Génère du contenu sur la santé et le bien-être.
     *
     * @return string
     */
    protected function generateHealthContent()
    {
        $paragraphs = rand(4, 8);
        $content = "<h2>" . $this->faker->sentence(rand(4, 8)) . "</h2>\n\n";
        
        for ($i = 0; $i < $paragraphs; $i++) {
            $content .= "<p>" . $this->faker->paragraph(rand(5, 10)) . "</p>\n\n";
            
            // Ajouter des sous-titres
            if ($i % 2 == 1 && $i < $paragraphs - 1) {
                $content .= "<h3>" . $this->faker->sentence(rand(3, 6)) . "</h3>\n\n";
            }
            
            // Ajouter une liste à puces
            if ($i == 2) {
                $content .= "<ul>\n";
                $listItems = rand(3, 6);
                for ($j = 0; $j < $listItems; $j++) {
                    $content .= "  <li>" . $this->faker->sentence(rand(4, 8)) . "</li>\n";
                }
                $content .= "</ul>\n\n";
            }
        }
        
        // Ajouter une conclusion
        $content .= "<h3>Conclusion</h3>\n\n";
        $content .= "<p>" . $this->faker->paragraph(rand(3, 5)) . "</p>";
        
        return $content;
    }

    /**
     * État pour les articles de nutrition.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function nutrition()
    {
        return $this->state(function (array $attributes) {
            $nutritionCategory = BlogCategory::where('slug', 'nutrition')
                ->orWhere('name', 'like', '%Nutrition%')
                ->first();
            
            if (!$nutritionCategory) {
                $nutritionCategory = BlogCategory::factory()->create([
                    'name' => 'Nutrition',
                    'slug' => 'nutrition',
                    'description' => 'Conseils et informations sur l\'alimentation saine et équilibrée'
                ]);
            }
            
            $nutritionTitles = [
                'Les bienfaits des légumes verts sur votre santé',
                'Comment intégrer plus de protéines végétales dans votre alimentation',
                'Les super-aliments à ajouter à votre régime quotidien',
                'Mythes et réalités sur les glucides',
                'Guide complet des bonnes graisses pour votre santé',
                'Alimentation intuitive : apprendre à écouter son corps',
                'Le jeûne intermittent : avantages et inconvénients',
                'Sucre caché : où il se cache et comment l\'éviter',
                'Planifier vos repas pour une alimentation équilibrée',
                'L\'importance de l\'hydratation pour votre santé'
            ];
            
            $title = $this->faker->randomElement($nutritionTitles);
            
            return [
                'title' => $title,
                'slug' => Str::slug($title),
                'blog_category_id' => $nutritionCategory->id,
            ];
        });
    }
    
    /**
     * État pour les articles de fitness.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function fitness()
    {
        return $this->state(function (array $attributes) {
            $fitnessCategory = BlogCategory::where('slug', 'fitness')
                ->orWhere('name', 'like', '%Fitness%')
                ->first();
            
            if (!$fitnessCategory) {
                $fitnessCategory = BlogCategory::factory()->create([
                    'name' => 'Fitness',
                    'slug' => 'fitness',
                    'description' => 'Exercices et programmes d\'entraînement pour rester en forme'
                ]);
            }
            
            $fitnessTitles = [
                'Programme d\'entraînement complet en 30 minutes par jour',
                'Comment optimiser votre récupération musculaire',
                'Les meilleurs exercices pour renforcer votre cœur',
                'Cardio vs musculation : que choisir pour perdre du poids ?',
                'Comment rester motivé dans votre routine d\'exercice',
                'Entraînement fonctionnel : pourquoi l\'adopter',
                'Éviter les blessures : échauffement et étirements essentiels',
                'Sport et alimentation : le duo gagnant',
                'Construire un home gym efficace avec un budget limité',
                'HIIT : maximiser vos résultats en minimisant le temps'
            ];
            
            $title = $this->faker->randomElement($fitnessTitles);
            
            return [
                'title' => $title,
                'slug' => Str::slug($title),
                'blog_category_id' => $fitnessCategory->id,
            ];
        });
    }
}
