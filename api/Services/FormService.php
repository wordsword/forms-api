<?php

namespace Api\Services;

use Api\Http\Requests\FormRequest;
use Illuminate\Http\UploadedFile;

class FormService
{
    public function store(FormRequest $request)
    {
        $formData = $request->only(['form_type', 'name', 'surname', 'email', 'phone', 'message']);

        $form = \App\Models\Form::create($formData);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $this->storeAttachment($file, $form);
            }
        }
    }

    public function storeAttachment(UploadedFile $file, \App\Models\Form $form)
    {
        $path = $file->store('attachments', 'public');

        $form->attachments()->create([
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
        ]);
    }
}