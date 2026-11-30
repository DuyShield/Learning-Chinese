const questionChoiceTypes = new Set(['MULTIPLE_CHOICE', 'MULTI_SELECT', 'TRUE_FALSE']);

document.querySelectorAll('[data-exam-question-form]').forEach((form) => {
    const typeSelect = form.querySelector('[data-question-type]');
    const sectionSelect = form.querySelector('[data-question-section]');
    const choicePanel = form.querySelector('[data-question-choices]');
    const textAnswer = form.querySelector('[data-text-answer]');
    const optionList = form.querySelector('[data-option-list]');

    const syncIndexes = () => {
        optionList.querySelectorAll('[data-option-row]').forEach((row, index) => {
            const correct = row.querySelector('[data-option-correct]');
            correct.value = String(index);
        });
    };

    const addOption = () => {
        const row = document.createElement('div');
        row.className = 'flex items-center gap-2';
        row.dataset.optionRow = '';

        const text = document.createElement('input');
        text.type = 'text';
        text.name = 'question[options][]';
        text.maxLength = 255;
        text.required = true;
        text.className = 'min-w-0 flex-1 rounded-xl border border-line bg-white px-3 py-2.5 font-normal';
        text.placeholder = 'Nội dung lựa chọn';

        const correctLabel = document.createElement('label');
        correctLabel.dataset.correctControl = '';
        correctLabel.className = 'flex shrink-0 items-center gap-1 text-xs font-medium text-muted';
        const correct = document.createElement('input');
        correct.dataset.optionCorrect = '';
        correct.name = 'question[correct_options][]';
        correct.value = String(optionList.querySelectorAll('[data-option-row]').length);
        correctLabel.append(correct, document.createTextNode('Đúng'));

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.dataset.removeOption = '';
        remove.className = 'grid size-9 shrink-0 place-items-center rounded-lg text-red-600 hover:bg-red-50';
        remove.setAttribute('aria-label', 'Xóa lựa chọn');
        remove.textContent = '×';
        row.append(text, correctLabel, remove);
        optionList.append(row);
        syncForm();
    };

    const syncForm = () => {
        const type = typeSelect.value;
        const section = sectionSelect.value;
        const usesChoiceList = questionChoiceTypes.has(type) || type === 'REORDER';
        const usesCorrectChoices = questionChoiceTypes.has(type);
        choicePanel.hidden = !usesChoiceList;
        textAnswer.hidden = usesCorrectChoices;

        optionList.querySelectorAll('[data-option-row]').forEach((row) => {
            const text = row.querySelector('input[type="text"]');
            const correctLabel = row.querySelector('[data-correct-control]');
            const correct = row.querySelector('[data-option-correct]');
            text.disabled = !usesChoiceList;
            text.required = usesChoiceList;
            correctLabel.hidden = !usesCorrectChoices;
            correct.type = type === 'MULTI_SELECT' ? 'checkbox' : 'radio';
            correct.disabled = !usesCorrectChoices;
        });

        const answer = textAnswer.querySelector('textarea');
        answer.disabled = usesCorrectChoices;
        answer.required = !usesCorrectChoices;

        form.querySelectorAll('[data-section-fields]').forEach((wrapper) => {
            const visible = wrapper.dataset.sectionFields === section;
            wrapper.hidden = !visible;
            wrapper.querySelectorAll('input, textarea').forEach((input) => {
                input.disabled = !visible;
                input.required = visible;
            });
        });

        const reorderHint = form.querySelector('[data-reorder-hint]');
        if (reorderHint) reorderHint.hidden = type !== 'REORDER';
        const speakingHint = form.querySelector('[data-speaking-hint]');
        if (speakingHint) speakingHint.hidden = type !== 'SPEAKING';
        const correctHint = form.querySelector('[data-correct-hint]');
        if (correctHint) {
            correctHint.textContent = type === 'MULTI_SELECT'
                ? 'Đánh dấu tất cả đáp án đúng.'
                : 'Đánh dấu một đáp án đúng.';
        }
    };

    form.addEventListener('change', (event) => {
        if (event.target === typeSelect || event.target === sectionSelect) syncForm();
    });
    form.addEventListener('click', (event) => {
        if (event.target.closest('[data-add-option]')) {
            addOption();
            return;
        }
        if (event.target.closest('[data-remove-option]')) {
            const row = event.target.closest('[data-option-row]');
            if (optionList.querySelectorAll('[data-option-row]').length > 2) {
                row.remove();
                syncIndexes();
            }
        }
    });
    syncIndexes();
    syncForm();
});

document.querySelectorAll('[data-exam-timer]').forEach((timer) => {
    const deadline = new Date(timer.dataset.deadline).getTime();
    const form = document.querySelector('[data-exam-submit-form]');
    let submitted = false;
    const renderTime = () => {
        const remaining = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
        const minutes = Math.floor(remaining / 60).toString().padStart(2, '0');
        const seconds = (remaining % 60).toString().padStart(2, '0');
        timer.textContent = `${minutes}:${seconds}`;
        if (remaining === 0 && form && !submitted) {
            submitted = true;
            form.requestSubmit();
        }
    };
    renderTime();
    if (Date.now() < deadline) window.setInterval(renderTime, 1000);
});

document.querySelectorAll('[data-speaking-transcriber]').forEach((transcriber) => {
    const startButton = transcriber.querySelector('[data-speech-start]');
    const answer = transcriber.querySelector('[data-speech-answer]');
    const status = transcriber.querySelector('[data-speech-status]');
    const Recognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    if (!Recognition) {
        status.textContent = 'Trình duyệt không hỗ trợ nhận dạng giọng nói. Hãy nhập câu trả lời bằng chữ.';
        startButton.disabled = true;
        return;
    }

    const recognition = new Recognition();
    recognition.lang = 'zh-CN';
    recognition.interimResults = false;
    recognition.continuous = false;

    recognition.addEventListener('start', () => {
        startButton.disabled = true;
        status.textContent = 'Đang nhận dạng. Hãy đọc câu trả lời tiếng Trung.';
    });
    recognition.addEventListener('result', (event) => {
        answer.value = Array.from(event.results)
            .map((result) => result[0].transcript)
            .join('');
        status.textContent = 'Đã nhận dạng câu trả lời. Kiểm tra văn bản rồi nộp bài; bài thi chỉ lưu nội dung chữ, không lưu tệp ghi âm.';
    });
    recognition.addEventListener('error', (event) => {
        status.textContent = event.error === 'not-allowed'
            ? 'Bạn chưa cấp quyền dùng micro. Hãy nhập câu trả lời bằng chữ hoặc cho phép dùng micro.'
            : 'Không nhận dạng được giọng nói. Hãy thử lại hoặc nhập câu trả lời bằng chữ.';
    });
    recognition.addEventListener('end', () => {
        startButton.disabled = false;
    });
    startButton.addEventListener('click', () => {
        try {
            recognition.start();
        } catch {
            status.textContent = 'Không thể bắt đầu nhận dạng. Hãy thử lại hoặc nhập câu trả lời bằng chữ.';
        }
    });
});
