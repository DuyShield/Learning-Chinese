<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dịch thuật - Zimora</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/TraTuVung.css', 'resources/js/app.js', 'resources/js/translation-page.js'])
</head>
<body>
    <div class="layout">
        <x-sidebar active="translation" />

        <main class="main">
            <x-navbar-user
                title="Dịch thuật"
                subtitle="Dịch câu, hình ảnh và tài liệu Trung - Việt"
                icon="fa-language"
            />

            <div class="content">
                @if (session('status'))
                    <p class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800" role="status">
                        {{ session('status') }}
                    </p>
                @endif

                <section class="card p-5 sm:p-7">
                    <div class="mb-6">
                        <h2 class="text-xl font-bold">Dịch nội dung</h2>
                        <p class="mt-2 text-sm leading-6 text-muted">
                            Nhập văn bản hoặc chọn ảnh, PDF, Word (.docx) hay tệp .txt để trích xuất nội dung.
                        </p>
                    </div>

                    <form
                        id="translationForm"
                        data-translation-form
                        data-translate-url="{{ route('translation.translate') }}"
                        data-delete-url-template="{{ route('translation.history.destroy', ['history' => '__ID__']) }}"
                    >
                        @csrf

                        <div class="grid gap-3 md:grid-cols-[1fr_auto_1fr] md:items-end">
                            <label class="block text-sm font-semibold">
                                Ngôn ngữ nguồn
                                <select name="source" data-translation-source-language class="mt-2 block w-full rounded-xl border border-line bg-white px-3 py-3 font-normal">
                                    <option value="zh-CN">Tiếng Trung</option>
                                    <option value="vi">Tiếng Việt</option>
                                </select>
                            </label>

                            <button type="button" data-translation-swap aria-label="Đổi chiều dịch" title="Đổi chiều dịch" class="mx-auto grid size-11 place-items-center rounded-xl border border-line bg-white text-primary transition hover:bg-primary hover:text-white md:mb-0.5">
                                <i class="fa-solid fa-right-left" aria-hidden="true"></i>
                            </button>

                            <label class="block text-sm font-semibold">
                                Ngôn ngữ đích
                                <select name="target" data-translation-target-language class="mt-2 block w-full rounded-xl border border-line bg-white px-3 py-3 font-normal">
                                    <option value="vi">Tiếng Việt</option>
                                    <option value="zh-CN">Tiếng Trung</option>
                                </select>
                            </label>
                        </div>

                        <div class="mt-5 grid gap-5 lg:grid-cols-2">
                            <label class="block text-sm font-semibold">
                                Nội dung cần dịch
                                <textarea
                                    name="text"
                                    data-translation-source
                                    rows="9"
                                    maxlength="5000"
                                    required
                                    placeholder="Nhập hoặc dán nội dung cần dịch..."
                                    class="mt-2 block w-full resize-y rounded-xl border border-line bg-white px-4 py-3 font-normal leading-7 outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                                ></textarea>
                                <span class="mt-2 block text-xs font-normal text-muted" data-translation-byte-count>Giới hạn 5.000 byte mỗi lần dịch.</span>
                            </label>

                            <div class="block text-sm font-semibold">
                                <p>Bản dịch</p>
                                <div
                                    data-translation-result
                                    aria-live="polite"
                                    data-placeholder="Bản dịch sẽ tự hiển thị ở đây..."
                                    class="translation-result-panel mt-2"
                                >Bản dịch sẽ tự hiển thị ở đây...</div>
                                <p data-translation-pinyin-output hidden class="mt-2 rounded-lg bg-blue-50 px-3 py-2 text-sm text-primary">
                                    <span class="font-semibold">Phiên âm pinyin:</span>
                                    <span data-translation-pinyin></span>
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-wrap items-center gap-3">
                            <label for="translationFile" class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-line bg-white px-4 py-3 text-sm font-semibold text-ink transition hover:border-primary hover:text-primary">
                                <i class="fa-solid fa-paperclip" aria-hidden="true"></i>
                                Chọn ảnh hoặc tài liệu
                            </label>
                            <input
                                id="translationFile"
                                type="file"
                                data-translation-file
                                accept="image/png,image/jpeg,image/webp,.pdf,.docx,.txt"
                                class="sr-only"
                            >
                            <span class="min-w-0 flex-1 text-sm text-muted" data-translation-file-name>Chưa chọn tệp</span>
                        </div>

                        <p class="mt-4 rounded-xl border border-blue-100 bg-blue-50 p-4 text-xs leading-5 text-slate-600">
                            Ảnh và tệp được đọc ngay trên trình duyệt, không tải lên máy chủ. Nội dung được dịch tự động sẽ gửi đến MyMemory và lưu trong lịch sử riêng của tài khoản.
                        </p>
                        <p class="mt-2 text-sm text-muted" data-translation-status role="status" aria-live="polite">
                            Nhập nội dung để dịch tự động.
                        </p>
                    </form>
                </section>

                <section id="translation-history" class="mt-8">
                    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Cá nhân</p>
                            <h2 class="mt-1 text-xl font-bold">Lịch sử dịch</h2>
                        </div>
                        <span class="text-sm text-muted">{{ $history->total() }} bản dịch</span>
                    </div>

                    <div data-translation-history-list class="grid gap-4">
                        @foreach ($history as $item)
                            <article class="card p-5" data-history-item="{{ $item->id }}">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="font-semibold">
                                            {{ $item->source_language === 'zh-CN' ? 'Tiếng Trung' : 'Tiếng Việt' }}
                                            <i class="fa-solid fa-arrow-right mx-1 text-xs text-muted" aria-hidden="true"></i>
                                            {{ $item->target_language === 'zh-CN' ? 'Tiếng Trung' : 'Tiếng Việt' }}
                                        </p>
                                        <p class="mt-1 text-xs text-muted">
                                            {{ $item->created_at->format('d/m/Y H:i') }}
                                            @if ($item->source_file_name)
                                                <span class="mx-1">·</span>
                                                <i class="fa-solid fa-paperclip" aria-hidden="true"></i>
                                                {{ $item->source_file_name }}
                                            @endif
                                        </p>
                                    </div>
                                    <form action="{{ route('translation.history.destroy', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg px-3 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50">
                                            <i class="fa-regular fa-trash-can mr-1" aria-hidden="true"></i>
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                                <div class="mt-4 grid gap-3 md:grid-cols-2">
                                    <div class="rounded-xl bg-slate-50 p-4">
                                        <p class="mb-2 text-xs font-bold uppercase tracking-wide text-muted">Nội dung gốc</p>
                                        <p class="whitespace-pre-wrap break-words text-sm leading-6">{{ $item->source_text }}</p>
                                    </div>
                                    <div class="rounded-xl bg-blue-50 p-4">
                                        <p class="mb-2 text-xs font-bold uppercase tracking-wide text-primary">Bản dịch</p>
                                        <p class="whitespace-pre-wrap break-words text-sm leading-6">{{ $item->translated_text }}</p>
                                        @if ($item->translated_pinyin)
                                            <p class="mt-2 border-t border-blue-100 pt-2 text-sm font-medium text-primary">
                                                <span class="font-semibold">Phiên âm pinyin:</span>
                                                {{ $item->translated_pinyin }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div data-translation-history-empty @class(['card mt-4 p-8 text-center text-sm text-muted', 'hidden' => $history->isNotEmpty()])>
                        Lịch sử dịch của bạn sẽ hiển thị ở đây.
                    </div>

                    <div class="mt-5">{{ $history->links() }}</div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
