<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    // Tambahkan 'content' dan 'folder_id' di sini agar bisa di-save!
    protected $fillable = [
        'user_id', 
        'folder_id', 
        'title', 
        'content'
    ];
}