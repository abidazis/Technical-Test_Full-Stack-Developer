<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskAttachment extends Model
{
    protected $guarded = [];
    public function attachments() { return $this->hasMany(TaskAttachment::class); }
    public function comments() { return $this->hasMany(TaskComment::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
