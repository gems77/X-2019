<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\c>
 */
class EtudiantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $modelE = Etudiant::class;
     protected $modelO = Option::class;
    public function definition(): array
    {
       
            //
            return [
                // 'Nom' => $this->faker->lastName,
                // 'Prenom' => $this->faker->firstName,
                // 'Ville' => $this->faker->city,
                // 'Sexe' => $this->faker->randomElement(['homme', 'femme']),
                // 'cod_opt' => function() {
                //     return \App\Option::inRandomOrder()->first()->CodeOpt; 
                // },
                // 'Datnais' => $this->faker->date('Y-m-d', '-25 years'),
            ];
    
      
    }

    
}
