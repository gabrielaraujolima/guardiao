<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDetails extends Model
{
    protected $table = 'users_details';

    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'nome',
        'cpf',
        'telefone',
    ];

    public $timestamps = false;
}
