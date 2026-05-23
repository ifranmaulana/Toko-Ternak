<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CaseAgnosticAttributes;

class Kategori extends Model
{
    use CaseAgnosticAttributes;

    protected $table = 'KATEGORI';
    protected $primaryKey = 'ID_KATEGORI';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ID_KATEGORI',
        'NAMA_KATEGORI'
    ];

    public function pakan()
    {
        return $this->hasMany(Pakan::class, 'ID_KATEGORI', 'ID_KATEGORI');
    }
}
