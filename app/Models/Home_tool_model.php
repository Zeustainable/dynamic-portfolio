<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Home_tool_model extends Model
{
    // SET TIMESTAMP FALSE (when doesn't have any date or time)
    public $timestamps = false;

    // DATABASE TABLE
    protected $table = 'home_tool_table';
    
    // MASS ASSIGNMENT
    protected $fillable = [
        'tool_used',
        'technology_used',
        'content_theme',
        'content_icon',
        'content_status',
        'is_deleted'
    ];
}