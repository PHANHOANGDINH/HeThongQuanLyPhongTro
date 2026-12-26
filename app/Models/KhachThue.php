<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhachThue extends Model
{
    protected $fillable = [
        'ho_ten',
        'so_dien_thoai',
        'cccd',
        'que_quan',
    ];
}
