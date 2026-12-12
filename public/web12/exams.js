(() => {
    const get = id => document.getElementById(id);
    const bank = JSON.parse(get('exam-bank').textContent);
    const subject = get('subject');
    const lesson = get('lesson');
    const timed = get('timed');
    const duration = get('duration');
    const storageKey = 'web12:exams:' + document.querySelector('.exam-page').dataset.student;
    let history = [];
    let questions = [];
    let deadline = null;
    let interval;
    let running = false;
    let attempt;
    let busy = false;
    const page = document.querySelector('.exam-page');

    async function post(action, data) {
        get('exam-error').hidden = true;
        const response = await fetch(page.dataset[action], {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': get('setup').elements._token.value,
            },
            body: JSON.stringify(data),
        });
        if (!response.ok) throw new Error(String(response.status));
        return response.json();
    }

    function showError(error) {
        const message = get('exam-error');
        message.textContent = ['401', '419'].includes(error.message)
            ? 'انتهت الجلسة. سجّل الدخول من جديد.'
            : 'تعذّر الاتصال أو تغيّر الامتحان. تحقق من الاتصال وحاول مجددًا.';
        message.hidden = false;
        message.scrollIntoView();
    }

    function element(tag, text, className = '') {
        const el = document.createElement(tag);
        el.textContent = text;
        el.className = className;
        return el;
    }

    try {
        const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
        if (Array.isArray(saved)) history = saved.filter(row => row && bank[row.unit] && Number.isFinite(row.percent));
    } catch {
        get('storage-warning').hidden = false;
    }

    function save() {
        try {
            localStorage.setItem(storageKey, JSON.stringify(history));
        } catch {
            get('storage-warning').hidden = false;
        }
        renderHistory();
    }

    function renderHistory() {
        const unit = subject.value;
        const rows = history.filter(row => !unit || row.unit === unit);
        get('count-label').textContent = unit ? 'محاولات ' + bank[unit].label : 'إجمالي المحاولات';
        get('count').textContent = rows.length;
        get('best-label').textContent = unit ? 'أفضل نتيجة' : 'المواد التي جرّبتها';
        get('best').textContent = unit ? Math.max(0, ...rows.map(row => row.percent)) + '%' : new Set(rows.map(row => row.unit)).size;
        get('clear').disabled = !rows.length;
        const list = get('history-list');
        list.replaceChildren();
        if (!rows.length) list.append(element('p', 'لا توجد محاولات سابقة بعد.', 'text-center mb-0'));
        for (const row of rows) {
            const line = element('div', '', 'exam-record');
            line.append(element('span', row.title), element('small', row.date), element('bdi', row.correct + ' / ' + row.total + ' (' + row.percent + '%)'));
            list.append(line);
        }
    }

    get('clear').onclick = () => {
        const unit = subject.value;
        if (!confirm(unit ? 'حذف جميع محاولات هذه المادة؟' : 'حذف جميع محاولاتك في هذا المتصفح؟')) return;
        history = unit ? history.filter(row => row.unit !== unit) : [];
        save();
    };

    function pool() {
        if (!lesson.value) return [];
        const lessons = bank[subject.value].lessons;
        const selected = lesson.value === 'all' ? Object.values(lessons) : [lessons[lesson.value]];
        const level = get('difficulty').value;
        return selected.flatMap(item => item.levels).filter(value => level === 'mixed' || value === level);
    }

    function update() {
        duration.disabled = !timed.checked;
        const available = pool().length;
        const limit = Math.min(available, Number(get('amount').value));
        get('availability').textContent = !lesson.value ? 'اختر المادة والدرس لعرض عدد الأسئلة المتاحة.'
            : available ? 'الأسئلة المتاحة ' + available + ' · سيضم الامتحان ' + limit + ' من دون تكرار.'
            : 'لا توجد أسئلة بهذا المستوى. جرّب المستوى المختلط.';
        get('start').disabled = !!lesson.value && !available;
    }

    function loadLessons() {
        lesson.disabled = !subject.value;
        lesson.replaceChildren(new Option(subject.value ? 'اختر الدرس' : 'اختر المادة أولًا', ''));
        if (subject.value) {
            Object.entries(bank[subject.value].lessons).forEach(([key, item], i) => {
                lesson.add(new Option('الدرس ' + (i + 1) + ' — ' + item.title, key));
            });
            lesson.add(new Option('امتحان شامل لجميع الدروس', 'all'));
        }
        renderHistory();
        update();
    }

    subject.onchange = loadLessons;
    get('setup').onchange = update;
    loadLessons();

    let current = 0;

    function inlineText(parent, text) {
        const files = /[\w./-]+\.(php|sql|html?)\b/gi;
        let start = 0;
        for (const match of text.matchAll(files)) {
            const file = element('bdi', match[0], 'exam-file ' + match[1].toLowerCase());
            file.dir = 'ltr';
            parent.append(text.slice(start, match.index), file);
            start = match.index + match[0].length;
        }
        parent.append(text.slice(start));
    }

    function codePanel(text, language) {
        const panel = element('span', '', 'exam-code ' + language);
        panel.dir = 'ltr';
        const code = element('code', text);
        if (window.examHighlight) code.innerHTML = window.examHighlight(text, language);
        const walker = document.createTreeWalker(code, NodeFilter.SHOW_TEXT);
        const filenames = [];
        while (walker.nextNode()) {
            if (/\.(php|sql)\b/i.test(walker.currentNode.data)) filenames.push(walker.currentNode);
        }
        for (const node of filenames) {
            const fragment = document.createDocumentFragment();
            inlineText(fragment, node.data);
            node.replaceWith(fragment);
        }
        panel.append(element('span', language.toUpperCase(), 'exam-language'), code);
        return panel;
    }

    function content(text) {
        const box = element('span', '', 'exam-content');
        const sql = /^(?:select|insert\s+into|update|delete\s+from|create|drop|alter|truncate|show|use|grant|revoke|where|order\s+by|group\s+by|join)\s+/i;
        const php = /^(?:\$\w+|(?:echo|print|return|include|require|class|function|new|public|private|protected|foreach|while|if|for|switch)\b|[a-z_]\w*\s*\(|->|::)/i;
        function lines(value) {
            const parts = value.replace(/([؟:])\s*(?=(?:SELECT|INSERT INTO|DELETE FROM|UPDATE|CREATE TABLE|ALTER TABLE|DROP TABLE)\s+)/gi, '$1\n').split('\n');
            for (let i = 0; i < parts.length; i++) {
                const line = parts[i].trim();
                const language = sql.test(line) ? 'sql' : /^<\/?[a-z][^>]*>/i.test(line) ? 'html' : php.test(line) ? 'php' : null;
                if (language && !/^[^;]*[؟]$/.test(line)) {
                    const block = [parts[i]];
                    while (i + 1 < parts.length && parts[i+1].trim() && !/^\s*[\u0600-\u06ff]/.test(parts[i+1])) {
                        block.push(parts[++i]);
                    }
                    box.append(codePanel(block.join('\n'), language));
                } else {
                    inlineText(box, parts[i]);
                    if (i < parts.length - 1) box.append('\n');
                }
            }
        }
        text = String(text ?? '');
        const sections = /```(php|sql|html)?[ \t]*\r?\n([\s\S]*?)```|<\?(?:php\b|=)[\s\S]*?(?:\?>|$)/gi;
        let start = 0;
        for (const part of text.matchAll(sections)) {
            lines(text.slice(start, part.index).trim());
            box.append(codePanel((part[2] ?? part[0]).trim(), part[1]?.toLowerCase() || (sql.test(part[2]) ? 'sql' : 'php')));
            start = part.index + part[0].length;
        }
        lines(text.slice(start).trim());
        return box;
    }

    const incomplete = element('div', '', 'alert alert-warning');
    incomplete.setAttribute('role', 'alert');
    incomplete.hidden = true;
    get('questions').before(incomplete);

    function updateMap() {
        incomplete.hidden = true;
        let left = 0;
        Array.from(get('questions').children).forEach((group, i) => {
            const answered = !!group.querySelector(':checked');
            if (!answered) left++;
            const button = get('jump').children[i];
            button.classList.toggle('answered', answered);
            button.setAttribute('aria-label', 'السؤال ' + (i + 1) + (answered ? '، مُجاب' : '، غير مُجاب'));
        });
        get('remaining').textContent = left ? 'عدد الأسئلة المتبقية دون إجابة ' + left : 'أجبت عن جميع الأسئلة';
    }

    function navigate(index, scroll = true) {
        if (index < 0 || index >= questions.length) return;
        current = index;
        Array.from(get('questions').children).forEach((group, i) => {
            group.hidden = i !== index;
            const button = get('jump').children[i];
            if (i === index) button.setAttribute('aria-current', 'step');
            else button.removeAttribute('aria-current');
        });
        get('previous').disabled = index === 0;
        get('next').disabled = index === questions.length - 1;
        get('position').textContent = 'السؤال ' + (index + 1) + ' من ' + questions.length;
        get('percentage').textContent = Math.round(100 * (index + 1) / questions.length) + '%';
        get('exam-progress').max = questions.length;
        get('exam-progress').value = index + 1;
        if (scroll) {
            get('questions').children[index].focus({preventScroll: true});
            get('attempt').scrollIntoView({block: 'start'});
        }
    }

    get('questions').addEventListener('change', updateMap);
    get('previous').onclick = () => navigate(current - 1);
    get('next').onclick = () => navigate(current + 1);

    function tick() {
        const seconds = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
        get('clock').textContent = Math.floor(seconds / 60) + ':' + String(seconds % 60).padStart(2, '0');
        if (!seconds) finish();
    }

    function focusTitle() {
        get('exam-title').focus({preventScroll: true});
        get('attempt').scrollIntoView();
    }

    get('setup').onsubmit = event => {
        event.preventDefault();
        if (pool().length) start({
            unit: subject.value, lesson: lesson.value, amount: Number(get('amount').value),
            level: get('difficulty').value, minutes: timed.checked ? duration.valueAsNumber : null,
        });
    };

    for (const button of document.querySelectorAll('[data-exam]')) {
        button.onclick = () => start({exam: Number(button.dataset.exam)});
    }

    async function start(options) {
        if (busy || running) return;
        busy = true;
        try {
            attempt = await post('start', options);
        } catch (error) {
            showError(error);
            return;
        } finally {
            busy = false;
        }
        questions = attempt.questions;
        get('published').hidden = true;
        running = true;
        get('setup').hidden = get('records').hidden = get('restart').hidden = true;
        get('attempt').hidden = get('finish').hidden = false;
        get('exam-title').textContent = attempt.title;
        page.classList.add('in-exam');
        get('score').hidden = true;
        get('jump').replaceChildren();
        get('questions').replaceChildren();
        questions.forEach((question, index) => {
            const group = document.createElement('fieldset');
            const legend = element('legend', '');
            group.tabIndex = -1;
            const jump = element('button', index + 1, 'btn');
            jump.type = 'button';
            jump.onclick = () => navigate(index);
            get('jump').append(jump);
            legend.append(element('small', question.source || 'السؤال', 'd-block mb-2'), content(question.prompt));
            group.append(legend);
            question.choices.forEach((choice, i) => {
                const label = element('label', '', 'exam-choice');
                const input = document.createElement('input');
                input.type = 'radio';
                input.name = 'q' + index;
                input.value = i;
                label.append(input, content(choice));
                group.append(label);
            });
            get('questions').append(group);
        });
        navigate(0, false);
        updateMap();
        get('clock').textContent = '';
        deadline = attempt.minutes ? Date.now() + attempt.minutes * 60000 : null;
        if (deadline) {
            tick();
            interval = setInterval(tick, 500);
        }
        focusTitle();
    };

    async function finish() {
        if (!running) return;
        running = false;
        clearInterval(interval);
        const expired = deadline && Date.now() >= deadline;
        const groups = Array.from(get('questions').children);
        const answers = groups.map(group => {
            group.disabled = true;
            const choice = group.querySelector(':checked');
            return choice ? Number(choice.value) : null;
        });
        get('finish').disabled = true;
        let result;
        try {
            result = await post('submit', {id: attempt.id, answers});
        } catch (error) {
            running = true;
            if (!expired) {
                groups.forEach(group => group.disabled = false);
                if (deadline) interval = setInterval(tick, 500);
            }
            showError(error);
            return;
        } finally {
            get('finish').disabled = false;
        }
        const correct = result.correct;
        result.questions.forEach((question, index) => {
            const group = groups[index];
            const selected = group.querySelector(':checked');
            if (selected && result.answers[index] === null) selected.checked = false;
            const right = result.answers[index] === question.answer;
            if (!right && selected && selected.checked) selected.parentElement.classList.add('wrong');
            group.querySelectorAll('label')[question.answer].classList.add('correct');
            const status = right ? 'إجابة صحيحة' : selected?.checked ? 'إجابة خاطئة' : 'لم تُجب';
            const feedback = element('div', '', 'exam-feedback');
            feedback.append(element('strong', status + ' · الإجابة الصحيحة'), content(question.choices[question.answer]), content(question.explanation));
            group.append(feedback);
        });
        get('score').hidden = false;
        updateMap();
        navigate(0, false);
        const total = questions.length;
        const percent = Math.round(100 * correct / total);
        get('score').textContent = (expired ? 'انتهى الوقت. ' : '') + 'نتيجتك ' + correct + ' من ' + total + ' (' + percent + '%)';
        history.unshift({unit: attempt.unit, title: get('exam-title').textContent, date: new Date().toLocaleString('ar'), correct, total, percent});
        save();
        get('finish').hidden = true;
        get('records').hidden = get('restart').hidden = false;
        focusTitle();
    }

    get('questions').addEventListener('click', event => {
        if (running && deadline && Date.now() >= deadline) {
            event.preventDefault();
            setTimeout(finish, 0);
        }
    }, true);
    get('finish').onclick = () => {
        if (!running) return;
        const groups = Array.from(get('questions').children);
        const unanswered = groups.filter(group => !group.querySelector(':checked'));
        if (unanswered.length && (!deadline || Date.now() < deadline)) {
            incomplete.textContent = 'أكمل الإجابة عن جميع الأسئلة قبل إنهاء الامتحان. عدد الأسئلة التي لم تُجب عنها حتى الآن هو ' + unanswered.length + '.';
            incomplete.hidden = false;
            navigate(groups.indexOf(unanswered[0]));
            return;
        }
        finish();
    };
    get('restart').onclick = () => {
        page.classList.remove('in-exam');
        get('attempt').hidden = true;
        get('published').hidden = get('setup').hidden = false;
        subject.focus();
    };
})();
