<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_wdesign_model extends Model
{
    // SET TIMESTAMP FALSE (when doesn't have any date or time)
    public $timestamps = false;

    // DATABASE TABLE
    protected $table = 'project_wdesign_table';
    
    // MASS ASSIGNMENT
    protected $fillable = [
        'project_name',
        'project_url',
        'date_modified',
        'project_type',
        'file_size',
        'content_status',
        'is_deleted'
    ];
}