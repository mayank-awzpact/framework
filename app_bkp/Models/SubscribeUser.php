<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscribeUser extends Model
{
    protected $table = 'subscribe_users';

    protected $fillable = [
        'email',
    ];
}
