<?php

namespace Api\Http\Controllers;

use Api\Http\Requests\FormRequest;
use Api\Services\FormService;

class FormController
{
    private FormService $formService;

    public function __construct(FormService $formService)
    {
        $this->formService = $formService;
    }

    public function store(FormRequest $request)
    {
        $this->formService->store($request);

        return response()->json(['message' => 'Form submitted successfully.'], 201);
    }
}