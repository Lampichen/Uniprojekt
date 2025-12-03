<?php
// --- Konfiguration: Fragen aus Datei laden ---
$questions = [];
$filename = 'fragen.txt';

if (file_exists($filename)) {
    // Datei Zeile für Zeile einlesen
    $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        // Zeile am Trennzeichen "|" aufspalten
        $parts = explode('|', $line);

        // Prüfen, ob wir 3 Teile haben (Frage, Gewichtung, Thema)
        if (count($parts) >= 2) {
            $questions[] = [
                'text' => trim($parts[0]),
                'weight' => floatval(trim($parts[1])),
                'topic' => isset($parts[2]) ? trim($parts[2]) : 'Allgemein' // Optionales Thema
            ];
        }
    }
} else {
    // Fallback, falls Datei fehlt
    $questions[] = ['text' => 'Fehler: fragen.txt nicht gefunden.', 'weight' => 0, 'topic' => 'Error'];
}

// JSON für JavaScript verfügbar machen
$questionsJson = json_encode($questions);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Finanz-Check – Onboarding Buddy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>
        <img src="https://upload.wikimedia.org/wikipedia/commons/0/0b/Coat_of_arms_of_Brandenburg.svg" alt="Logo Brandenburg" class="logo" />
        Onboarding Buddy
    </h1>
    <nav>
        <a href="index.php">Start</a>
        <a href="quiz.php">Finanz-Guide</a>
        <a href="dokumente.php">Tutorials</a>
        <a href="#">Über uns</a>
    </nav>
</header>

<div class="quiz-container">

    <!-- Quiz Bereich -->
    <div id="quiz-interface" class="quiz-card">
        <span class="question-count">
            Frage <span id="current-q">1</span> von <span id="total-q">5</span>
            <span id="topic-badge" style="background:var(--beige); padding:2px 8px; border-radius:4px; margin-left:10px; font-weight:bold; color:var(--gruen);">Thema</span>
        </span>
        
        <h2 id="question-text" class="quiz-question">Lade Frage...</h2>

        <div class="options-grid">
            <button class="option-btn btn-pp" onclick="answer(2)">++</button>
            <button class="option-btn btn-p" onclick="answer(1)">+</button>
            <button class="option-btn btn-m" onclick="answer(-1)">-</button>
            <button class="option-btn btn-mm" onclick="answer(-2)">--</button>
        </div>

        <div class="balance-container">
            <div class="balance-labels">
                <span>Förderung / BAföG</span>
                <span>Eigenfinanzierung</span>
            </div>
            <div class="balance-bar-bg">
                <div class="balance-center-line"></div>
                <div id="balance-marker" class="balance-marker"></div>
            </div>
            <p style="margin-top: 1rem; font-size: 0.9rem; color: #666;">
                Dein Trend live
            </p>
        </div>
    </div>

    <!-- Ergebnis Bereich (Initial ausgeblendet) -->
    <div id="result-interface" class="quiz-card result-box">
        <h2 class="quiz-question">Dein Ergebnis</h2>
        <div style="font-size: 4rem; margin-bottom: 1rem;">⚖️</div>
        <p id="result-text" style="font-size: 1.2rem; color: #374151; margin-bottom: 2rem;">
            Auswertung wird berechnet...
        </p>
        <a href="dokumente.php" class="btn">Passende Dokumente ansehen</a>
        <button onclick="location.reload()" class="btn secondary">Neu starten</button>
    </div>

</div>

<footer>
    © 2025 Onboarding Buddy · Finanz-Guide
</footer>

<script>
    // Daten von PHP übernehmen
    const questions = <?php echo $questionsJson; ?>;

    let currentQuestionIndex = 0;
    let score = 0; // Start bei 0 (Neutral)

    // Maximale theoretische Punktzahl berechnen (für die Skalierung des Balkens)
    // Wir nehmen an, man klickt immer ++ (Wert 2) bei allen Fragen
    const maxPossibleScore = questions.reduce((acc, q) => acc + (2 * q.weight), 0);

    const qTextEl = document.getElementById('question-text');
    const currentQEl = document.getElementById('current-q');
    const totalQEl = document.getElementById('total-q');
    const topicBadgeEl = document.getElementById('topic-badge'); // NEU
    const markerEl = document.getElementById('balance-marker');
    
    // Initialisierung
    totalQEl.innerText = questions.length;
    loadQuestion();

    function loadQuestion() {
        if (currentQuestionIndex >= questions.length) {
            showResult();
            return;
        }
        
        const q = questions[currentQuestionIndex];
        qTextEl.innerText = q.text;
        currentQEl.innerText = currentQuestionIndex + 1;
        
        // Thema anzeigen (oder verstecken wenn leer/Allgemein)
        if (q.topic && q.topic !== 'Allgemein') {
            topicBadgeEl.style.display = 'inline-block';
            topicBadgeEl.innerText = q.topic;
        } else {
            topicBadgeEl.style.display = 'none';
        }
    }

    function answer(value) {
        const q = questions[currentQuestionIndex];

        // Berechnung: Antwortwert (-2 bis 2) * Gewichtung der Frage
        // Beispiel: Antwort "++" (2) bei Gewichtung 1.5 = +3 Punkte für "Rechts"
        const points = value * q.weight;
        score += points;

        updateGraphic();

        currentQuestionIndex++;
        // Kurze Verzögerung für besseres UX
        setTimeout(loadQuestion, 250);
    }

    function updateGraphic() {
        // Wir normalisieren den Score auf eine Prozentzahl von 0 bis 100.
        // 0 Punkte = 50% (Mitte)
        // Max Punkte = 100% (Rechts)
        // Min Punkte (-Max) = 0% (Links)

        // Bereich ist also von -maxPossibleScore bis +maxPossibleScore
        // Prozent = ((Score + Max) / (2 * Max)) * 100

        let percent = ((score + maxPossibleScore) / (2 * maxPossibleScore)) * 100;

        // Begrenzung auf 5-95% damit der Marker nicht rausfällt
        if (percent < 2) percent = 2;
        if (percent > 98) percent = 98;

        markerEl.style.left = percent + '%';
    }

    function showResult() {
        document.getElementById('quiz-interface').style.display = 'none';
        document.getElementById('result-interface').style.display = 'block';

        const resultTextEl = document.getElementById('result-text');

        if (score > 5) {
            resultTextEl.innerText = "Es sieht so aus, als könntest du dein Studium gut durch Eigenmittel oder Arbeit finanzieren. Schau dir trotzdem Stipendien an!";
        } else if (score < -5) {
            resultTextEl.innerText = "Wir empfehlen dir dringend, BAföG zu beantragen und dich über Studienkredite zu informieren. Die Dokumente-Seite hilft dir dabei.";
        } else {
            resultTextEl.innerText = "Deine Situation ist ausgeglichen. Ein Mix aus BAföG-Teilförderung und Minijob könnte ideal für dich sein.";
        }
    }
</script>

</body>
</html>