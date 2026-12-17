<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RumahIbadah extends Model
{
    protected $table = 'rumah_ibadah';
    protected $guarded = ['id'];

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function pengurus()
    {
        return $this->belongsTo(User::class, 'pengurus_id');
    }
}
