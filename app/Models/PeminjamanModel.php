<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id_peminjaman';
    protected $useAutoIncrement = true;
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'id_member',
        'id_book',
        'tgl_pinjam',
        'tgl_harus_kembali',
    ];

    protected $useTimestamps = false;
}
 
