<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['nama', 'email', 'password', 'no_telp'];
    protected $hidden = ['password'];

    public function rumahIbadahDibuat()
    {
        return $this->hasMany(RumahIbadah::class, 'created_by');
    }

    public function rumahIbadahDikelola()
    {
        return $this->hasMany(RumahIbadah::class, 'pengurus_id');
    }
}
