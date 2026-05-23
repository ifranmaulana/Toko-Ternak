<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CaseAgnosticAttributes;

class User extends Model
{
    use CaseAgnosticAttributes;

    protected $table = 'USERS';
    protected $primaryKey = 'ID_USER';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ID_USER',
        'USERNAME',
        'PASSWORD',
        'ROLE',
        'NAMA_LENGKAP',
        'CREATED_AT'
    ];
}
