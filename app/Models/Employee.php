<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
    ];

    public function guests()
    {
        return $this->hasMany(Guest::class, 'karyawan_id');
    }
}
