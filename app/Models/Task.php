<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Tambahkan baris ini bro untuk bypass error MassAssignment
    protected $guarded = [];

    // Relasi yang kemarin kita bahas
    public function attachments()
    {
        return $this->hasMany(TaskAttachment::class);
    }

    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}