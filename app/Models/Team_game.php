<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team_game extends Model
{
    use HasFactory;

    protected $table = 'team_game';

    protected $fillable = [
        'team_id',
        'game_id'
    ];
}
