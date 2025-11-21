<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\SoftDeletes;

use App\Helpers\Uuids;
use App\Models\Services\RoleModels;
use App\Models\Services\InstansiModels;
use App\Models\Services\PegawaiModels;

use App\Helpers\EncryptionTrait;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, Uuids, EncryptionTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    // protected $primaryKey   = 'id';
    // protected $keyType      = 'string';
    // public $incrementing    = false;

    protected $fillable = [
        'id',
        'username',
        'user_name',
        'password',
        'name',


        'roles',
        'st_user'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed'
        ];
    }

    public function toRoleModels()
    {
        return $this->belongsTo(RoleModels::class, 'roles', 'id');
    }

    public function toInstansiModels()
    {
        return $this->belongsTo(InstansiModels::class, 'fk_instansi_id', 'id');
    }



    public function scopeSearch($query, $value)
    {
        $key = config('encryption.encryption_key');

        if (!$key) {
            throw new \Exception('AES_ENCRYPTION_KEY Tidak Ditemukan');
        }

        $query->whereRaw("AES_DECRYPT(UNHEX(pegawai.nama), ?) LIKE ?", [$key, "%{$value}%"])
            ->orWhereRaw("AES_DECRYPT(UNHEX(pegawai.jabatan), ?) LIKE ?", [$key, "%{$value}%"])
            ->orWhere('users.email', 'like', "%{$value}%")
            ->orWhere('role_afs.role', 'like', "%{$value}%")
            ->orWhere('instansi_afs.instansi', 'like', "%{$value}%");

        return $query;
    }

}
