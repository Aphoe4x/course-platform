<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    use HasFactory;

    public const TYPE_MULTIPLE_CHOICE = 'multiple_choice';
    public const TYPE_TRUE_FALSE = 'true_false';

    protected $fillable = [
        'quiz_id',
        'question',
        'type',
        'options',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'position' => 'integer',
        ];
    }

    /** @return BelongsTo<Quiz, $this> */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Options are stored as a list of {@see ['text' => string, 'correct' => bool]}.
     *
     * @return list<array{text:string,correct:bool}>
     */
    public function optionList(): array
    {
        return collect($this->options ?? [])
            ->map(fn ($option) => [
                'text' => (string) ($option['text'] ?? ''),
                'correct' => (bool) ($option['correct'] ?? false),
            ])
            ->values()
            ->all();
    }

    public function correctIndex(): ?int
    {
        foreach ($this->optionList() as $index => $option) {
            if ($option['correct']) {
                return $index;
            }
        }

        return null;
    }
}
