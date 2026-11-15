<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    public $fillable = [
        'form_type',
        'name',
        'surname',
        'email',
        'phone',
        'message',
    ];

    public function attachments()
    {
        return $this->hasMany(FormAttachment::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->name} {$this->surname}");
    }
}
