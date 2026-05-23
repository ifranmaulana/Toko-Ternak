<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'AUDIT_LOG';
    protected $primaryKey = 'ID_LOG';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ID_LOG',
        'AKSI',
        'PENGGUNA',
        'WAKTU',
        'KETERANGAN'
    ];

    protected $casts = [
        'WAKTU' => 'datetime'
    ];
}
