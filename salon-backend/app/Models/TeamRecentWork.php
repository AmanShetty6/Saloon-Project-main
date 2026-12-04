<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamRecentWork extends Model
{
    use HasFactory;
    protected $fillable = ['team_id', 'title', 'image', 'description'];

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

}
