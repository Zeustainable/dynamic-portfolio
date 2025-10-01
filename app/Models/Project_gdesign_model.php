<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_gdesign_model extends Model
{
    // SET TIMESTAMP FALSE (when doesn't have any date or time)
    public $timestamps = false;

    // DATABASE TABLE
    protected $table = 'project_gdesign_table';
    
    // MASS ASSIGNMENT
    protected $fillable = [
        'folder_type',
        'complete_file_name',
        'file_name',
        'file_type',
        'file_path',
        'content_status',
        'is_deleted'
    ];
}