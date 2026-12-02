<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Devotion extends Model
{
    protected $table = 'devotions';

    protected $fillable = ['devotion_title', 'sat_on', 'reading_ref', 'wrote_prayer', 'minutes', 'season_tone', 'prayer_text'];

    protected $casts = ['sat_on' => 'date', 'wrote_prayer' => 'boolean'];
}
