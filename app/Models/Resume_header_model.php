<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resume_header_model extends Model
{
    // SET TIMESTAMP FALSE (when doesn't have any date or time)
    public $timestamps = false;

    // DATABASE TABLE
    protected $table = 'resume_header_table';
    
    // MASS ASSIGNMENT
    protected $fillable = [
        'content_category',
        'content_title',
        'content_url',
        'content_status',
        'is_deleted'
    ];
}
