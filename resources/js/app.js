console.log('Laravel + Vite hoạt động!');

const dailyHanzi = document.getElementById('daily-hanzi');
// ===== Hiển thị từ vựng hàng ngày =====
if (dailyHanzi) {
    const words = JSON.parse(dailyHanzi.dataset.dailyWords);
    if (words.length === 0) {
        dailyHanzi.querySelectorAll('button').forEach((button) => {
            button.disabled = true;
        });
    } else {
        // Các phần tử hiển thị từ vựng
        const character = document.getElementById('daily-hanzi-character');
        const pinyin = document.getElementById('daily-hanzi-pinyin');
        const meaning = document.getElementById('daily-hanzi-meaning');
        const hsk = document.getElementById('daily-hanzi-hsk');
        const status = document.getElementById('daily-hanzi-status');
        const randomButton = document.getElementById('daily-hanzi-random');
        const speakButton = document.getElementById('daily-hanzi-speak');
        let activeWordIndex = -1;
        // Hàm hiển thị từ vựng ngẫu nhiên
        const showRandomWord = () => {
            let nextIndex = Math.floor(Math.random() * words.length);
            if (words.length > 1 && nextIndex === activeWordIndex) {
                nextIndex = (nextIndex + 1) % words.length;
            }
            // Cập nhật từ vựng hiển thị
            activeWordIndex = nextIndex;
            const word = words[activeWordIndex];
            character.textContent = word.hanzi;
            pinyin.textContent = word.pinyin;
            meaning.textContent = word.meaning;
            hsk.textContent = word.hsk_level || 'Từ vựng';
            status.textContent = '';
        };
        // Sự kiện khi nhấn nút "Ngẫu nhiên"
        randomButton.addEventListener('click', showRandomWord);
        // Sự kiện khi nhấn nút "Phát âm" sử dụng Web Speech API của trình duyệt
        speakButton.addEventListener('click', () => {
            if (!('speechSynthesis' in window)) {
                status.textContent = 'Trình duyệt không hỗ trợ phát âm.';
                return;
            }

            window.speechSynthesis.cancel();
            const utterance = new SpeechSynthesisUtterance(character.textContent);
            utterance.lang = 'zh-CN';
            utterance.rate = 0.85;
            window.speechSynthesis.speak(utterance);
            status.textContent = 'Đang phát âm tiếng Trung.';
        });

        showRandomWord();
    }
}

// Bật tắt hiển thị mật khẩu
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        if (!input) return;

        input.type = input.type === 'password' ? 'text' : 'password';
    });
});

document.querySelectorAll('form[data-auto-filter]').forEach((form) => {
    let searchTimer;
    form.addEventListener('change', (event) => {
        if (!(event.target instanceof HTMLSelectElement || event.target instanceof HTMLInputElement && ['checkbox', 'radio'].includes(event.target.type))) return;
        clearTimeout(searchTimer);
        form.requestSubmit();
    });
    form.addEventListener('input', (event) => {
        if (!(event.target instanceof HTMLInputElement) || event.target.type !== 'search') return;
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => form.requestSubmit(), 300);
    });
    form.addEventListener('submit', () => clearTimeout(searchTimer));
});

const adminPanel = document.querySelector('[data-admin-panel]');
if (adminPanel) {
    let activeModal = null;
    let lastModalTrigger = null;
    const showModal = (modal) => {
        lastModalTrigger = document.activeElement;
        activeModal = modal;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('admin-modal-open');
        const focusTarget = modal.querySelector('[autofocus], input:not([type="hidden"]):not(:disabled), select:not(:disabled), textarea:not(:disabled), button:not(:disabled)');
        (focusTarget || modal.querySelector('.admin-modal'))?.focus();
    };
    const hideModal = (modal) => {
        if (!modal || modal.classList.contains('hidden')) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');
        if (activeModal === modal) activeModal = null;
        if (!document.querySelector('[data-admin-modal]:not(.hidden)')) {
            document.body.classList.remove('admin-modal-open');
        }
        if (lastModalTrigger instanceof HTMLElement && lastModalTrigger.isConnected) {
            lastModalTrigger.focus();
        }
    };

    document.querySelectorAll('[data-admin-modal]').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) hideModal(modal);
        });
    });

    document.querySelectorAll('[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });

    const contentModal = document.getElementById('adminContentModal');
    const contentForm = document.getElementById('adminContentForm');
    const contentFieldContainer = document.getElementById('adminContentFields');
    const fieldConfigElement = document.getElementById('adminFieldConfig');

    if (contentModal && contentForm && contentFieldContainer && fieldConfigElement) {
        const contentConfig = JSON.parse(fieldConfigElement.textContent);
        contentConfig.resource = fieldConfigElement.dataset.resource;
        contentConfig.lessonId = fieldConfigElement.dataset.lessonId || '';
        const createField = (name, config, values, value) => {
            const wrapper = document.createElement('label');
            wrapper.className = 'admin-modal-field';
            wrapper.dataset.field = name;
            wrapper.dataset.fullWidth = config.wide === true || config.type === 'textarea' ? 'true' : 'false';
            const label = document.createElement('span');
            label.className = 'admin-modal-field-label';
            label.textContent = config.label;
            wrapper.append(label);
            if (config.nullable !== true) {
                const requiredMark = document.createElement('span');
                requiredMark.className = 'admin-modal-required';
                requiredMark.setAttribute('aria-hidden', 'true');
                requiredMark.textContent = ' *';
                label.append(requiredMark);
            } else {
                const optionalMark = document.createElement('span');
                optionalMark.className = 'admin-modal-help';
                optionalMark.textContent = 'Không bắt buộc';
                wrapper.append(optionalMark);
            }
            const input = config.type === 'textarea'
                ? document.createElement('textarea')
                : document.createElement(config.type === 'select' ? 'select' : 'input');
            input.id = `admin-content-${name.replace(/[^a-zA-Z0-9_-]/g, '-')}`;
            wrapper.htmlFor = input.id;
            input.name = name;
            input.className = 'admin-modal-field-control';
            if (config.type === 'textarea') input.rows = config.rows || 4;
            if (config.type !== 'textarea' && config.type !== 'select') input.type = config.type;
            if (config.type === 'number') input.step = ['points', 'pass_score'].includes(name) ? '0.01' : '1';
            if (config.nullable !== true) input.required = true;
            if (config.min !== undefined) input.min = String(config.min);
            if (config.max !== undefined) input.max = String(config.max);
            if (config.maxlength !== undefined) input.maxLength = config.maxlength;
            if (config.placeholder) input.placeholder = config.placeholder;
            else if (name.endsWith('audio_url')) input.placeholder = 'Ví dụ: https://...';

            if (config.type === 'select') {
                const empty = document.createElement('option');
                empty.value = '';
                empty.textContent = config.nullable ? 'Không chọn' : 'Chọn...';
                input.append(empty);
                let choices = [];
                if (config.options) {
                    choices = Array.isArray(config.options)
                        ? config.options.map((option) => typeof option === 'object'
                            ? option
                            : ({ value: option, label: option }))
                        : Object.entries(config.options).map(([optionValue, label]) => ({ value: optionValue, label }));
                } else if (config.source) {
                    choices = values[config.source].map((option) => ({ value: option.id, label: option.title }));
                }
                choices.forEach((option) => {
                    const element = document.createElement('option');
                    element.value = String(option.value);
                    element.textContent = option.label;
                    input.append(element);
                });
            }
            wrapper.append(input);
            if (config.help) {
                const hint = document.createElement('span');
                hint.className = 'admin-modal-help';
                hint.textContent = config.help;
                wrapper.append(hint);
            }
            if (value !== undefined && value !== null) {
                if (config.format === 'lines' && typeof value === 'string') {
                    try {
                        const parsed = JSON.parse(value);
                        value = Array.isArray(parsed) ? parsed.join('\n') : value;
                    } catch (error) {
                        if (!(error instanceof SyntaxError)) throw error;
                    }
                }
                input.value = config.format === 'lines' && Array.isArray(value)
                    ? value.join('\n')
                    : String(value);
            }
            return wrapper;
        };
        const openContentForm = (item = null) => {
            contentForm.querySelector('input[name="_method"]')?.remove();
            contentForm.querySelector('[name="_admin_item_id"]').value = item?.id ?? '';
            contentForm.action = item
                ? contentForm.dataset.updateUrl.replace('__ID__', encodeURIComponent(item.id))
                : contentForm.dataset.storeUrl;
            if (item) {
                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'PATCH';
                contentForm.append(method);
            }
            document.getElementById('adminContentTitle').textContent = item ? `Chỉnh sửa ${contentForm.dataset.resourceLabel.toLowerCase()}` : `Thêm ${contentForm.dataset.resourceLabel.toLowerCase()}`;
            document.getElementById('adminContentDescription').textContent = item
                ? 'Cập nhật các trường bên dưới rồi chọn Lưu thông tin để hoàn tất.'
                : 'Điền thông tin bên dưới. Trường có dấu * là bắt buộc.';
            contentFieldContainer.replaceChildren();
            Object.entries(contentConfig.fields).forEach(([name, config]) => {
                let value = item ? item[name] : undefined;
                if (contentConfig.reopen && Object.prototype.hasOwnProperty.call(contentConfig.oldValues, name)) {
                    value = contentConfig.oldValues[name];
                }
                if (!item && !contentConfig.reopen && name === 'order_index') value = 0;
                if (!item && !contentConfig.reopen && name === 'lesson_id' && contentConfig.lessonId) value = contentConfig.lessonId;
                if (!item && !contentConfig.reopen && name === 'points') value = 1;
                if (!item && !contentConfig.reopen && name === 'is_published') value = 0;
                if (!item && !contentConfig.reopen && name === 'options_json') value = '';
                contentFieldContainer.append(createField(name, config, contentConfig, value));
            });
            if (contentConfig.resource === 'exercises') {
                const typeSelect = contentFieldContainer.querySelector('[name="exercise_type"]');
                const optionsField = contentFieldContainer.querySelector('[name="options_json"]');
                const syncOptionsRequirement = () => {
                    optionsField.required = ['MULTIPLE_CHOICE', 'TRUE_FALSE'].includes(typeSelect.value);
                };
                typeSelect.addEventListener('change', syncOptionsRequirement);
                syncOptionsRequirement();
            }
            showModal(contentModal);
        };
        contentForm.addEventListener('submit', () => {
            if (contentConfig.resource !== 'exercises') return;
            const optionsField = contentFieldContainer.querySelector('[name="options_json"]');
            const options = optionsField.value.split(/\r?\n/).map((option) => option.trim()).filter(Boolean);
            optionsField.value = options.length ? JSON.stringify(options) : '';
        });
        document.querySelector('[data-admin-create]')?.addEventListener('click', () => openContentForm());
        document.querySelectorAll('[data-admin-edit]').forEach((button) => {
            button.addEventListener('click', () => openContentForm(JSON.parse(button.dataset.item)));
        });
        contentModal.querySelectorAll('[data-admin-close]').forEach((button) => {
            button.addEventListener('click', () => hideModal(contentModal));
        });
        if (fieldConfigElement.dataset.reopen === 'true') {
            const failedItemId = fieldConfigElement.dataset.itemId;
            const editButton = [...document.querySelectorAll('[data-admin-edit]')].find((button) => {
                return String(JSON.parse(button.dataset.item).id) === failedItemId;
            });
            openContentForm(editButton ? JSON.parse(editButton.dataset.item) : null);
        }
    }

    const importModal = document.getElementById('adminImportModal');
    if (importModal) {
        document.querySelector('[data-admin-import-open]')?.addEventListener('click', () => showModal(importModal));
        importModal.querySelectorAll('[data-admin-import-close]').forEach((button) => {
            button.addEventListener('click', () => hideModal(importModal));
        });
        if (importModal.dataset.reopen === 'true') showModal(importModal);
    }

    const userModal = document.getElementById('adminUserModal');
    const userForm = document.getElementById('adminUserForm');
    const userFields = document.getElementById('adminUserFields');
    const userConfigElement = document.getElementById('adminUserFieldConfig');
    if (userModal && userForm && userFields && userConfigElement) {
        const userConfigData = JSON.parse(userConfigElement.textContent);
        const userConfig = userConfigData.fields;
        const openUserForm = (item = null) => {
            userForm.querySelector('input[name="_method"]')?.remove();
            userForm.querySelector('[name="_admin_item_id"]').value = item?.id ?? '';
            userForm.action = item
                ? userForm.dataset.updateUrl.replace('__ID__', encodeURIComponent(item.id))
                : userForm.dataset.storeUrl;
            if (item) {
                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'PUT';
                userForm.append(method);
            }
            document.getElementById('adminUserTitle').textContent = item ? 'Chỉnh sửa người dùng' : 'Thêm người dùng';
            document.getElementById('adminUserDescription').textContent = item
                ? 'Cập nhật thông tin tài khoản và quyền truy cập.'
                : 'Nhập thông tin tài khoản mới. Trường có dấu * là bắt buộc.';
            userFields.replaceChildren();
            Object.entries(userConfig).forEach(([name, config]) => {
                const wrapper = document.createElement('label');
                wrapper.className = 'admin-modal-field';
                wrapper.dataset.field = name;
                const label = document.createElement('span');
                label.className = 'admin-modal-field-label';
                label.textContent = config.label;
                wrapper.append(label);
                if (name !== 'password' || !item) {
                    const requiredMark = document.createElement('span');
                    requiredMark.className = 'admin-modal-required';
                    requiredMark.setAttribute('aria-hidden', 'true');
                    requiredMark.textContent = ' *';
                    label.append(requiredMark);
                }
                const input = document.createElement(config.type === 'select' ? 'select' : 'input');
                input.id = `admin-user-${name}`;
                wrapper.htmlFor = input.id;
                input.name = name;
                input.className = 'admin-modal-field-control';
                if (config.type !== 'select') input.type = config.type;
                input.required = name === 'password' ? !item : config.required;
                if (name === 'password' && item) input.autocomplete = 'new-password';
                if (name === 'password' && !item) input.autocomplete = 'new-password';
                if (config.type === 'select') {
                    const options = Array.isArray(config.options)
                        ? config.options.map((option) => typeof option === 'object'
                            ? [option.value, option.label]
                            : [option, option])
                        : Object.entries(config.options);
                    options.forEach(([value, label]) => {
                        const option = document.createElement('option');
                        option.value = value;
                        option.textContent = label;
                        input.append(option);
                    });
                }
                if (item && name !== 'password' && item[name] !== undefined) {
                    input.value = name === 'is_active' ? (item[name] ? '1' : '0') : String(item[name]);
                }
                if (userConfigElement.dataset.reopen === 'true'
                    && Object.prototype.hasOwnProperty.call(userConfigData.oldValues, name)) {
                    input.value = String(userConfigData.oldValues[name]);
                }
                wrapper.append(input);
                if (name === 'password' && item) {
                    const hint = document.createElement('span');
                    hint.className = 'admin-modal-help';
                    hint.textContent = 'Để trống nếu không muốn đổi mật khẩu.';
                    wrapper.append(hint);
                }
                userFields.append(wrapper);
            });
            showModal(userModal);
        };
        document.querySelector('[data-user-create]')?.addEventListener('click', () => openUserForm());
        document.querySelectorAll('[data-user-edit]').forEach((button) => {
            button.addEventListener('click', () => openUserForm(JSON.parse(button.dataset.item)));
        });
        userModal.querySelectorAll('[data-user-close]').forEach((button) => {
            button.addEventListener('click', () => hideModal(userModal));
        });
        if (userConfigElement.dataset.reopen === 'true') {
            const failedItemId = userConfigElement.dataset.itemId;
            const editButton = [...document.querySelectorAll('[data-user-edit]')].find((button) => {
                return String(JSON.parse(button.dataset.item).id) === failedItemId;
            });
            openUserForm(editButton ? JSON.parse(editButton.dataset.item) : null);
        }
    }

    document.addEventListener('keydown', (event) => {
        if (!activeModal) return;
        if (event.key === 'Escape') {
            hideModal(activeModal);
            return;
        }
        if (event.key === 'Tab') {
            const focusable = [...activeModal.querySelectorAll('a[href], button:not(:disabled), input:not([type="hidden"]):not(:disabled), select:not(:disabled), textarea:not(:disabled), [tabindex]:not([tabindex="-1"])')]
                .filter((element) => element.getClientRects().length > 0);
            if (focusable.length === 0) {
                event.preventDefault();
                activeModal.querySelector('.admin-modal')?.focus();
                return;
            }
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });
}

document.querySelectorAll('[data-lesson-image-input]').forEach((input) => {
    const preview = input.closest('form')?.querySelector('[data-lesson-image-preview]');
    const previewList = preview?.querySelector('[data-lesson-image-preview-list]');
    if (!preview || !previewList) return;

    const objectUrls = [];
    const clearObjectUrls = () => {
        objectUrls.forEach((url) => URL.revokeObjectURL(url));
        objectUrls.length = 0;
    };

    input.addEventListener('change', () => {
        clearObjectUrls();
        previewList.replaceChildren();
        const files = Array.from(input.files || []);
        preview.classList.toggle('hidden', files.length === 0);

        files.forEach((file) => {
            const card = document.createElement('div');
            card.className = 'overflow-hidden rounded-xl border border-line bg-white p-2';

            const image = document.createElement('img');
            const objectUrl = URL.createObjectURL(file);
            objectUrls.push(objectUrl);
            image.src = objectUrl;
            image.alt = file.name;
            image.className = 'aspect-video w-full rounded-lg object-cover';

            const details = document.createElement('p');
            details.className = 'mt-2 truncate text-xs text-muted';
            details.textContent = `${file.name} · ${(file.size / 1048576).toFixed(2)} MB`;

            card.append(image, details);
            previewList.append(card);
        });
    });

    window.addEventListener('pagehide', clearObjectUrls, { once: true });
});

// Chuyển ảnh sử dụng carousel slideshow trang login, register, reset-password
document.querySelectorAll('[data-auth-carousel]').forEach((carousel) => {
    const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
    const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));

    if (slides.length < 2) return;
    // Hiển thị slide đầu tiên
    let activeSlide = 0;
    const showSlide = (index) => {
        activeSlide = index;
        slides.forEach((slide, slideIndex) => {
            slide.hidden = slideIndex !== activeSlide;
        });
        dots.forEach((dot, dotIndex) => {
            const isActive = dotIndex === activeSlide;
            dot.setAttribute('aria-current', String(isActive));
            dot.classList.toggle('w-10', isActive);
            dot.classList.toggle('w-2', !isActive);
            dot.classList.toggle('bg-white', isActive);
            dot.classList.toggle('bg-white/35', !isActive);
        });
    };

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => showSlide(index));
    });

    window.setInterval(() => {
        showSlide((activeSlide + 1) % slides.length);
    }, 10000);
});

const userSidebar = document.getElementById('sidebar');
const userSidebarOverlay = document.getElementById('overlay');
const userSidebarToggle = document.getElementById('btnMenu');

if (userSidebar && userSidebarOverlay && userSidebarToggle) {
    userSidebarToggle.addEventListener('click', () => {
        userSidebar.classList.add('open');
        userSidebarOverlay.classList.add('show');
    });

    userSidebarOverlay.addEventListener('click', () => {
        userSidebar.classList.remove('open');
        userSidebarOverlay.classList.remove('show');
    });
}

// ===== Gợi ý tìm kiếm từ vựng trong navbar =====
document.querySelectorAll('[data-vocabulary-autocomplete]').forEach((wrapper) => {
    const input = wrapper.querySelector('[data-vocabulary-input]');
    const list = wrapper.querySelector('[data-vocabulary-suggestions]');
    if (!input || !list) return;

    let searchTimer;
    let activeSearch;
    let latestSearchId = 0;

    const setExpanded = (expanded) => {
        list.hidden = !expanded;
        input.setAttribute('aria-expanded', String(expanded));
    };

    const showMessage = (message) => {
        const item = document.createElement('li');
        item.className = 'px-3 py-2 text-sm text-slate-500';
        item.textContent = message;
        list.replaceChildren(item);
        setExpanded(true);
    };

    const renderSuggestions = (words) => {
        list.replaceChildren();
        if (!words.length) {
            showMessage('Chưa có gợi ý phù hợp.');
            return;
        }

        words.forEach((word) => {
            const item = document.createElement('li');
            item.setAttribute('role', 'option');
            const link = document.createElement('a');
            link.className = 'block rounded-lg px-3 py-1.5 hover:bg-blue-50 focus:bg-blue-50 focus:outline-none';
            const url = new URL(input.dataset.vocabularyUrl, window.location.origin);
            if (input.dataset.authenticated === 'true') {
                url.searchParams.set('word_id', String(word.id));
            } else {
                url.searchParams.set('q', word.hanzi);
            }
            link.href = url.toString();

            const heading = document.createElement('span');
            heading.className = 'font-semibold text-slate-900';
            heading.textContent = `${word.hanzi} · ${word.pinyin || ''}`;
            const meaning = document.createElement('span');
            meaning.className = 'ml-2 text-sm text-slate-600';
            meaning.textContent = word.meaning || '';
            link.append(heading, meaning);
            item.append(link);
            list.append(item);
        });
        setExpanded(true);
    };

    const loadSuggestions = async () => {
        const searchId = ++latestSearchId;
        activeSearch?.abort();
        activeSearch = new AbortController();
        const controller = activeSearch;
        const url = new URL(input.dataset.suggestionsUrl, window.location.origin);
        url.searchParams.set('q', input.value.trim());
        showMessage('Đang tải gợi ý...');

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });
            if (!response.ok) throw new Error(`Suggestion request failed (${response.status}).`);
            const words = await response.json();
            if (searchId === latestSearchId) renderSuggestions(words);
        } catch (error) {
            if (error.name === 'AbortError') return;
            if (searchId !== latestSearchId) return;
            console.error(error);
            showMessage('Không thể tải gợi ý. Vui lòng thử lại.');
        } finally {
            if (activeSearch === controller) activeSearch = null;
        }
    };

    input.addEventListener('focus', loadSuggestions);
    input.addEventListener('input', () => {
        window.clearTimeout(searchTimer);
        activeSearch?.abort();
        searchTimer = window.setTimeout(loadSuggestions, 160);
    });
    input.addEventListener('click', () => {
        if (list.hidden && !activeSearch) loadSuggestions();
    });
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            activeSearch?.abort();
            activeSearch = null;
            latestSearchId++;
            setExpanded(false);
        }
    });
    document.addEventListener('click', (event) => {
        if (!wrapper.contains(event.target)) {
            window.clearTimeout(searchTimer);
            activeSearch?.abort();
            activeSearch = null;
            latestSearchId++;
            setExpanded(false);
        }
    });
});

// ===== Dịch câu Trung - Việt cho trang từ vựng và biểu mẫu từ =====
document.querySelectorAll('[data-sentence-translator]').forEach((translator) => {
    const form = translator.closest('form');
    const controlRoot = form || translator;
    const source = translator.querySelector('[data-translate-source]')
        || controlRoot.querySelector(`[name="${translator.dataset.translateSourceName}"]`);
    const target = translator.querySelector('[data-translate-target]')
        || controlRoot.querySelector(`[name="${translator.dataset.translateTargetName}"]`);
    const button = translator.querySelector('[data-translate-button]');
    const copyButton = translator.querySelector('[data-translate-copy]');
    const status = translator.querySelector('[data-translate-status]');
    const swapButton = translator.querySelector('[data-translate-swap]');
    const sourceLabel = translator.querySelector('[data-translate-source-label]');
    const targetLabel = translator.querySelector('[data-translate-target-label]');
    const pinyinOutput = translator.querySelector('[data-translate-pinyin-output]');
    const pinyinText = translator.querySelector('[data-translate-pinyin]');
    const token = controlRoot.querySelector('input[name="_token"]')?.value;
    let sourceLanguage = translator.dataset.sourceLanguage || 'zh-CN';
    let targetLanguage = translator.dataset.targetLanguage || 'vi';
    const languageLabels = { 'zh-CN': 'Tiếng Trung', vi: 'Tiếng Việt' };
    const languagePlaceholders = {
        'zh-CN': 'Nhập câu tiếng Trung cần dịch...',
        vi: 'Nhập câu tiếng Việt cần dịch...',
    };
    const languageCodes = { 'zh-CN': 'zh-CN', vi: 'vi' };
    let translateTimer;
    let activeTranslation;

    if (!source || !target || !status) return;

    const updateDirectionLabels = () => {
        if (sourceLabel) sourceLabel.textContent = languageLabels[sourceLanguage];
        if (targetLabel) targetLabel.textContent = languageLabels[targetLanguage];
        source.placeholder = languagePlaceholders[sourceLanguage];
        target.placeholder = `Bản dịch tiếng ${targetLanguage === 'vi' ? 'Việt' : 'Trung'} sẽ hiện ở đây...`;
    };

    updateDirectionLabels();

    swapButton?.addEventListener('click', () => {
        [sourceLanguage, targetLanguage] = [targetLanguage, sourceLanguage];
        [source.value, target.value] = [target.value, source.value];
        source.dispatchEvent(new Event('input', { bubbles: true }));
        target.dispatchEvent(new Event('input', { bubbles: true }));
        updateDirectionLabels();
        if (source.value.trim()) {
            window.clearTimeout(translateTimer);
            activeTranslation?.abort();
            activeTranslation = null;
            translate();
        }
    });

    const translate = async () => {
        const sentence = source.value.trim();
        if (!sentence) {
            status.textContent = `Nhập câu ${languageLabels[sourceLanguage].toLowerCase()} trước khi dịch.`;
            source.focus();
            return;
        }
        if (new TextEncoder().encode(sentence).byteLength > 500) {
            status.textContent = 'MyMemory chỉ nhận tối đa 500 byte cho mỗi câu. Hãy rút gọn nội dung rồi thử lại.';
            return;
        }
        if (!token) {
            status.textContent = 'Không tìm thấy mã bảo vệ biểu mẫu. Hãy tải lại trang rồi thử lại.';
            return;
        }

        if (pinyinText) pinyinText.textContent = '';
        if (pinyinOutput) pinyinOutput.hidden = true;
        activeTranslation?.abort();
        const controller = new AbortController();
        activeTranslation = controller;
        if (button) button.disabled = true;
        if (copyButton) copyButton.disabled = true;
        status.textContent = 'Đang dịch câu...';

        try {
            const response = await fetch(translator.dataset.translateUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({
                    sentence,
                    source: sourceLanguage,
                    target: targetLanguage,
                }),
                signal: controller.signal,
            });
            let result;
            try {
                result = await response.json();
            } catch {
                throw new Error('Dịch vụ trả về phản hồi không hợp lệ.');
            }
            if (!response.ok) {
                throw new Error(result.message || 'Không thể dịch câu. Vui lòng thử lại.');
            }
            if (typeof result.translation !== 'string' || result.translation.trim() === '') {
                throw new Error('Dịch vụ không trả về bản dịch.');
            }

            target.value = result.translation;
            if (pinyinText) pinyinText.textContent = result.pinyin || '';
            if (pinyinOutput) pinyinOutput.hidden = !result.pinyin;
            target.dispatchEvent(new Event('input', { bubbles: true }));
            target.dispatchEvent(new Event('change', { bubbles: true }));
            if (copyButton) copyButton.disabled = false;
            status.textContent = target.readOnly
                ? 'Đã dịch.'
                : 'Đã dịch. Bạn có thể chỉnh sửa bản dịch trước khi lưu.';
        } catch (error) {
            if (error.name === 'AbortError') return;
            status.textContent = error.message || 'Không thể dịch câu. Vui lòng thử lại.';
        } finally {
            if (activeTranslation === controller) {
                activeTranslation = null;
                if (button) button.disabled = false;
            }
        }
    };

    const scheduleTranslation = (event) => {
        if (event.isComposing) return;

        window.clearTimeout(translateTimer);
        activeTranslation?.abort();
        activeTranslation = null;
        if (button) button.disabled = false;
        target.value = '';
        if (pinyinText) pinyinText.textContent = '';
        if (pinyinOutput) pinyinOutput.hidden = true;
        if (copyButton) copyButton.disabled = true;

        if (!source.value.trim()) {
            status.textContent = 'Nhập câu để dịch.';
            return;
        }

        status.textContent = 'Đang chờ bạn nhập xong...';
        translateTimer = window.setTimeout(translate, 900);
    };

    source.addEventListener('input', scheduleTranslation);
    if (button) {
        button.addEventListener('click', () => {
            window.clearTimeout(translateTimer);
            activeTranslation?.abort();
            activeTranslation = null;
            translate();
        });
    }

    copyButton?.addEventListener('click', async () => {
        if (!target.value) return;
        try {
            await navigator.clipboard.writeText(target.value);
            status.textContent = 'Đã sao chép bản dịch.';
        } catch {
            status.textContent = 'Không thể sao chép bản dịch trên trình duyệt này.';
        }
    });
});

// ===== Bộ lọc và chi tiết từ vựng dành cho khách =====
document.querySelectorAll('[data-vocabulary-filter-form]').forEach((form) => {
    form.querySelectorAll('select').forEach((filter) => {
        filter.addEventListener('change', () => form.requestSubmit());
    });
});

const guestVocabularyDetailDialog = document.getElementById('guestVocabularyDetailDialog');
if (guestVocabularyDetailDialog instanceof HTMLDialogElement) {
    const detailFields = {
        hanzi: guestVocabularyDetailDialog.querySelector('#guestVocabularyDetailHanzi'),
        pinyin: guestVocabularyDetailDialog.querySelector('#guestVocabularyDetailPinyin'),
        meaning: guestVocabularyDetailDialog.querySelector('#guestVocabularyDetailMeaning'),
        partOfSpeech: guestVocabularyDetailDialog.querySelector('#guestVocabularyDetailPartOfSpeech'),
        hsk: guestVocabularyDetailDialog.querySelector('#guestVocabularyDetailHsk'),
        topic: guestVocabularyDetailDialog.querySelector('#guestVocabularyDetailTopic'),
        example: guestVocabularyDetailDialog.querySelector('#guestVocabularyDetailExample'),
        exampleHanzi: guestVocabularyDetailDialog.querySelector('#guestVocabularyDetailExampleHanzi'),
        examplePinyin: guestVocabularyDetailDialog.querySelector('#guestVocabularyDetailExamplePinyin'),
        exampleMeaning: guestVocabularyDetailDialog.querySelector('#guestVocabularyDetailExampleMeaning'),
        status: guestVocabularyDetailDialog.querySelector('#guestVocabularySpeechStatus'),
    };
    const speakWordButton = guestVocabularyDetailDialog.querySelector('[data-speak-word]');
    const speakExampleButton = guestVocabularyDetailDialog.querySelector('[data-speak-example]');
    let activeVocabulary;

    const setText = (element, value) => {
        if (element) element.textContent = value || '';
    };

    const speakChinese = (text) => {
        if (!text) return;
        if (!('speechSynthesis' in window) || typeof SpeechSynthesisUtterance === 'undefined') {
            setText(detailFields.status, 'Trình duyệt này không hỗ trợ đọc văn bản.');
            return;
        }

        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'zh-CN';
        utterance.rate = 0.85;
        utterance.onend = () => setText(detailFields.status, 'Đã đọc xong.');
        utterance.onerror = () => setText(detailFields.status, 'Không thể phát âm trên trình duyệt này.');
        setText(detailFields.status, 'Đang đọc tiếng Trung...');
        window.speechSynthesis.speak(utterance);
    };

    document.querySelectorAll('[data-vocabulary-detail]').forEach((item) => {
        item.addEventListener('click', () => {
            activeVocabulary = item.dataset;
            setText(detailFields.hanzi, activeVocabulary.hanzi);
            setText(detailFields.pinyin, activeVocabulary.pinyin);
            setText(detailFields.meaning, activeVocabulary.meaning);
            setText(detailFields.partOfSpeech, activeVocabulary.partOfSpeech);
            setText(detailFields.hsk, activeVocabulary.hskLevel || 'Chưa phân loại HSK');
            setText(detailFields.topic, activeVocabulary.topic || 'Chưa phân chủ đề');
            setText(detailFields.exampleHanzi, activeVocabulary.exampleHanzi);
            setText(detailFields.examplePinyin, activeVocabulary.examplePinyin);
            setText(detailFields.exampleMeaning, activeVocabulary.exampleMeaning);
            if (detailFields.example) detailFields.example.hidden = !activeVocabulary.exampleHanzi;
            if (speakExampleButton) speakExampleButton.disabled = !activeVocabulary.exampleHanzi;
            setText(detailFields.status, '');
            guestVocabularyDetailDialog.showModal();
        });
    });

    speakWordButton?.addEventListener('click', () => speakChinese(activeVocabulary?.hanzi));
    speakExampleButton?.addEventListener('click', () => speakChinese(activeVocabulary?.exampleHanzi));
    guestVocabularyDetailDialog.addEventListener('close', () => {
        window.speechSynthesis?.cancel();
        setText(detailFields.status, '');
    });
}

// ===== Tìm kiếm tổng hợp trong modal =====
// Markup được dùng ở trang chủ và các trang có navbar-user.
// Endpoint lấy từ data-search-url và trả JSON từ SearchController::index.
const globalSearchModal = document.getElementById('globalSearchModal');
const globalSearchForm = document.getElementById('globalSearchForm');
const globalSearchInput = document.getElementById('globalSearchInput');
const globalSearchStatus = document.getElementById('globalSearchStatus');
const globalSearchResults = document.getElementById('globalSearchResults');
const globalSearchOpeners = document.querySelectorAll('[data-global-search-open]');
const globalSearchFilters = document.querySelectorAll('[data-global-search-filter]');
const globalSearchViews = document.querySelectorAll('[data-global-search-view]');

if (
    globalSearchModal
    && globalSearchForm
    && globalSearchInput
    && globalSearchStatus
    && globalSearchResults
    && globalSearchOpeners.length
) {
    let searchTimer;
    let activeSearch;
    let restoreFocus;
    let activeSearchFilter = 'all';
    let totalSearchResults = 0;
    const globalSearchPanels = globalSearchModal.querySelectorAll('[data-global-search-panel]');
    const globalSearchDescription = globalSearchModal.querySelector('[data-global-search-description]');

    const setGlobalSearchView = (view) => {
        globalSearchPanels.forEach((panel) => {
            panel.hidden = panel.dataset.globalSearchPanel !== view;
        });
        globalSearchViews.forEach((button) => {
            const isActive = button.dataset.globalSearchView === view;
            button.classList.toggle('active', isActive);
            button.setAttribute('aria-pressed', String(isActive));
        });

        if (globalSearchDescription) {
            globalSearchDescription.textContent = view === 'translate'
                ? 'Dịch câu giữa tiếng Trung và tiếng Việt'
                : 'Tìm từ vựng, ngữ pháp và câu ví dụ';
        }

        if (view === 'translate') {
            window.clearTimeout(searchTimer);
            activeSearch?.abort();
            activeSearch = null;
            globalSearchModal.querySelector('[data-translate-source]')?.focus();
        } else {
            globalSearchInput.focus();
            if (globalSearchInput.value.trim()) search();
        }
    };

    // Chỉ thêm giá trị có dữ liệu; textContent giữ nguyên nội dung mà không thực thi HTML.
    const addText = (parent, tag, value, className = '') => {
        if (value === null || value === undefined || value === '') return null;

        const element = document.createElement(tag);
        element.className = className;
        element.textContent = String(value);
        parent.append(element);
        return element;
    };

    // Tạo một nhóm kết quả và tiêu đề kèm số lượng. Trả số lượng để cập nhật tổng bên dưới.
    const renderSection = (title, category, items, renderItem) => {
        if (!Array.isArray(items) || items.length === 0) return 0;

        const section = document.createElement('section');
        section.className = 'global-search-section';
        section.dataset.category = category;
        addText(section, 'h3', `${title} (${items.length})`, 'global-search-section-title');

        const list = document.createElement('div');
        list.className = 'global-search-result-list';
        items.forEach((item) => list.append(renderItem(item)));
        section.append(list);
        globalSearchResults.append(section);

        return items.length;
    };

    const createResultLink = (baseUrl, parameter, id, label, guestQuery = '') => {
        const isAuthenticated = globalSearchForm.dataset.authenticated === 'true';
        if (!isAuthenticated && parameter !== 'word_id') {
            const card = document.createElement('article');
            card.className = 'global-search-result';
            return card;
        }

        const link = document.createElement('a');
        link.className = 'global-search-result global-search-result-link';
        const url = new URL(baseUrl, window.location.origin);
        if (isAuthenticated) {
            url.searchParams.set(parameter, String(id));
        } else {
            url.searchParams.set('q', guestQuery);
        }
        link.href = url.toString();
        link.setAttribute('aria-label', label);
        return link;
    };

    const applySearchFilter = () => {
        let visibleCount = 0;

        globalSearchResults.querySelectorAll('.global-search-section').forEach((section) => {
            const isVisible = activeSearchFilter === 'all'
                || section.dataset.category === activeSearchFilter;
            section.hidden = !isVisible;
            if (isVisible) visibleCount += section.querySelectorAll('.global-search-result').length;
        });

        globalSearchFilters.forEach((button) => {
            const isActive = button.dataset.globalSearchFilter === activeSearchFilter;
            button.classList.toggle('active', isActive);
            button.setAttribute('aria-pressed', String(isActive));
        });

        if (totalSearchResults > 0) {
            globalSearchStatus.textContent = activeSearchFilter === 'all'
                ? `Tìm thấy ${totalSearchResults} kết quả phù hợp.`
                : `Hiển thị ${visibleCount} kết quả phù hợp.`;
        }
    };

    /*
     * Hợp đồng JSON phải khớp với SearchController::index:
     * - vocabularies: từ, pinyin, nghĩa, cấp HSK và câu ví dụ của từ.
     * - grammarPoints: tiêu đề, cấu trúc, giải thích, ghi chú và examples.
     * - vocabularySentences / grammarSentences: câu ví dụ tìm thấy.
     * Laravel serialize quan hệ grammarPoint thành grammar_point (snake_case).
     * Khi thêm nhóm dữ liệu, cập nhật cả response ở controller và phần render này.
     */
    const renderResults = (data) => {
        globalSearchResults.replaceChildren();

        // Từ vựng được tìm trong các trường hanzi, pinyin, meaning, part_of_speech.
        const vocabularyCount = renderSection('Từ vựng', 'vocabulary', data.vocabularies, (word) => {
            const card = createResultLink(
                globalSearchForm.dataset.vocabularyUrl,
                'word_id',
                word.id,
                `Mở từ vựng ${word.hanzi}`,
                word.hanzi,
            );

            const heading = document.createElement('div');
            addText(heading, 'span', word.hanzi, 'font-zh text-xl font-bold');
            addText(heading, 'span', word.pinyin, 'ml-2 text-primary');
            addText(heading, 'span', word.hsk_level || 'Chưa phân loại', 'ml-2 text-xs text-muted');
            card.append(heading);
            addText(card, 'p', word.meaning, 'mt-2');
            addText(card, 'p', word.part_of_speech, 'mt-1 text-sm text-muted');

            if (word.example_hanzi) {
                const example = document.createElement('div');
                example.className = 'global-search-result-example';
                addText(example, 'p', word.example_hanzi, 'font-zh');
                addText(example, 'p', word.example_pinyin, 'mt-1 text-sm text-primary');
                addText(example, 'p', word.example_meaning, 'mt-1 text-sm text-muted');
                card.append(example);
            }

            return card;
        });

        // Mỗi điểm ngữ pháp hiển thị toàn bộ ví dụ đã được controller eager-load.
        const grammarCount = renderSection('Ngữ pháp', 'grammar', data.grammarPoints, (grammar) => {
            const card = createResultLink(
                globalSearchForm.dataset.grammarUrl,
                'grammar_id',
                grammar.id,
                `Mở ngữ pháp ${grammar.title}`,
            );
            addText(card, 'h4', grammar.title, 'global-search-result-title');
            addText(card, 'p', grammar.hsk_level || 'Chưa phân loại', 'global-search-result-meta');
            addText(card, 'p', grammar.structure, 'mt-2 font-semibold text-primary');
            addText(card, 'p', grammar.explanation, 'mt-2');
            addText(card, 'p', grammar.note, 'mt-2 text-sm text-muted');

            (grammar.examples || []).forEach((example) => {
                const exampleBox = document.createElement('div');
                exampleBox.className = 'global-search-result-example';
                addText(exampleBox, 'p', example.hanzi, 'font-zh');
                addText(exampleBox, 'p', example.pinyin, 'mt-1 text-sm text-primary');
                addText(exampleBox, 'p', example.meaning, 'mt-1 text-sm text-muted');
                card.append(exampleBox);
            });

            return card;
        });

        // Chuẩn hóa câu từ hai bảng về cùng cấu trúc để dùng chung một renderer.
        const sentences = [
            ...(data.vocabularySentences || []).map((sentence) => ({
                hanzi: sentence.example_hanzi,
                pinyin: sentence.example_pinyin,
                meaning: sentence.example_meaning,
                source: `Ví dụ từ vựng: ${sentence.hanzi}`,
                target: 'vocabulary',
                id: sentence.id,
            })),
            ...(data.grammarSentences || []).map((sentence) => ({
                hanzi: sentence.hanzi,
                pinyin: sentence.pinyin,
                meaning: sentence.meaning,
                source: sentence.grammar_point
                    ? `Ví dụ ngữ pháp: ${sentence.grammar_point.title}`
                    : 'Ví dụ ngữ pháp',
                target: 'grammar',
                id: sentence.grammar_point_id,
            })),
        ];
        const sentenceCount = renderSection('Câu ví dụ', 'sentences', sentences, (sentence) => {
            const isVocabulary = sentence.target === 'vocabulary';
            const card = createResultLink(
                isVocabulary
                    ? globalSearchForm.dataset.vocabularyUrl
                    : globalSearchForm.dataset.grammarUrl,
                isVocabulary ? 'word_id' : 'grammar_id',
                sentence.id,
                `Mở ${sentence.source}`,
                sentence.hanzi,
            );
            addText(card, 'p', sentence.hanzi, 'font-zh text-lg');
            addText(card, 'p', sentence.pinyin, 'mt-1 text-sm text-primary');
            addText(card, 'p', sentence.meaning, 'mt-1 text-sm text-muted');
            addText(card, 'p', sentence.source, 'mt-3 text-xs text-muted');
            return card;
        });

        totalSearchResults = vocabularyCount + grammarCount + sentenceCount;
        globalSearchStatus.textContent = totalSearchResults
            ? `Tìm thấy ${totalSearchResults} kết quả phù hợp.`
            : 'Không tìm thấy kết quả phù hợp.';
        applySearchFilter();
    };

    /*
     * Trim từ khóa rồi gọi API GET với query `q`.
     * Request cũ bị hủy khi người dùng tiếp tục gõ; lỗi mạng/HTTP được báo ngay trên modal.
     */
    const search = async () => {
        const query = globalSearchInput.value.trim();
        const showSuggestions = query === '';

        activeSearch?.abort();
        const controller = new AbortController();
        activeSearch = controller;
        totalSearchResults = 0;
        globalSearchStatus.textContent = showSuggestions ? 'Đang tải gợi ý...' : 'Đang tìm kiếm...';
        globalSearchResults.replaceChildren();

        try {
            const url = new URL(
                showSuggestions ? globalSearchForm.dataset.suggestionsUrl : globalSearchForm.dataset.searchUrl,
                window.location.origin,
            );
            url.searchParams.set('q', query);
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });
            if (!response.ok) {
                throw new Error(`Search failed with status ${response.status}`);
            }

            const responseData = await response.json();
            if (activeSearch === controller) {
                if (showSuggestions) {
                    renderResults({
                        vocabularies: responseData,
                        grammarPoints: [],
                        vocabularySentences: [],
                        grammarSentences: [],
                    });
                    globalSearchStatus.textContent = totalSearchResults
                        ? 'Gợi ý từ vựng — nhập để tìm kiếm.'
                        : 'Chưa có từ vựng để gợi ý.';
                } else {
                    renderResults(responseData);
                }
            }
        } catch (error) {
            if (error.name === 'AbortError') return;
            console.error(error);
            globalSearchResults.replaceChildren();
            globalSearchStatus.textContent = 'Không thể tìm kiếm lúc này. Vui lòng thử lại.';
        } finally {
            if (activeSearch === controller) activeSearch = null;
        }
    };

    // Đóng modal cũng dọn debounce/request để không cập nhật kết quả sau khi modal đã đóng.
    // Trả focus về nút mở modal để hỗ trợ thao tác bằng bàn phím.
    const closeModal = () => {
        window.clearTimeout(searchTimer);
        globalSearchModal.classList.remove('open');
        globalSearchModal.setAttribute('aria-hidden', 'true');
        activeSearch?.abort();
        activeSearch = null;
        if (restoreFocus) restoreFocus.focus();
    };

    globalSearchOpeners.forEach((opener) => {
        opener.addEventListener('click', () => {
            restoreFocus = opener;
            globalSearchModal.classList.add('open');
            globalSearchModal.setAttribute('aria-hidden', 'false');
            setGlobalSearchView('search');
        });
    });

    globalSearchViews.forEach((button) => {
        button.addEventListener('click', () => {
            setGlobalSearchView(button.dataset.globalSearchView);
        });
    });

    globalSearchModal.querySelectorAll('[data-global-search-close]').forEach((button) => {
        button.addEventListener('click', closeModal);
    });

    globalSearchFilters.forEach((button) => {
        button.addEventListener('click', () => {
            activeSearchFilter = button.dataset.globalSearchFilter;
            applySearchFilter();
        });
    });

    globalSearchModal.addEventListener('click', (event) => {
        if (event.target === globalSearchModal) closeModal();
    });

    globalSearchInput.addEventListener('input', () => {
        window.clearTimeout(searchTimer);
        activeSearch?.abort();
        activeSearch = null;
        // Chờ người dùng ngừng gõ 250ms rồi mới gửi request, giảm truy vấn lặp.
        searchTimer = window.setTimeout(search, 250);
    });
    globalSearchInput.addEventListener('focus', () => {
        if (!globalSearchInput.value.trim()) {
            window.clearTimeout(searchTimer);
            search();
        }
    });

    globalSearchForm.addEventListener('submit', (event) => {
        event.preventDefault();
        window.clearTimeout(searchTimer);
        if (globalSearchForm.dataset.authenticated !== 'true') {
            const url = new URL(globalSearchForm.dataset.vocabularyUrl, window.location.origin);
            const query = globalSearchInput.value.trim();
            if (query) {
                url.searchParams.set('q', query);
            } else {
                url.searchParams.delete('q');
            }
            window.location.assign(url.toString());
            return;
        }
        // Enter/nút Tìm kiếm chạy ngay, không chờ hết thời gian debounce.
        search();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && globalSearchModal.classList.contains('open')) {
            closeModal();
        }
    });
}