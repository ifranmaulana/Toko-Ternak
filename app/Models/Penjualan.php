<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CaseAgnosticAttributes;

class Penjualan extends Model
{
    use CaseAgnosticAttributes;

    protected $table = 'PENJUALAN';
    protected $primaryKey = 'ID_PENJUALAN';
    public $incrementing = false; // often generated manually or via procedure
    public $timestamps = false;

    protected $fillable = [
        'ID_PENJUALAN',
        'ID_PELANGGAN',
        'TANGGAL_TRANS',
        'TOTAL_HARGA'
    ];

    protected $casts = [
        'TANGGAL_TRANS' => 'datetime'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'ID_PELANGGAN', 'ID_PELANGGAN');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'ID_PENJUALAN', 'ID_PENJUALAN');
    }
}
