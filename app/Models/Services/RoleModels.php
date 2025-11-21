<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RoleModels extends Model
{
    use HasFactory, SoftDeletes;

    public $table       = 'role_afs';
    public $timestamps  = true;
    protected $guarded  = ['id'];
}
