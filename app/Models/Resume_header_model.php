<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resume_header_model extends Model
{
    // SET TIMESTAMP FALSE (when doesn't have any date or time)
    public $timestamps = false;

    // DATABASE TABLE
    protected $table = 'resume_header_table_copy';
    
    // MASS ASSIGNMENT
    protected $fillable = [
        'applicant_name',
        'applicant_objective',
        
        'icon_slot_one',
        'title_slot_one',
        'url_slot_one',

        'icon_slot_two',
        'title_slot_two',
        'url_slot_two',

        'icon_slot_three',
        'title_slot_three',
        'url_slot_three',

        'icon_slot_four',
        'title_slot_four',
        'url_slot_four',

        'location_url',
        'location_embed',
        'location_description'
    ];
}