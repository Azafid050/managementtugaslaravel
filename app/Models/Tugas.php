<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas'; // opsional kalau nama tabel bukan jamak baku

    public function user()
    {
        return $this->belongsTo(User::class);
        // 'user_id' -> nama kolom foreign key di tabel tugas
    }
}
