<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About_educational_background_model extends Model
{
    // SET TIMESTAMP FALSE (when doesn't have any date or time)
    public $timestamps = false;

    // DATABASE TABLE
    protected $table = 'about_educational_background_table';
    
    // MASS ASSIGNMENT
    protected $fillable = [
        'content_title',
        'content_data',
        'complete_file_name',
        'file_path',
        'content_status',
        'is_deleted'
    ];
}
