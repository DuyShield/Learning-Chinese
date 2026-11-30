@php
    $hanziValue = $word === null ? old('hanzi', '') : $word->hanzi;
    $pinyinValue = $word === null ? old('pinyin', '') : $word->pinyin;
    $meaningValue = $word === null ? old('meaning', '') : $word->meaning;
    $partOfSpeechValue = $word === null ? old('part_of_speech', '') : $word->part_of_speech;
    $hskLevelValue = $word === null ? old('hsk_level', '') : $word->hsk_level;
    $audioUrlValue = $word === null ? old('audio_url', '') : $word->audio_url;
    $exampleHanziValue = $word === null ? old('example_hanzi', '') : $word->example_hanzi;
    $examplePinyinValue = $word === null ? old('example_pinyin', '') : $word->example_pinyin;
    $exampleAudioUrlValue = $word === null ? old('example_audio_url', '') : $word->example_audio_url;
    $exampleMeaningValue = $word === null ? old('example_meaning', '') : $word->example_meaning;
@endphp
<div class="grid gap-4 sm:grid-cols-2">
    <label class="block text-sm font-semibold">Chữ Hán
        <input name="hanzi" value="{{ $hanziValue }}" maxlength="50" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
    </label>
    <label class="block text-sm font-semibold">Pinyin
        <input name="pinyin" value="{{ $pinyinValue }}" maxlength="100" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
    </label>
    <label class="block text-sm font-semibold">Nghĩa tiếng Việt
        <input name="meaning" value="{{ $meaningValue }}" maxlength="255" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
    </label>
    <label class="block text-sm font-semibold">Từ loại
        <select name="part_of_speech" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
            <option value="">Chưa phân loại</option>
            @foreach (config('vocabulary.part_of_speech', []) as $partOfSpeech)
                <option value="{{ $partOfSpeech['value'] }}" @selected($partOfSpeechValue === $partOfSpeech['value'])>{{ $partOfSpeech['label'] }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-sm font-semibold">Cấp độ HSK
        <select name="hsk_level" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
            <option value="">Chưa phân loại</option>
            @foreach (['HSK1','HSK2','HSK3','HSK4','HSK5','HSK6'] as $level)
                <option value="{{ $level }}" @selected($hskLevelValue === $level)>{{ $level }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-sm font-semibold">Audio từ vựng
        <input name="audio_url" value="{{ $audioUrlValue }}" maxlength="255" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
    </label>
    <div class="sm:col-span-2 p-5 mt-2 bg-slate-50 rounded-xl border border-line">
        <div class="flex items-center gap-2 mb-3">
            <h3 class="text-base font-bold text-ink">Dịch câu ví dụ (tiếng Việt)</h3>
            <p class="text-xs text-muted">Tự dịch bằng MyMemory sau khi bạn ngừng nhập. Tối đa 500 byte/câu, 5.000 ký tự/ngày khi dùng ẩn danh.</p>
        </div>

        <div class="grid gap-3 md:grid-cols-[1fr_auto_1fr] md:items-center">
            <div class="flex flex-col gap-2">
                <label class="flex items-center gap-2 text-xs font-semibold text-muted">
                    <span data-translate-source-label>Tiếng Trung</span>
                </label>
                <input name="example_hanzi" value="{{ $exampleHanziValue }}" data-translate-source maxlength="255" class="block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all">
            </div>

            <button type="button" data-translate-swap aria-label="Đổi chiều dịch" title="Đổi chiều dịch" class="flex h-9 w-9 items-center justify-center rounded-lg border border-line bg-white text-primary shadow-sm hover:bg-primary hover:text-white hover:border-primary transition-all" aria-pressed="false">
                <i class="fa-solid fa-right-left text-sm"></i>
            </button>

            <div class="flex flex-col gap-2">
                <label class="flex items-center gap-2 text-xs font-semibold text-muted">
                    <span data-translate-target-label>Tiếng Việt</span>
                </label>
                <textarea name="example_meaning" data-translate-target maxlength="255" rows="2" class="block w-full resize-y rounded-xl border border-line bg-white px-3 py-2.5 font-normal text-ink focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all">{{ $exampleMeaningValue }}</textarea>
            </div>
        </div>

        <div class="mt-3 flex items-center gap-2 px-3 py-2 rounded-lg bg-white border border-line">
            <span data-translate-status class="text-xs text-muted font-medium" role="status" aria-live="polite">Sẵn sàng dịch.</span>
        </div>
    </div>

    <label class="block text-sm font-semibold">Pinyin câu ví dụ
        <input name="example_pinyin" value="{{ $examplePinyinValue }}" maxlength="255" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
    </label>
    <label class="block text-sm font-semibold">Audio câu ví dụ
        <input name="example_audio_url" value="{{ $exampleAudioUrlValue }}" maxlength="255" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
    </label>
</div>
