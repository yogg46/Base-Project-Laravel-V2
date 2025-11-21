<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StatusModels extends Model
{
    use HasFactory, SoftDeletes;

    public $table       = 'status_afs';
    public $timestamps  = true;

    protected $fillable = [
        'id',
        'status',
        'deskripsi'
    ];
}
