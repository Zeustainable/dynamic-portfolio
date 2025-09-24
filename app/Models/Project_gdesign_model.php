<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_gdesign_model extends Model
{
    // DATABASE TABLE
    protected $table = 'project_gdesign_table';
    
    // MASS ASSIGNMENT
    protected $fillable = [
        'project_name',
        'project_url',
        'date_modified',
        'project_type',
        'file_size',

        'html_content',
        'css_content',
        'bootstrap_content',
        'javascript_content',
        'api_content',
        'github_content',

        'programming_detail',
        'database_detail',
        'mobile_detail',
        'interactive_detail',
        'system_detail',
        'framework_detail',

        'content_status',
        'is_deleted'
    ];
}