<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Login_model extends Authenticatable
{
    use Notifiable;

    // SET TIMESTAMP FALSE (when doesn't have any date or time)
    public $timestamps = false;

    // DATABASE TABLE
    protected $table = 'account_table';
    
    // MASS ASSIGNMENT
    protected $fillable = [
        'username',
        'first_name',
        'last_name',
        'email_address',
        'password'
    ];

    // hide password when returning user data
    protected $hidden = [
        'password',
    ];
}