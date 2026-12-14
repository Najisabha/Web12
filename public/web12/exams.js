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

    function rowCountLabel(count) {
        if (count === 1) return 'صف واحد';
        if (count === 2) return 'صفان';
        return count + (count <= 10 ? ' صفوف' : ' صفًا');
    }

    function nullAwareCell(value) {
        if (/^null$/i.test(value)) return element('span', 'NULL', 'exam-null');
        return value;
    }

    function tableCard(title, headers, rows) {
        const card = element('span', '', 'exam-table-card');
        const head = element('span', '', 'exam-table-head');
        const label = element('span', 'جدول ', 'exam-table-label');
        const name = element('bdi', title, 'exam-table-name');
        name.dir = 'ltr';
        label.append(name);
        head.append(label, element('span', rowCountLabel(rows.length), 'exam-table-count'));

        const scroll = element('span', '', 'exam-table-scroll');
        scroll.tabIndex = 0;
        scroll.setAttribute('role', 'region');
        scroll.setAttribute('aria-label', 'جدول ' + title);

        const table = document.createElement('table');
        table.className = 'exam-table';
        table.dir = 'ltr';
        const thead = table.createTHead();
        const headRow = thead.insertRow();
        for (const col of headers) {
            const th = document.createElement('th');
            th.scope = 'col';
            th.textContent = col;
            headRow.append(th);
        }
        const tbody = table.createTBody();
        for (const row of rows) {
            const tr = tbody.insertRow();
            for (const cell of row) {
                const td = tr.insertCell();
                td.append(nullAwareCell(cell));
            }
        }
        scroll.append(table);
        card.append(head, scroll);
        return card;
    }

    const asciiToken = /^[A-Za-z0-9_.\-]+(?:\s+[A-Za-z0-9_.\-]+)*$/;

    function sequenceNode(text) {
        const trimmed = text.trim();
        if (!trimmed) return null;
        if (trimmed.includes('؛')) {
            const rowParts = trimmed.split(/\s*؛\s*/).filter(Boolean);
            if (rowParts.length >= 2) {
                const parsedRows = rowParts.map(part => part.split(/\s*[،,]\s*/).map(s => s.trim()));
                if (parsedRows.every(cells => cells.length >= 2 && cells.every(c => asciiToken.test(c)))) {
                    const wrap = element('span', '', 'exam-seq exam-seq-rows');
                    wrap.dir = 'ltr';
                    parsedRows.forEach((cells, idx) => {
                        if (idx) wrap.append(element('span', '→', 'exam-seq-arrow'));
                        const rowEl = element('span', '', 'exam-seq-row');
                        cells.forEach(cell => {
                            const cellEl = element('span', '', 'exam-seq-cell');
                            cellEl.append(nullAwareCell(cell));
                            rowEl.append(cellEl);
                        });
                        wrap.append(rowEl);
                    });
                    wrap.querySelectorAll('.exam-seq-arrow').forEach(el => el.setAttribute('aria-hidden', 'true'));
                    return wrap;
                }
                if (rowParts.every(item => asciiToken.test(item))) {
                    const wrap = element('span', '', 'exam-seq');
                    wrap.dir = 'ltr';
                    rowParts.forEach((item, idx) => {
                        if (idx) {
                            const arrow = element('span', '→', 'exam-seq-arrow');
                            arrow.setAttribute('aria-hidden', 'true');
                            wrap.append(arrow);
                        }
                        const chip = element('span', '', 'exam-seq-chip');
                        chip.append(nullAwareCell(item));
                        wrap.append(chip);
                    });
                    return wrap;
                }
            }
        }
        if (trimmed.includes('،')) {
            const items = trimmed.split(/\s*،\s*/).filter(Boolean);
            if (items.length >= 2 && items.every(item => asciiToken.test(item))) {
                const wrap = element('span', '', 'exam-seq');
                wrap.dir = 'ltr';
                items.forEach((item, idx) => {
                    if (idx) {
                        const arrow = element('span', '→', 'exam-seq-arrow');
                        arrow.setAttribute('aria-hidden', 'true');
                        wrap.append(arrow);
                    }
                    const chip = element('span', '', 'exam-seq-chip');
                    chip.append(nullAwareCell(item));
                    wrap.append(chip);
                });
                return wrap;
            }
        }
        return null;
    }

    const fileUrlPattern = /(?:https?:\/\/[A-Za-z0-9.-]+(?::\d+)?\/)?[\w./-]*[\w-](?:\.(?:php|sql|html?))+(?:\/(?:[\w-]+|\.(?=[\w/-])))*\/?(?:\?(?:[\w=&%+-]+(?:\.[\w=&%+-]+)*))?(?:#[\w-]+(?:\.[\w-]+)*)?(?![A-Za-z0-9_])/i;

    function inlineText(parent, text) {
        const pattern = new RegExp(
            fileUrlPattern.source + '|[A-Za-z0-9_.-]+(?:\\s+[A-Za-z0-9_.-]+)*(?:\\s*[؛،]\\s*[A-Za-z0-9_.-]+(?:\\s+[A-Za-z0-9_.-]+)*)+',
            'gi'
        );
        let start = 0;
        for (const match of text.matchAll(pattern)) {
            const token = match[0];
            let replacement = null;
            const extMatch = token.match(/\.(php|sql|html?)(?=[./?#]|$)/i);
            if (extMatch) {
                replacement = element('bdi', token, 'exam-file ' + extMatch[1].toLowerCase());
                replacement.dir = 'ltr';
            } else {
                replacement = sequenceNode(token);
            }
            if (!replacement) continue;
            parent.append(text.slice(start, match.index), replacement);
            start = match.index + token.length;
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

        function parseTable(parts, i) {
            const line = parts[i].trim();
            const multi = line.match(/^جدول\s+([A-Za-z_]\w*)\s*\(([^)]+)\)\s*:\s*$/u);
            if (multi) {
                const headers = multi[2].split(/\s*[,،|]\s*/).map(s => s.trim()).filter(Boolean);
                const rows = [];
                let j = i + 1;
                while (j < parts.length) {
                    const rowLine = parts[j].trim();
                    if (!rowLine || /^جدول\b/u.test(rowLine) || sql.test(rowLine) || php.test(rowLine) || /^[\u0600-\u06ff]/.test(rowLine)) break;
                    const cells = rowLine.split(/\s*(?:\||،|,)\s*/).map(s => s.trim());
                    if (cells.length !== headers.length) break;
                    rows.push(cells);
                    j++;
                }
                if (rows.length) return { card: tableCard(multi[1], headers, rows), next: j - 1 };
            }
            const inlineCols = line.match(/^جدول\s+([A-Za-z_]\w*)\s*\(([^)]+)\)\s*:\s*(.+?)\.?$/u);
            if (inlineCols) {
                const headers = inlineCols[2].split(/\s*[,،|]\s*/).map(s => s.trim()).filter(Boolean);
                const rows = inlineCols[3].split(/\s*[؛;]\s*/).map(r => r.trim().split(/\s*[,،|]\s*/).map(s => s.trim())).filter(r => r.length === headers.length);
                if (rows.length) return { card: tableCard(inlineCols[1], headers, rows), next: i };
            }
            const tupleTable = line.match(/^جدول\s+([A-Za-z_]\w*)\s*:\s*(\([^)]+\)(?:\s*[,،؛]\s*\([^)]+\))+)\.?$/u);
            if (tupleTable) {
                const rows = Array.from(tupleTable[2].matchAll(/\(([^)]+)\)/g), m => m[1].split(/\s*[,،|]\s*/).map(s => s.trim()));
                if (rows.length && rows.every(r => r.length === rows[0].length && r.length >= 2)) {
                    const headers = rows[0].length === 2 ? ['id', 'name'] : rows[0].map((_, idx) => 'col' + (idx + 1));
                    return { card: tableCard(tupleTable[1], headers, rows), next: i };
                }
            }
            const nameList = line.match(/^(.*?يحتوي جدول\s+([A-Za-z_]\w*)\s+الأسماء التالية بالترتيب حسب\s+([A-Za-z_]\w*)\s*:\s*)([A-Za-z0-9_.,\s-]+?)\.\s*(.*)$/u);
            if (nameList) {
                const names = nameList[4].split(/\s*,\s*/).map(s => s.trim()).filter(Boolean);
                if (names.length >= 2) {
                    const rows = names.map((name, idx) => [String(idx + 1), name]);
                    return {
                        prefix: nameList[1].trim(),
                        card: tableCard(nameList[2], [nameList[3], 'name'], rows),
                        suffix: nameList[5].trim(),
                        next: i,
                    };
                }
            }
            return null;
        }

        function lines(value) {
            if (!value) return;
            const trimmedValue = value.trim();
            const standaloneSeq = !trimmedValue.includes('\n') ? sequenceNode(trimmedValue) : null;
            if (standaloneSeq) {
                box.append(standaloneSeq);
                return;
            }
            if (!trimmedValue.includes('\n')) {
                const commaParts = trimmedValue.split(/\s*,\s*/).filter(Boolean);
                const slashPair = /^[A-Za-z0-9_.-]+(?:\s+[A-Za-z0-9_.-]+)*\s+\/\s+[A-Za-z0-9_.-]+(?:\s+[A-Za-z0-9_.-]+)*$/;
                if ((commaParts.length >= 2 && commaParts.every(p => asciiToken.test(p))) || slashPair.test(trimmedValue)) {
                    const bdi = element('bdi', trimmedValue, 'exam-ltr-list');
                    bdi.dir = 'ltr';
                    box.append(bdi);
                    return;
                }
                if (!/[\u0600-\u06ff]/.test(trimmedValue) && fileUrlPattern.test(trimmedValue) && /[;=&]/.test(trimmedValue)) {
                    const bdi = element('bdi', '', 'exam-ltr-line');
                    bdi.dir = 'ltr';
                    inlineText(bdi, trimmedValue);
                    box.append(bdi);
                    return;
                }
            }
            const parts = value.replace(/([؟:])\s*(?=(?:SELECT|INSERT INTO|DELETE FROM|UPDATE|CREATE TABLE|ALTER TABLE|DROP TABLE)\s+)/gi, '$1\n').split('\n');
            let tableGroup = null;
            for (let i = 0; i < parts.length; i++) {
                const parsed = parseTable(parts, i);
                if (parsed) {
                    if (parsed.prefix) {
                        tableGroup = null;
                        inlineText(box, parsed.prefix);
                    }
                    if (!tableGroup) {
                        tableGroup = element('span', '', 'exam-tables');
                        box.append(tableGroup);
                    }
                    tableGroup.append(parsed.card);
                    if (parsed.suffix) {
                        tableGroup = null;
                        inlineText(box, parsed.suffix);
                        if (i < parts.length - 1) box.append('\n');
                    }
                    i = parsed.next;
                    continue;
                }
                tableGroup = null;
                const line = parts[i].trim();
                const language = sql.test(line) ? 'sql' : /^<\/?[a-z][^>]*>/i.test(line) ? 'html' : php.test(line) ? 'php' : null;
                if (language && !/^[^;]*[؟]$/.test(line)) {
                    const block = [parts[i]];
                    while (i + 1 < parts.length && parts[i + 1].trim() && !/^\s*[\u0600-\u06ff]/.test(parts[i + 1])) {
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
            get('questions').children[index].focus({ preventScroll: true });
            get('attempt').scrollIntoView({ block: 'start' });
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
        get('exam-title').focus({ preventScroll: true });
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
        button.onclick = () => start({ exam: Number(button.dataset.exam) });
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
            result = await post('submit', { id: attempt.id, answers });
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
        history.unshift({ unit: attempt.unit, title: get('exam-title').textContent, date: new Date().toLocaleString('ar'), correct, total, percent });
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
