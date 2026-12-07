<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StadiumSection extends Model
{
    protected $table = 'stadium_sections';
    public $timestamps = false;

    protected $hidden = ['stadium_id'];
}
