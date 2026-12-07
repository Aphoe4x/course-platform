@php
    $question = $question ?? null;
    $optionList = $question?->optionList() ?? [];
    $values = [];

    for ($i = 0; $i < 4; $i++) {
        $values[$i] = old('options.'.$i, $optionList[$i]['text'] ?? '');
    }

    $correct = (int) old('correct', $question?->correctIndex() ?? 0);
    $type = old('type', $question?->type ?? \App\Models\Question::TYPE_MULTIPLE_CHOICE);
@endphp

<div class="field {{ $errors->has('question') ? 'has-error' : '' }}">
    <label for="question-text">Question</label>
    <textarea id="question-text" name="question" class="textarea" rows="3" maxlength="1000" required
              placeholder="What do you want to check?">{{ old('question', $question->question ?? '') }}</textarea>
    @error('question') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field {{ $errors->has('type') ? 'has-error' : '' }}">
    <label for="question-type">Answer type</label>
    <select id="question-type" name="type" class="select" required>
        <option value="multiple_choice" @selected($type === 'multiple_choice')>Multiple choice</option>
        <option value="true_false" @selected($type === 'true_false')>True / false</option>
    </select>
    @error('type') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field {{ $errors->has('options') ? 'has-error' : '' }}">
    <label>Answer options</label>

    <div class="stack" style="gap: 10px;">
        @foreach ($values as $index => $value)
            <label class="question-option-row" data-option-row>
                <span class="option-letter">{{ chr(65 + $index) }}</span>
                <input type="text" name="options[{{ $index }}]" class="input"
                       value="{{ $value }}" maxlength="255"
                       placeholder="Option {{ $index + 1 }}">
            </label>
        @endforeach
    </div>

    <div class="hint">Leave an option blank to use fewer than four choices.</div>
    @error('options') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field {{ $errors->has('correct') ? 'has-error' : '' }}">
    <label for="question-correct">Correct answer</label>
    <select id="question-correct" name="correct" class="select" required>
        @foreach ($values as $index => $value)
            <option value="{{ $index }}" @selected($correct === $index) data-option-label>
                {{ chr(65 + $index) }}
            </option>
        @endforeach
    </select>
    @error('correct') <div class="error">{{ $message }}</div> @enderror
</div>

@once
    <script>
        (() => {
            const type = document.getElementById('question-type');
            const rows = Array.from(document.querySelectorAll('[data-option-row]'));
            const correct = document.getElementById('question-correct');
            if (!type || !rows.length || !correct) return;

            const sync = () => {
                const isTrueFalse = type.value === 'true_false';

                rows.forEach((row, index) => {
                    const input = row.querySelector('input');

                    if (isTrueFalse) {
                        row.style.display = index < 2 ? '' : 'none';
                        input.readOnly = true;

                        if (index < 2) {
                            input.value = index === 0 ? 'True' : 'False';
                        }
                    } else {
                        row.style.display = '';
                        input.readOnly = false;

                        if (input.value === 'True' || input.value === 'False') {
                            input.value = '';
                        }
                    }

                    const choice = correct.options[index];
                    if (choice) {
                        choice.hidden = isTrueFalse && index > 1;
                    }
                });

                if (isTrueFalse && Number(correct.value) > 1) {
                    correct.value = '0';
                }
            };

            type.addEventListener('change', sync);
            sync();
        })();
    </script>
@endonce
