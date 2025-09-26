<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resume_body_model extends Model
{
    // SET TIMESTAMP FALSE (when doesn't have any date or time)
    public $timestamps = false;

    // DATABASE TABLE
    protected $table = 'resume_body_table';
    
    // MASS ASSIGNMENT
    protected $fillable = [
        'content_category',
        'format_type',
        'content_title',
        'content_data',
        'from_month',
        'from_year',
        'to_month',
        'to_year',
        'content_status',
        'is_deleted'
    ];
}