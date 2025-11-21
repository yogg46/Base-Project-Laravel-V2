<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Helpers\Uuids;

use App\Models\User;

class SocialAccountModels extends Model
{
    use HasFactory, Uuids;
    public $table       = 'social_account_afs';
    public $timestamps  = true;

    protected $fillable = [
        'id',
        'user_id',
        'provider_id',
        'provider_name'
    ];
}
