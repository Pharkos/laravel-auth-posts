<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Titoli realistici scelti a caso da una lista (realText() spezzava le frasi a metà)
            'title' => fake()->randomElement([
                'I miei primi passi con PHP',
                'Cosa ho imparato in un mese di programmazione',
                'Organizzare il codice in modo pulito',
                'Perché leggere la documentazione ufficiale',
                'Come affronto un bug difficile',
                'Lavorare con i database relazionali',
                'Il valore delle code review',
                'Strumenti che uso ogni giorno',
                'Imparare dagli errori nel codice',
                'Consigli per chi inizia a programmare',
            ]),
            // realText(): testo vero in italiano (APP_FAKER_LOCALE=it_IT), non "lorem ipsum"
            'content' => fake()->realText(600),
            'user_id' => User::factory(),
        ];
    }
}