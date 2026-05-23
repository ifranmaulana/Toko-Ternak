<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pakan extends Model
{
    protected $table = 'PAKAN';
    protected $primaryKey = 'ID_PAKAN';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ID_PAKAN',
        'ID_KATEGORI',
        'NAMA_PAKAN',
        'STOK',
        'HARGA'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'ID_KATEGORI', 'ID_KATEGORI');
    }
}
