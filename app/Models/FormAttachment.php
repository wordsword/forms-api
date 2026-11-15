<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormAttachment extends Model
{
    public $fillable = [
        'form_id',
        'file_path',
    ];

    public $timestamps = false;

    public function form()
    {
        return $this->belongsTo(Form::class);
    }
}
