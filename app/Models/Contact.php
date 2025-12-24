<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $table = 'contact';
    protected $primaryKey = 'id_contact';

    protected $fillable = [
        'nama_perpus',
        'alamat_perpus',
        'email_perpus',
        'no_tlp',
    ];
}
