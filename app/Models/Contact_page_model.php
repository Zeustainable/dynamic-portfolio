<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact_page_model extends Model
{
    // SET TIMESTAMP FALSE (when doesn't have any date or time)
    public $timestamps = false;

    // DATABASE TABLE
    protected $table = 'contact_page_table';
    
    // MASS ASSIGNMENT
    protected $fillable = [
        'contact_name',
        'contact_description',
        'contact_url',
        'complete_file_name',
        'file_name',
        'file_type',
        'file_path',
        'content_status',
        'is_deleted'
    ];
}