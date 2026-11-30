@php
    $type = $question?->question_type ?? 'MULTIPLE_CHOICE';
    $section = $question?->section ?? ($enabledSkills[0] ?? 'LISTENING');
    $options = $question?->options ?? ['', '', '', ''];
    if ($options === []) $options = ['', '', '', ''];
    $correctOptionIndexes = $question?->correct_option_indexes ?? [0];
    $choiceTypes = \App\Support\ExamQuestionCatalog::CHOICE_TYPES;
    $hasChoices = \in_array($type, $choiceTypes, true) || $type === 'REORDER';
@endphp
<form method="POST" action="{{ $action }}" class="grid gap-4 md:grid-cols-2" data-exam-question-form>
    @csrf
    @if ($method === 'PATCH') @method('PATCH') @endif
    <label class="text-sm font-semibold">Kỹ năng
        <select name="question[section]" data-question-section required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
            @foreach ($enabledSkills as $value)
                <option value="{{ $value }}" @selected($section === $value)>{{ \App\Support\ExamQuestionCatalog::SECTIONS[$value] }}</option>
            @endforeach
        </select>
    </label>
    <label class="text-sm font-semibold">Dạng trả lời
        <select name="question[question_type]" data-question-type required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
            @foreach (\App\Support\ExamQuestionCatalog::TYPES as $value => $label)
                <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label class="text-sm font-semibold md:col-span-2">Nội dung câu hỏi
        <textarea name="question[prompt]" required maxlength="5000" rows="2" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">{{ $question?->prompt }}</textarea>
    </label>
    <div data-section-fields="LISTENING" @if ($section !== 'LISTENING') hidden @endif class="md:col-span-2">
        <label class="text-sm font-semibold">Đường dẫn audio
            <input name="question[audio_url]" value="{{ $question?->audio_url }}" maxlength="255" @required($section === 'LISTENING') @disabled($section !== 'LISTENING') class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal" placeholder="https://...">
        </label>
        <p class="mt-1 text-xs text-muted">Dán URL tệp âm thanh mà trình duyệt có thể phát.</p>
    </div>
    <label data-section-fields="READING" @if ($section !== 'READING') hidden @endif class="text-sm font-semibold md:col-span-2">
        Đoạn văn đọc
        <textarea name="question[passage]" rows="4" @required($section === 'READING') @disabled($section !== 'READING') class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">{{ $question?->passage }}</textarea>
    </label>
    <div data-question-choices @if (! $hasChoices) hidden @endif class="rounded-xl border border-line p-4 md:col-span-2">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="font-semibold">Lựa chọn</h3>
                <p class="text-xs text-muted" data-correct-hint>Đánh dấu đáp án đúng. Câu nhiều lựa chọn có thể đánh dấu nhiều đáp án.</p>
            </div>
            <button type="button" data-add-option class="rounded-lg border border-line px-3 py-2 text-sm font-semibold hover:bg-page">Thêm lựa chọn</button>
        </div>
        <div class="grid gap-2" data-option-list>
            @foreach ($options as $index => $option)
                <div class="flex items-center gap-2" data-option-row>
                    <input type="text" name="question[options][]" value="{{ $option }}" maxlength="255" @required($hasChoices) @disabled(! $hasChoices) class="min-w-0 flex-1 rounded-xl border border-line bg-white px-3 py-2.5 font-normal" placeholder="Nội dung lựa chọn">
                    <label data-correct-control class="flex shrink-0 items-center gap-1 text-xs font-medium text-muted">
                        <input data-option-correct type="{{ $type === 'MULTI_SELECT' ? 'checkbox' : 'radio' }}" name="question[correct_options][]" value="{{ $index }}" @checked(\in_array($index, $correctOptionIndexes, true)) @disabled(! \in_array($type, $choiceTypes, true))>
                        Đúng
                    </label>
                    <button type="button" data-remove-option class="grid size-9 shrink-0 place-items-center rounded-lg text-red-600 hover:bg-red-50" aria-label="Xóa lựa chọn"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                </div>
            @endforeach
        </div>
        <p class="mt-2 text-xs text-muted" data-reorder-hint @if ($type !== 'REORDER') hidden @endif>Nhập các từ/cụm từ ở thứ tự đáp án chuẩn; học viên sẽ sắp xếp lại.</p>
    </div>
    <label data-text-answer @if (\in_array($type, $choiceTypes, true)) hidden @endif class="text-sm font-semibold md:col-span-2">
        Đáp án chuẩn
        <textarea name="question[correct_answer]" rows="2" maxlength="5000" @required(! \in_array($type, $choiceTypes, true)) @disabled(\in_array($type, $choiceTypes, true)) class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">{{ $question && ! \in_array($type, $choiceTypes, true) ? $question->correct_answer : '' }}</textarea>
        <span data-speaking-hint @if ($type !== 'SPEAKING') hidden @endif class="mt-1 block text-xs font-normal text-muted">Câu trả lời được chấm theo nội dung nhận dạng giọng nói, không đánh giá thanh điệu hoặc phát âm.</span>
    </label>
    <label class="text-sm font-semibold">Điểm
        <input name="question[points]" type="number" min="0.01" max="999.99" step="0.01" value="{{ $question?->points ?? 1 }}" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
    </label>
    <label class="text-sm font-semibold">Thứ tự
        <input name="question[order_index]" type="number" min="0" value="{{ $question?->order_index ?? 0 }}" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
    </label>
    <div class="md:col-span-2">
        <button class="rounded-xl bg-primary px-5 py-2.5 font-semibold text-white hover:bg-primary-dark">
            {{ $question ? 'Lưu câu hỏi' : 'Thêm câu hỏi vào bài thi' }}
        </button>
    </div>
</form>
