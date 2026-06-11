<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $keyType = 'string';
public $incrementing = false;
    public function user(){
        return $this->belongsToMany(User::class);
    }
}
