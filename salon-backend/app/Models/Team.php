<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;
    protected $fillable = ['name','image', 'category', 'description', 'expertise', 'featured', 'instagram', 'facebook', 'linkedin'];

    protected $casts = [
        'expertise' => 'array',
        'featured' => 'boolean',
    ];

    public function recentWorks()
    {
        return $this->hasMany(TeamRecentWork::class, 'team_id');
    }
}
