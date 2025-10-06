document.addEventListener("DOMContentLoaded", () => {
    const questionEl = document.getElementById("question");
    const optionsEl = document.getElementById("options");
    const feedbackEl = document.getElementById("feedback");
    const scoreEl = document.getElementById("score");

    function loadQuestion() {
        fetch('backend/quiz_handler.php', { method: 'POST' })
        .then(res => res.json())
        .then(data => {
            if (data.finished) {
                questionEl.innerHTML = `Quiz ferdig! Du fikk ${data.score} av ${data.total}`;
                optionsEl.innerHTML = "";
                feedbackEl.innerHTML = "";
            } else {
                questionEl.innerHTML = data.question;
                optionsEl.innerHTML = "";
                for (let i = 1; i <= 4; i++) {
                    const btn = document.createElement('button');
                    btn.textContent = data.options[i];
                    btn.dataset.answer = i;
                    btn.addEventListener('click', submitAnswer);
                    optionsEl.appendChild(btn);
                }
                feedbackEl.innerHTML = "";
            }
        })
        .catch(err => {
            questionEl.innerHTML = "Feil ved henting av spørsmål.";
            console.error(err);
        });
    }

    function submitAnswer(e) {
        const answer = e.target.dataset.answer;
        fetch('backend/quiz_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'answer=' + encodeURIComponent(answer)
        })
        .then(res => res.json())
        .then(data => {
            feedbackEl.innerHTML = data.feedback;
            scoreEl.innerHTML = "Poengsum: " + data.score;
            setTimeout(loadQuestion, 1200);
        })
        .catch(err => {
            feedbackEl.innerHTML = "Feil ved innsending av svar.";
            console.error(err);
        });
    }

    loadQuestion();
});
