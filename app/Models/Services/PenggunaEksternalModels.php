<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Helpers\Uuids;

class PenggunaEksternalModels extends Model
{
    use HasFactory, SoftDeletes, Uuids;

    public $table       = 'pengguna_eksternal_afs';
    public $timestamps  = true;

    protected $fillable = [
        'id',
        'nik',
        'nama',
        'alamat',
        'notelp'
    ];

    public function scopeSearch($query, $value)
    {
        $key = config('encryption.encryption_key');

        if (!$key) {
            throw new \Exception('AES_ENCRYPTION_KEY Tidak Ditemukan');
        }

        $query->whereRaw("AES_DECRYPT(UNHEX(pengguna_eksternal_afs.nik), ?) LIKE ?", [$key, "%{$value}%"])
            ->orWhereRaw("AES_DECRYPT(UNHEX(pengguna_eksternal_afs.nama), ?) LIKE ?", [$key, "%{$value}%"])
            ->orWhere('users.email', 'like', "%{$value}%")
            ->orWhere('role_afs.role', 'like', "%{$value}%");

        return $query;
    }
}
