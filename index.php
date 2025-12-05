<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Étudiants - LP3 Info 2025</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        .container {
            max-width: 1000px;
            margin: 40px auto;
            text-align: center;
        }
        h1 {
            color: white;
            font-size: 3.5rem;
            margin-bottom: 10px;
            text-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        p {
            color: #e0e0ff;
            font-size: 1.3rem;
            margin-bottom: 50px;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            padding: 20px;
        }
        .card {
            background: white;
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }
        .card h2 {
            color: #667eea;
            margin-top: 0;
            font-size: 1.8rem;
        }
        .card a {
            display: block;
            margin-top: 20px;
            padding: 15px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.2rem;
            transition: background 0.3s;
        }
        .card a:hover {
            background: #764ba2;
        }
        footer {
            margin-top: 80px;
            color: #ccc;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gestion des Étudiants</h1>
        <p>LP3 Informatique - 2025</p>

        <div class="cards">
            <div class="card">
                <h2>Liste complète (PHP + XML)</h2>
                <a href="list_etudiants.php">Voir la liste →</a>
            </div>

            <div class="card">
                <h2>Fiche détaillée (XML + XSL)</h2>
                <a href="etudiants.xml">Ouvrir le fichier XML →</a>
            </div>

            <div class="card">
                <h2>Moyennes & Validation (XML)</h2>
                <a href="moyenne.php">Voir les moyennes →</a>
            </div>

            <div class="card">
                <h2>Moyennes depuis MySQL</h2>
                <a href="moyenne_db.php">Version base de données →</a>
            </div>
        </div>

        <footer>
            &copy; 2025 – Jacques AGNALA – Tous droits réservés
        </footer>
    </div>
</body>
</html>