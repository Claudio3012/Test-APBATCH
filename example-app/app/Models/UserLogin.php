<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Auth\Authenticatable as AuthenticableTrait;
use Illuminate\Contracts\Auth\Authenticatable;

class UserLogin extends Model implements JWTSubject, Authenticatable
{
    use HasFactory, AuthenticableTrait;

    protected $table = 'UserLogin';
    protected $primaryKey = 'kduser';

    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'kduser',
        'username',
        'password',
        'nama',
        'hakakses',
        'kdklinik',
        'kdcabang'
    ];

    protected $hidden = [
        'password'
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}