<?php

namespace Database\Factories;

use App\Models\BlogCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
class BlogCategoryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BlogCategory::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $name = $this->faker->unique()->words(rand(1, 3), true);
        $name = ucwords($name); // Mettre en majuscule la première lettre de chaque mot
        
        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->sentence(rand(10, 20)),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    /**
     * État pour les catégories de santé et bien-être.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function health()
    {
        return $this->state(function (array $attributes) {
            $healthCategories = [
                'Nutrition' => 'Conseils et informations sur l\'alimentation saine et équilibrée',
                'Fitness' => 'Exercices et programmes d\'entraînement pour rester en forme',
                'Méditation' => 'Techniques de méditation et de pleine conscience',
                'Yoga' => 'Postures et bienfaits du yoga pour le corps et l\'esprit',
                'Sommeil' => 'Conseils pour améliorer la qualité de votre sommeil',
                'Gestion du Stress' => 'Méthodes efficaces pour gérer et réduire le stress',
                'Santé Mentale' => 'Prendre soin de sa santé psychologique et émotionnelle',
                'Remèdes Naturels' => 'Solutions naturelles pour divers problèmes de santé',
                'Alimentation Bio' => 'Informations sur les produits biologiques et leurs bienfaits',
                'Vitamines et Suppléments' => 'Guide sur les compléments alimentaires et leur utilisation',
                'Hydratation' => 'L\'importance de l\'eau et des boissons saines',
                'Jeûne Intermittent' => 'Principes et avantages du jeûne intermittent',
                'Santé Digestive' => 'Maintenir un système digestif sain et équilibré',
                'Plantes Médicinales' => 'Propriétés et utilisations des plantes pour la santé',
                'Détox' => 'Méthodes pour purifier l\'organisme des toxines',
                'Bien-être Mental' => 'Techniques pour améliorer votre santé mentale au quotidien',
                'Sport à Domicile' => 'Exercices et programmes pour rester en forme depuis chez soi',
                'Alimentation Saisonnière' => 'Manger selon les saisons pour une meilleure santé',
                'Microbiote Intestinal' => 'Comprendre et optimiser votre flore intestinale',
                'Santé Préventive' => 'Actions quotidiennes pour prévenir les maladies',
            ];
            
            $name = array_rand($healthCategories);
            $description = $healthCategories[$name];

            // Trouver une catégorie qui n'existe pas encore
        $existingSlugs = DB::table('blog_categories')->pluck('slug')->toArray();
        $availableCategories = [];
        
        foreach ($healthCategories as $name => $description) {
            $slug = Str::slug($name);
            if (!in_array($slug, $existingSlugs)) {
                $availableCategories[$name] = $description;
            }
        }

            
            return [
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => $description,
            ];
        });
    }
}