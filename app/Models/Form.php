<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    public $fillable = [
        'form_type',
        'name',
        'email',
        'phone',
        'message',
    ];

    public function attachments()
    {
        return $this->hasMany(FormAttachment::class);
    }
}
