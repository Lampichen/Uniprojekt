<?php
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Dokumente & Tutorials – Onboarding Buddy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <!--
    <style>
        :root {
            --gruen: #0d3b36;
            --beige: #f7f4ef;
            --gold: #d6b56f;
            --text: #2a2a2a;
            --hell: #ffffff;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--beige);
            color: var(--text);
            line-height: 1.6;
        }

        header {
            background-color: var(--gruen);
            color: white;
            padding: 1.5rem 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 600;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-left: 1.5rem;
            font-weight: 500;
        }
        nav a:hover { opacity: 0.8; }

        main {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .search-bar {
            display: flex;
            gap: 1rem;
            background-color: var(--hell);
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            align-items: center;
        }
        .search-bar input {
            flex: 1;
            border: none;
            font-size: 1rem;
            background: none;
            color: var(--text);
        }
        .search-bar input:focus { outline: none; }
        .search-bar button {
            background-color: var(--gold);
            color: var(--gruen);
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 0.6rem;
            font-weight: 600;
            cursor: pointer;
        }

        .filters {
            margin-top: 1.5rem;
            display: flex;
            gap: 0.8rem;
            flex-wrap: wrap;
        }
        .filters button {
            background-color: var(--hell);
            color: var(--gruen);
            border: 1px solid var(--gold);
            border-radius: 999px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        .filters button:hover {
            background-color: var(--gold);
            color: var(--gruen);
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 2.5rem;
        }

        .card {
            background-color: var(--hell);
            border-radius: 1rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }
        .thumb {
            background-color: var(--beige);
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--gruen);
        }
        .card-body {
            padding: 1.2rem;
        }
        .card-body h3 {
            font-family: 'Playfair Display', serif;
            color: var(--gruen);
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }
        .card-body p {
            color: #555;
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }
        .cta {
            display: inline-block;
            background-color: var(--gold);
            color: var(--gruen);
            padding: 0.6rem 1rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
        }
        .cta:hover {
            background-color: #e7c27d;
        }

        footer {
            background-color: var(--gruen);
            color: white;
            text-align: center;
            padding: 1.5rem;
            margin-top: 4rem;
            font-size: 0.9rem;
        }

        @media (max-width: 700px) {
            header { flex-direction: column; gap: 1rem; }
            .filters { justify-content: center; }
        }
    </style>
    -->
</head>
<body>

<header>
    <h1>Onboarding Buddy</h1>
    <nav>
        <a href="index.php">Start</a>
        <a href="finanzen.html">Finanz-Guide</a>
        <a href="#">Kontakt</a>
    </nav>
</header>

<main>
    <h2 style="font-family:'Playfair Display',serif;color:var(--gruen);font-size:2rem;margin-bottom:1rem;">
        📚 Dokumente & Tutorials
    </h2>
    <p style="color:#444;margin-bottom:2rem;">
        Hier findest du alle wichtigen Anleitungen, Formulare und Erklärvideos für deinen Studienstart – visuell aufbereitet und leicht verständlich.
    </p>

    <div class="search-bar">
        <input type="text" placeholder="🔍 Suche nach Dokumenten, z. B. 'Krankenkasse'" />
        <button>Suchen</button>
    </div>

    <div class="filters">
        <button>Formulare</button>
        <button>Anleitungen</button>
        <button>Videos</button>
        <button>Checklisten</button>
    </div>

    <section class="cards">
        <article class="card">
            <div class="thumb">📄</div>
            <div class="card-body">
                <h3>Krankenkassen-Nachweis</h3>
                <p>Kurze Anleitung, wo du den Nachweis findest und wie du ihn hochlädst.</p>
                <a href="#" class="cta">Ansehen</a>
            </div>
        </article>

        <article class="card">
            <div class="thumb">🎥</div>
            <div class="card-body">
                <h3>BAföG – Schritt für Schritt</h3>
                <p>Video-Tutorial mit visueller Erklärung der wichtigsten Formulare.</p>
                <a href="#" class="cta">Video ansehen</a>
            </div>
        </article>

        <article class="card">
            <div class="thumb">📘</div>
            <div class="card-body">
                <h3>Wohnheimantrag</h3>
                <p>Formular-Vorlage und Beispiel-Ausfüllhilfe für den Antrag.</p>
                <a href="#" class="cta">Download</a>
            </div>
        </article>

        <article class="card">
            <div class="thumb">🗂️</div>
            <div class="card-body">
                <h3>Checkliste Immatrikulation</h3>
                <p>Alle Dokumente, die du zur Einschreibung benötigst – kompakt erklärt.</p>
                <a href="#" class="cta">Download</a>
            </div>
        </article>

        <article class="card">
            <div class="thumb">💡</div>
            <div class="card-body">
                <h3>Stipendien leicht erklärt</h3>
                <p>Inspiration & Bewerbungstipps mit visuellen Beispielen.</p>
                <a href="#" class="cta">Video ansehen</a>
            </div>
        </article>

        <article class="card">
            <div class="thumb">📥</div>
            <div class="card-body">
                <h3>Semesterbeitrag überweisen</h3>
                <p>Grafisch erklärte Anleitung mit Beispielüberweisung.</p>
                <a href="#" class="cta">Ansehen</a>
            </div>
        </article>
    </section>
</main>

<footer>
    © 2025 Onboarding Buddy · Dokumente & Tutorials
</footer>

</body>
</html>

