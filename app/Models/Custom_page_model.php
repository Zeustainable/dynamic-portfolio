<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Custom_page_model extends Model
{
    // SET TIMESTAMP FALSE (when doesn't have any date or time)
    public $timestamps = false;

    // DATABASE TABLE
    protected $table = 'custom_page_table';
    
    // MASS ASSIGNMENT
    protected $fillable = [
        'header_text',
        'background_color',
        'text_color',
        'footer_main_text',
        'footer_sub_text',
        'icon_slot_one',
        'url_slot_one',
        'icon_slot_two',
        'url_slot_two',
        'icon_slot_three',
        'url_slot_three',
        'icon_slot_four',
        'url_slot_four'
    ];
}