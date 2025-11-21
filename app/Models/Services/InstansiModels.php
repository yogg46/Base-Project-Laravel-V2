<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Services\KategoriInstansiModels;

use App\Helpers\Uuids;

class InstansiModels extends Model
{
    use HasFactory, SoftDeletes, Uuids;

    public $table       = 'instansi_afs';
    public $timestamps  = true;

    protected $fillable = [
        'id',
        'instansi',
        'link',
        'fk_id_kategori',
    ];

    public function scopeSearch($query, $value){
        $query->where('instansi','like',"%{$value}%")
              ->orWhere('kategori_instansi_afs.kategori','like',"%{$value}%");
    }
}
