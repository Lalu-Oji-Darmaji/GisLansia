<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Lansia extends Model
{
    use HasUuids;

    protected $table = 'lansias';

    protected $primaryKey = 'uuid';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'uuid',
        'nik',
        'note',
        'foto',
        'status',
        'user_id',
        'rw',
        'rt',
        'alamat',
        'desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'umur',
        'tanggal_lahir',
        'nama',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Notifikasi (polymorphic)
     */
    public function notifikasis()
    {
        return $this->morphMany(Notifikasi::class, 'notifiable');
    }
}
