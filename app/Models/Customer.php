<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Custumer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'phone_number',
        'address',
        'email'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
