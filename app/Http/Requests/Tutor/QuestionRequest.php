<?php

namespace App\Http\Requests\Tutor;

use App\Models\Question;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuestionRequest extends FormRequest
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
            'question' => ['required', 'string', 'max:1000'],
            'type' => ['required', 'string', Rule::in([Question::TYPE_MULTIPLE_CHOICE, Question::TYPE_TRUE_FALSE])],
            'options' => ['required', 'array', 'min:2', 'max:6'],
            'options.*' => ['nullable', 'string', 'max:255'],
            'correct' => ['required', 'integer', 'min:0', 'max:5'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                if ($this->input('type') === Question::TYPE_TRUE_FALSE) {
                    return;
                }

                $options = collect($this->input('options', []))
                    ->map(fn ($option) => trim((string) $option));

                $filled = $options->filter(fn (string $option) => $option !== '');

                if ($filled->count() < 2) {
                    $validator->errors()->add('options', 'Provide at least two answer options.');

                    return;
                }

                $correct = (int) $this->input('correct');

                if (trim((string) $options->get($correct, '')) === '') {
                    $validator->errors()->add('correct', 'The correct answer must be one of the filled options.');
                }
            },
        ];
    }
}
