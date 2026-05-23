<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CaseAgnosticAttributes;

class DetailPenjualan extends Model
{
    use CaseAgnosticAttributes;

    protected $table = 'DETAIL_PENJUALAN';
    protected $primaryKey = 'ID_DETAIL';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ID_DETAIL',
        'ID_PENJUALAN',
        'ID_PAKAN',
        'JUMLAH',
        'SUBTOTAL'
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'ID_PENJUALAN', 'ID_PENJUALAN');
    }

    public function pakan()
    {
        return $this->belongsTo(Pakan::class, 'ID_PAKAN', 'ID_PAKAN');
    }
}
