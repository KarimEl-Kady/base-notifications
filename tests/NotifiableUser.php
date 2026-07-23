<?php

namespace Local\Notifications\Tests;

use Illuminate\Database\Eloquent\Model;
use Local\Notifications\Concerns\Notifiable;

class NotifiableUser extends Model
{
    use Notifiable;

    protected $table = 'users';

    protected $guarded = [];

    public $timestamps = false;
}
