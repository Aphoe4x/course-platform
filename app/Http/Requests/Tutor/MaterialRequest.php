<?php

namespace App\Http\Requests\Tutor;

use Illuminate\Foundation\Http\FormRequest;

class MaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isTutor() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'material_title' => ['required', 'string', 'max:255'],
            'lesson_id' => ['nullable', 'integer'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip,txt', 'max:20480'],
        ];
    }
}
