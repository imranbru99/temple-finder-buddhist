<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViharaCard extends Model
{
    protected $table = 'vihara_cards';

    protected $fillable = ['center_name', 'tradition', 'city_name', 'checked_on', 'schedule', 'visited', 'note'];

    protected $casts = ['checked_on' => 'date', 'visited' => 'boolean'];
}
