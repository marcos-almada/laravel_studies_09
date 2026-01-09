<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    // atributos ocultos na serialização
    protected $hidden = ['password', 'token'];
}
