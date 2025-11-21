<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Helpers\Uuids;

class KategoriInstansiModels extends Model
{
    use HasFactory, SoftDeletes, Uuids;

    public $table       = 'kategori_instansi_afs';
    public $timestamps  = true;

    protected $fillable = [
        'id',
        'urutan',
        'kategori',
        'publish',
      
    ];

    public function scopeSearch($query, $value){
        $query->where('kategori', 'like', "%{$value}%");
    }
}
