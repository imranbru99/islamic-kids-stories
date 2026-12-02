<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChildSeerah extends Model
{
    protected $table = 'child_seerahs';

    protected $fillable = ['story_title', 'age_band', 'moral_line', 'told_on', 'told', 'teller', 'script'];

    protected $casts = ['told_on' => 'date', 'told' => 'boolean'];
}
