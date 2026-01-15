<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserModel extends Model
{
   protected $fillable = [
        'userName',
        'email',    
        'password',
    ];
}
