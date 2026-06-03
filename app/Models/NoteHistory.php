<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class NoteHistory extends Model {
    protected $fillable = ['note_id', 'user_id', 'content'];

    // Relasi agar ketahuan siapa yang mengedit
    public function user() {
        return $this->belongsTo(User::class);
    }
}