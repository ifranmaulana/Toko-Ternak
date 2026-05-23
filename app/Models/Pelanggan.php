<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CaseAgnosticAttributes;

class Pelanggan extends Model
{
    use CaseAgnosticAttributes;

    protected $table = 'PELANGGAN';
    protected $primaryKey = 'ID_PELANGGAN';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ID_PELANGGAN',
        'NAMA_PELANGGAN',
        'TELEPON'
    ];

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'ID_PELANGGAN', 'ID_PELANGGAN');
    }
}
