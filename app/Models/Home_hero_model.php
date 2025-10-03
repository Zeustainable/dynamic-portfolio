<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Home_hero_model extends Model
{
    // SET TIMESTAMP FALSE (when doesn't have any date or time)
    public $timestamps = false;

    // DATABASE TABLE
    protected $table = 'home_hero_table';
    
    // MASS ASSIGNMENT
    protected $fillable = [
        'applicant_name',
        'applicant_position',
        'content_data',
        'complete_file_name',
        'file_path'
    ];
}