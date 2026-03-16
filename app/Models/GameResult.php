<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameResult extends Model
{
    protected $table = 'game_results';
    
    protected $fillable = [
        'username',
        'cube_size',
        'time_taken',
    ];
}