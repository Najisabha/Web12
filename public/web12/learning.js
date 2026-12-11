for (const copyButton of document.querySelectorAll('[data-copy-example]')) {
    if (!navigator.clipboard) {
        break;
    }

    copyButton.hidden = false;
    const example = copyButton.closest('.lesson-code');
    const status = example.querySelector('[data-copy-status]');
    const code = example.querySelector('[data-example-code]');

    copyButton.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(code.textContent);
            copyButton.textContent = 'تم النسخ';
            status.classList.add('visually-hidden');
            status.textContent = 'تم نسخ المثال.';
        } catch {
            status.classList.remove('visually-hidden');
            status.textContent = 'تعذّر النسخ. يمكنك تحديد النص ونسخه يدويًا.';
        }
    });
}

const quiz = document.querySelector('[data-self-check]');
if (quiz) {
    const questions = quiz.querySelectorAll('.lesson-question');
    const summary = quiz.querySelector('[data-quiz-result]');
    quiz.querySelector('button[type="submit"]').hidden = false;

    quiz.addEventListener('submit', (event) => {
        event.preventDefault();
        let correctCount = 0;

        for (const question of questions) {
            const correct = question.querySelector(':checked').hasAttribute('data-correct');
            const feedback = question.querySelector('.question-feedback');
            feedback.dataset.result = correct ? 'correct' : 'retry';
            feedback.querySelector('[data-question-result]').textContent = correct ? 'إجابة صحيحة' : 'راجع هذه الفكرة';
            feedback.hidden = false;
            correctCount += Number(correct);
        }

        summary.textContent = quiz.hasAttribute('data-topic-check')
            ? questions[0].querySelector('.question-feedback').textContent.trim()
            : `الإجابات الصحيحة: ${correctCount} من ${questions.length}.`;
    });

    quiz.addEventListener('change', (event) => {
        event.target.closest('.lesson-question').querySelector('.question-feedback').hidden = true;
        summary.textContent = '';
    });
}
