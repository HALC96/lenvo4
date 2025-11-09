<?php

namespace Database\Factories;

use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BlogCommentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BlogComment::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $isApproved = $this->faker->boolean(70); // 70% chance d'être approuvé
        
        return [
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'blog_post_id' => BlogPost::inRandomOrder()->first()->id ?? BlogPost::factory(),
            'content' => $this->generateCommentContent(),
            'is_approved' => $isApproved,
            'created_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }

    /**
     * Génère du contenu pour un commentaire.
     *
     * @return string
     */
    protected function generateCommentContent()
    {
        $commentTypes = [
            'positive' => [
                'Excellent article, j\'ai beaucoup appris !',
                'Merci pour ces conseils précieux, je vais les mettre en pratique.',
                'Contenu très informatif et bien rédigé, bravo !',
                'Je suis d\'accord avec tous les points mentionnés. Très pertinent.',
                'Cet article m\'a vraiment motivé(e) à améliorer mes habitudes.',
                'Superbe publication, j\'ai partagé avec mes amis.',
                'Une approche fraîche sur un sujet important. Merci !',
                'Très bien expliqué, même pour les débutants comme moi.',
                'J\'utilise ces techniques depuis un moment et je confirme leur efficacité !',
                'Article complet qui aborde tous les aspects importants du sujet.'
            ],
            'question' => [
                'Avez-vous des conseils spécifiques pour les débutants ?',
                'Est-ce que ces méthodes fonctionnent aussi pour les personnes âgées ?',
                'Combien de temps faut-il pour voir des résultats ?',
                'Pouvez-vous recommander des ressources supplémentaires sur ce sujet ?',
                'Comment adapter ces conseils en cas de problèmes de santé ?',
                'Y a-t-il des contre-indications à connaître ?',
                'Quelle est la fréquence idéale pour pratiquer ces exercices ?',
                'Peut-on combiner cette approche avec d\'autres méthodes ?',
                'Que pensez-vous des alternatives mentionnées par d\'autres experts ?',
                'Pourriez-vous développer davantage le point sur... ?'
            ],
            'experience' => [
                'J\'ai essayé cette méthode pendant 3 mois et voici mes résultats : [...]',
                'Mon expérience a été un peu différente. J\'ai remarqué que...',
                'En tant que professionnel dans ce domaine, je peux confirmer que ces conseils sont valides.',
                'J\'ai commencé il y a deux semaines et je vois déjà une différence !',
                'Après avoir suivi ces conseils pendant un an, je peux témoigner de leur efficacité.',
                'Dans mon cas, j\'ai dû adapter légèrement la méthode en raison de...',
                'Je pratique cette technique depuis longtemps et je voudrais ajouter que...',
                'Mon parcours a commencé similairement, et maintenant je ne pourrais plus m\'en passer.',
                'En tant que parent, j\'ai trouvé ces conseils particulièrement utiles pour toute la famille.',
                'Avec mon emploi du temps chargé, j\'ai réussi à intégrer ces habitudes en...'
            ]
        ];
        
        $commentType = $this->faker->randomElement(array_keys($commentTypes));
        $baseComment = $this->faker->randomElement($commentTypes[$commentType]);
        
        // Ajouter des détails supplémentaires pour certains types de commentaires
        if ($commentType === 'experience') {
            $baseComment .= "\n\n" . $this->faker->paragraph(rand(1, 3));
        } elseif ($commentType === 'question' && $this->faker->boolean(30)) {
            $baseComment .= "\n\nContexte : " . $this->faker->sentence(rand(10, 20));
        }
        
        return $baseComment;
    }

    /**
     * État pour les commentaires approuvés.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function approved()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_approved' => true,
            ];
        });
    }

    /**
     * État pour les commentaires en attente d'approbation.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function pending()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_approved' => false,
            ];
        });
    }
    
    /**
     * État pour les commentaires récents (dernière semaine).
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function recent()
    {
        return $this->state(function (array $attributes) {
            return [
                'created_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
                'updated_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
            ];
        });
    }
}