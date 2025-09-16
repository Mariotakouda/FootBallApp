<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;
use App\Models\Player;
use App\Models\Game;
use App\Models\Goal;

class FootballSeeder extends Seeder
{
    public function run(): void
    {
        // Création d'équipes
        $team1 = Team::create([
            'name' => 'FC Paris',
            'country' => 'France',
            'city' => 'Paris',
            'description' => 'Club historique basé à Paris',
            'creation_date' => '1970-01-01'
        ]);

        $team2 = Team::create([
            'name' => 'Real Madrid',
            'country' => 'Espagne',
            'city' => 'Madrid',
            'description' => 'Club de légende en Espagne',
            'creation_date' => '1902-03-06'
        ]);

        // Création de joueurs pour chaque équipe
        $player1 = Player::create([
            'full_name' => 'Jean Dupont',
            'age' => 25,
            'bib' => 10,
            'height' => 180,
            'weight' => 75,
            'position' => 'Attaquant',
            'speed' => 'Rapide',
            'team_id' => $team1->id
        ]);

        $player2 = Player::create([
            'full_name' => 'Carlos Rodriguez',
            'age' => 28,
            'bib' => 7,
            'height' => 178,
            'weight' => 70,
            'position' => 'Milieu',
            'speed' => 'Explosif',
            'team_id' => $team2->id
        ]);

        $player3 = Player::create([
            'full_name' => 'Pierre Martin',
            'age' => 22,
            'bib' => 9,
            'height' => 185,
            'weight' => 80,
            'position' => 'Attaquant',
            'speed' => 'Puissant',
            'team_id' => $team1->id
        ]);

        // Création d’un match
        $game = Game::create([
            'date' => now(),
            'place' => 'Stade de France',
            'status' => 'terminé',
            'referee' => 'Monsieur L arbitre',
            'competition' => 'Ligue des Champions'
        ]);

        // Attacher les équipes au match
        $game->teams()->attach([$team1->id, $team2->id]);

        // Création de buts
        Goal::create([
            'min' => 15,
            'sec' => 32,
            'type' => 'pied droit',
            'player_id' => $player1->id,
            'game_id' => $game->id
        ]);

        Goal::create([
            'min' => 67,
            'sec' => 5,
            'type' => 'tête',
            'player_id' => $player2->id,
            'game_id' => $game->id
        ]);
    }
}
