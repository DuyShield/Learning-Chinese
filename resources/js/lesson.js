document.querySelectorAll('[data-learning-tabs]').forEach((tabList) => {
    const buttons = Array.from(tabList.querySelectorAll('[data-learning-tab]'));

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            buttons.forEach((tab) => {
                const selected = tab === button;
                tab.setAttribute('aria-selected', String(selected));
                tab.classList.toggle('bg-white', selected);
                tab.classList.toggle('text-blue-700', selected);
                tab.classList.toggle('shadow-sm', selected);
                tab.classList.toggle('text-slate-600', !selected);

                const panel = document.getElementById(tab.getAttribute('aria-controls'));
                if (panel) panel.hidden = !selected;
            });
        });
    });
});

document.querySelectorAll('[data-lesson-tabs]').forEach((tabs) => {
    const buttons = Array.from(tabs.querySelectorAll('[data-skill-tab]'));
    const panels = Array.from(tabs.querySelectorAll('[data-skill-panel]'));

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const skill = button.dataset.skillTab;
            buttons.forEach((tab) => {
                const selected = tab === button;
                tab.setAttribute('aria-selected', String(selected));
                tab.classList.toggle('bg-white', selected);
                tab.classList.toggle('text-blue-700', selected);
                tab.classList.toggle('shadow-sm', selected);
                tab.classList.toggle('text-slate-600', !selected);
            });
            panels.forEach((panel) => {
                panel.hidden = panel.dataset.skillPanel !== skill;
            });
        });
    });
});

document.querySelectorAll('[data-listening-player]').forEach((player) => {
    const button = player.querySelector('[data-listen-play]');
    const status = player.querySelector('[data-listen-status]');

    button.addEventListener('click', () => {
        if (!('speechSynthesis' in window) || typeof SpeechSynthesisUtterance === 'undefined') {
            status.textContent = 'Trình duyệt này không hỗ trợ phát giọng đọc tiếng Trung.';
            return;
        }

        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(button.dataset.listenText);
        utterance.lang = 'zh-CN';
        utterance.rate = 0.85;
        utterance.onend = () => {
            status.textContent = 'Đã phát xong. Hãy chọn đáp án bạn nghe được.';
        };
        utterance.onerror = () => {
            status.textContent = 'Không thể phát câu nghe trên trình duyệt này.';
        };
        status.textContent = 'Đang phát câu tiếng Trung...';
        window.speechSynthesis.speak(utterance);
    });
});

document.querySelectorAll('[data-speaking-recorder]').forEach((recorder) => {
    const startButton = recorder.querySelector('[data-record-start]');
    const stopButton = recorder.querySelector('[data-record-stop]');
    const status = recorder.querySelector('[data-record-status]');
    const playback = recorder.querySelector('[data-record-playback]');
    let stream = null;
    let mediaRecorder = null;
    let chunks = [];
    let recordingUrl = null;

    const releaseStream = () => {
        stream?.getTracks().forEach((track) => track.stop());
        stream = null;
    };

    startButton.addEventListener('click', async () => {
        if (!navigator.mediaDevices?.getUserMedia || typeof MediaRecorder === 'undefined') {
            status.textContent = 'Trình duyệt này không hỗ trợ ghi âm. Bạn vẫn có thể nghe mẫu và tự luyện nói.';
            return;
        }

        try {
            stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            chunks = [];
            mediaRecorder = new MediaRecorder(stream);
            mediaRecorder.addEventListener('dataavailable', (event) => {
                if (event.data.size > 0) chunks.push(event.data);
            });
            mediaRecorder.addEventListener('stop', () => {
                const recording = new Blob(chunks, { type: mediaRecorder.mimeType || 'audio/webm' });
                if (recordingUrl) URL.revokeObjectURL(recordingUrl);
                recordingUrl = URL.createObjectURL(recording);
                playback.src = recordingUrl;
                playback.classList.remove('hidden');
                status.textContent = 'Đã ghi âm trên thiết bị. Nhấn phát để nghe lại; tệp không được tải lên.';
                releaseStream();
            }, { once: true });
            mediaRecorder.start();
            startButton.disabled = true;
            stopButton.disabled = false;
            status.textContent = 'Đang ghi âm. Hãy nói câu trả lời rồi nhấn Dừng.';
        } catch (error) {
            releaseStream();
            status.textContent = error.name === 'NotAllowedError'
                ? 'Bạn chưa cấp quyền dùng micro. Hãy cho phép truy cập micro để ghi âm.'
                : 'Không thể bắt đầu ghi âm. Hãy kiểm tra micro và thử lại.';
        }
    });

    stopButton.addEventListener('click', () => {
        if (mediaRecorder?.state === 'recording') mediaRecorder.stop();
        startButton.disabled = false;
        stopButton.disabled = true;
    });
});
