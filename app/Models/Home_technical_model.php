<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Home_technical_model extends Model
{
    // SET TIMESTAMP FALSE (when doesn't have any date or time)
    public $timestamps = false;

    // DATABASE TABLE
    protected $table = 'home_technical_table';
    
    // MASS ASSIGNMENT
    protected $fillable = [
        'technical_skill',
        'content_theme',
        'content_icon',
        'content_data',
        'proficiency_level',
        'content_status',
        'is_deleted'
    ];
}
