<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenguji extends Model
{
    protected $table = 'detail_penguji';
    protected $fillable = ['penetapan_id', 'dosen_id', 'status'];
}
