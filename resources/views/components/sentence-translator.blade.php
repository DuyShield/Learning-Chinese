@props(['compact' => false])

<section class="{{ $compact ? '' : 'mt-6 sm:mt-8' }}">
    <div class="flex items-center gap-2 mb-3 sm:mb-5">
        <h2 class="text-lg font-bold text-ink">Dịch câu Trung - Việt</h2>
    </div>

    <form method="POST" action="{{ route('vocabulary.translate') }}" data-sentence-translator data-translate-url="{{ route('vocabulary.translate') }}">
        @csrf
        <div class="grid gap-3 sm:gap-4 md:grid-cols-[1fr_auto_1fr] md:items-center">
            <div class="flex flex-col gap-2">
                <label class="block text-sm font-semibold text-muted">
                    <span data-translate-source-label>Tiếng Trung</span>
                </label>
                <textarea name="sentence" data-translate-source maxlength="5000" rows="{{ $compact ? 3 : 4 }}" required placeholder="Nhập câu tiếng Trung cần dịch..." class="block w-full resize-y rounded-xl border border-line bg-white px-3 py-3 font-normal focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all"></textarea>
            </div>

            <button type="button" data-translate-swap aria-label="Đổi chiều dịch" title="Đổi chiều dịch" class="flex h-10 w-10 items-center justify-center rounded-xl border border-line bg-white text-primary shadow-sm hover:bg-primary hover:text-white hover:border-primary transition-all" aria-pressed="false">
                <i class="fa-solid fa-right-left text-base"></i>
            </button>

            <div class="flex flex-col gap-2">
                <label class="block text-sm font-semibold text-muted">
                    <span data-translate-target-label>Tiếng Việt</span>
                </label>
                <textarea name="translation" data-translate-target rows="{{ $compact ? 3 : 4 }}" readonly aria-live="polite" placeholder="Bản dịch sẽ hiện ở đây..." class="block w-full resize-y rounded-xl border border-line bg-slate-50 px-3 py-3 font-normal text-ink focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all"></textarea>
                <p data-translate-pinyin-output hidden class="rounded-lg bg-blue-50 px-3 py-2 text-sm text-primary">
                    <span class="font-semibold">Phiên âm pinyin:</span>
                    <span data-translate-pinyin></span>
                </p>
            </div>
        </div>

        <div class="mt-3 flex items-center gap-2 px-3 py-2 rounded-lg bg-slate-50 border border-line">
            <span data-translate-status class="text-sm text-muted font-medium" role="status" aria-live="polite">Sẵn sàng dịch.</span>
        </div>
    </form>
</section>