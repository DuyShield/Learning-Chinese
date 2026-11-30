import * as pdfjsLib from 'pdfjs-dist';
import pdfjsWorker from 'pdfjs-dist/build/pdf.worker.min.mjs?url';
import tesseractWorker from 'tesseract.js/dist/worker.min.js?url';

pdfjsLib.GlobalWorkerOptions.workerSrc = pdfjsWorker;

const form = document.querySelector('[data-translation-form]');

if (form) {
    const source = form.querySelector('[data-translation-source]');
    const result = form.querySelector('[data-translation-result]');
    const pinyinOutput = form.querySelector('[data-translation-pinyin-output]');
    const pinyinResult = form.querySelector('[data-translation-pinyin]');
    const sourceLanguage = form.querySelector('[data-translation-source-language]');
    const targetLanguage = form.querySelector('[data-translation-target-language]');
    const fileInput = form.querySelector('[data-translation-file]');
    const fileName = form.querySelector('[data-translation-file-name]');
    const status = form.querySelector('[data-translation-status]');
    const byteCount = form.querySelector('[data-translation-byte-count]');
    const historyList = document.querySelector('[data-translation-history-list]');
    const emptyHistory = document.querySelector('[data-translation-history-empty]');
    const csrfToken = form.querySelector('input[name="_token"]')?.value;
    const encoder = new TextEncoder();
    const maxFileSize = 5 * 1024 * 1024;
    const maxTextBytes = 5000;
    let selectedFileName = '';
    let translateTimer;
    let activeTranslation;

    const updateByteCount = () => {
        const bytes = encoder.encode(source.value).byteLength;
        byteCount.textContent = `${bytes.toLocaleString('vi')} / ${maxTextBytes.toLocaleString('vi')} byte`;
        byteCount.classList.toggle('text-rose-600', bytes > maxTextBytes);
    };

    const keepLanguagesDifferent = (changedSelect, otherSelect) => {
        if (changedSelect.value === otherSelect.value) {
            otherSelect.value = changedSelect.value === 'vi' ? 'zh-CN' : 'vi';
        }
    };

    const clearTranslation = () => {
        result.textContent = result.dataset.placeholder;
        result.classList.remove('is-chinese');
        pinyinResult.textContent = '';
        pinyinOutput.hidden = true;
    };

    const translate = async () => {
        const text = source.value.trim();
        if (!text || encoder.encode(text).byteLength > maxTextBytes || !csrfToken) return;

        const controller = new AbortController();
        activeTranslation = controller;
        clearTranslation();
        status.textContent = 'Đang dịch nội dung...';

        try {
            const response = await fetch(form.dataset.translateUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    text,
                    source: sourceLanguage.value,
                    target: targetLanguage.value,
                    file_name: selectedFileName,
                }),
                signal: controller.signal,
            });
            const payload = await response.json();
            if (!response.ok) {
                throw new Error(payload.message || 'Không thể dịch nội dung. Vui lòng thử lại.');
            }

            result.textContent = payload.translation;
            result.classList.toggle('is-chinese', targetLanguage.value === 'zh-CN');
            pinyinResult.textContent = payload.pinyin || '';
            pinyinOutput.hidden = !payload.pinyin;
            status.textContent = 'Đã dịch và lưu vào lịch sử tài khoản.';
            if (payload.history && historyList) {
                historyList.prepend(createHistoryItem(payload.history));
                if (emptyHistory) emptyHistory.classList.add('hidden');
            }
        } catch (error) {
            if (error.name === 'AbortError') return;
            status.textContent = error.message || 'Không thể dịch nội dung. Vui lòng thử lại.';
        } finally {
            if (activeTranslation === controller) activeTranslation = null;
        }
    };

    const scheduleTranslation = () => {
        window.clearTimeout(translateTimer);
        activeTranslation?.abort();
        activeTranslation = null;
        updateByteCount();

        const text = source.value.trim();
        const textBytes = encoder.encode(text).byteLength;
        clearTranslation();

        if (!text) {
            status.textContent = 'Nhập nội dung để dịch tự động.';
            return;
        }
        if (textBytes > maxTextBytes) {
            status.textContent = 'Nội dung vượt quá 5.000 byte. Hãy chia nhỏ hoặc rút gọn trước khi dịch.';
            return;
        }
        if (!csrfToken) {
            status.textContent = 'Không tìm thấy mã bảo vệ biểu mẫu. Hãy tải lại trang rồi thử lại.';
            return;
        }

        status.textContent = 'Đang chờ bạn nhập xong...';
        translateTimer = window.setTimeout(translate, 900);
    };

    const readPdf = async (file) => {
        const pdf = await pdfjsLib.getDocument({ data: await file.arrayBuffer() }).promise;

        try {
            if (pdf.numPages > 8) {
                throw new Error('PDF chỉ hỗ trợ tối đa 8 trang mỗi lần. Hãy tách tài liệu rồi thử lại.');
            }

            const pages = [];
            for (let pageNumber = 1; pageNumber <= pdf.numPages; pageNumber++) {
                status.textContent = `Đang đọc trang ${pageNumber}/${pdf.numPages}...`;
                const page = await pdf.getPage(pageNumber);
                const content = await page.getTextContent();
                pages.push(content.items.map((item) => ('str' in item ? item.str : '')).join(' '));
            }

            const text = pages.join('\n').trim();
            if (!text) {
                throw new Error('PDF không có lớp văn bản để trích xuất. Với PDF scan, hãy tải từng trang lên dưới dạng ảnh.');
            }

            return text;
        } finally {
            await pdf.destroy();
        }
    };

    const readDocx = async (file) => {
        const mammothModule = await import('mammoth');
        const mammoth = mammothModule.default || mammothModule;
        const extracted = await mammoth.extractRawText({ arrayBuffer: await file.arrayBuffer() });
        return extracted.value.trim();
    };

    const readImage = async (file) => {
        const { createWorker } = await import('tesseract.js');
        const worker = await createWorker('chi_sim+vie', 1, {
            workerPath: tesseractWorker,
            logger: (progress) => {
                if (progress.status === 'recognizing text') {
                    status.textContent = `Đang nhận diện chữ trong ảnh: ${Math.round((progress.progress || 0) * 100)}%`;
                } else if (progress.status) {
                    status.textContent = `Đang chuẩn bị nhận diện: ${progress.status}...`;
                }
            },
        });

        try {
            const { data } = await worker.recognize(file);
            return data.text.trim();
        } finally {
            await worker.terminate();
        }
    };

    const extractText = async (file) => {
        const extension = file.name.split('.').pop()?.toLowerCase();
        if (['png', 'jpg', 'jpeg', 'webp'].includes(extension)) return readImage(file);
        if (extension === 'pdf') return readPdf(file);
        if (extension === 'docx') return readDocx(file);
        if (extension === 'txt') return file.text();

        throw new Error('Định dạng chưa được hỗ trợ. Hãy chọn PNG, JPG, WEBP, PDF, DOCX hoặc TXT.');
    };

    const addText = (parent, tag, text, className = '') => {
        const element = document.createElement(tag);
        element.className = className;
        element.textContent = text;
        parent.append(element);
        return element;
    };

    const createHistoryItem = (item) => {
        const article = document.createElement('article');
        article.className = 'card p-5';
        article.dataset.historyItem = String(item.id);

        const heading = document.createElement('div');
        heading.className = 'flex flex-wrap items-start justify-between gap-3';
        const details = document.createElement('div');
        const sourceName = item.source === 'zh-CN' ? 'Tiếng Trung' : 'Tiếng Việt';
        const targetName = item.target === 'zh-CN' ? 'Tiếng Trung' : 'Tiếng Việt';
        addText(details, 'p', `${sourceName} → ${targetName}`, 'font-semibold');
        addText(
            details,
            'p',
            [item.created_at, item.file_name].filter(Boolean).join(' · '),
            'mt-1 text-xs text-muted',
        );
        heading.append(details);

        const deleteForm = document.createElement('form');
        deleteForm.method = 'POST';
        deleteForm.action = form.dataset.deleteUrlTemplate.replace('__ID__', encodeURIComponent(item.id));
        const token = document.createElement('input');
        token.type = 'hidden';
        token.name = '_token';
        token.value = csrfToken;
        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';
        const deleteButton = document.createElement('button');
        deleteButton.type = 'submit';
        deleteButton.className = 'rounded-lg px-3 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50';
        deleteButton.textContent = 'Xóa';
        deleteForm.append(token, method, deleteButton);
        heading.append(deleteForm);

        const columns = document.createElement('div');
        columns.className = 'mt-4 grid gap-3 md:grid-cols-2';
        const sourceBox = document.createElement('div');
        sourceBox.className = 'rounded-xl bg-slate-50 p-4';
        addText(sourceBox, 'p', 'Nội dung gốc', 'mb-2 text-xs font-bold uppercase tracking-wide text-muted');
        addText(sourceBox, 'p', item.text, 'whitespace-pre-wrap break-words text-sm leading-6');
        const resultBox = document.createElement('div');
        resultBox.className = 'rounded-xl bg-blue-50 p-4';
        addText(resultBox, 'p', 'Bản dịch', 'mb-2 text-xs font-bold uppercase tracking-wide text-primary');
        addText(resultBox, 'p', item.translation, 'whitespace-pre-wrap break-words text-sm leading-6');
        if (item.pinyin) {
            addText(resultBox, 'p', `Phiên âm pinyin: ${item.pinyin}`, 'mt-2 border-t border-blue-100 pt-2 text-sm font-medium text-primary');
        }
        columns.append(sourceBox, resultBox);
        article.append(heading, columns);

        return article;
    };

    source.addEventListener('input', (event) => {
        if (event.isTrusted) selectedFileName = '';
        scheduleTranslation();
    });
    sourceLanguage.addEventListener('change', () => {
        keepLanguagesDifferent(sourceLanguage, targetLanguage);
        scheduleTranslation();
    });
    targetLanguage.addEventListener('change', () => {
        keepLanguagesDifferent(targetLanguage, sourceLanguage);
        scheduleTranslation();
    });

    form.querySelector('[data-translation-swap]')?.addEventListener('click', () => {
        const previousSource = sourceLanguage.value;
        sourceLanguage.value = targetLanguage.value;
        targetLanguage.value = previousSource;
        scheduleTranslation();
    });

    fileInput.addEventListener('change', async () => {
        const file = fileInput.files?.[0];
        if (!file) return;

        window.clearTimeout(translateTimer);
        activeTranslation?.abort();
        activeTranslation = null;
        selectedFileName = '';
        fileName.textContent = file.name;
        if (file.size > maxFileSize) {
            status.textContent = 'Tệp vượt quá giới hạn 5 MB.';
            fileInput.value = '';
            fileName.textContent = 'Chưa chọn tệp';
            return;
        }

        try {
            status.textContent = 'Đang đọc tệp...';
            const extractedText = await extractText(file);
            if (!extractedText.trim()) {
                throw new Error('Không trích xuất được văn bản từ tệp này.');
            }

            source.value = extractedText;
            source.dispatchEvent(new Event('input', { bubbles: true }));
            selectedFileName = file.name;
            status.textContent = encoder.encode(extractedText).byteLength > maxTextBytes
                ? 'Đã trích xuất văn bản. Nội dung vượt 5.000 byte; hãy rút gọn trước khi dịch.'
                : 'Đã trích xuất văn bản. Đang dịch tự động...';
        } catch (error) {
            status.textContent = error.message || 'Không thể đọc tệp này.';
            selectedFileName = '';
        }
    });

    updateByteCount();
}
