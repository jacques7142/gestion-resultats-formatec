<?php
$xmlFile = 'etudiants.xml';
$etudiants = file_exists($xmlFile) ? simplexml_load_file($xmlFile) : null;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi des validations - Résultats XML</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
            color: #fff;
        }
        .header {
            text-align: center;
            padding: 40px 20px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 2.8em;
            margin: 15px 0;
            text-shadow: 0 4px 10px rgba(0,0,0,0.4);
        }
        .header p {
            font-size: 1.3em;
            opacity: 0.9;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px;
        }
        table {
            width: 100%;
            background: white;
            color: #333;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            margin-top: 20px;
        }
        th {
            background: #1e3c72;
            color: white;
            padding: 20px;
            font-size: 1.1em;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        td {
            padding: 18px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        tr:hover {
            background: #f0f7ff;
            transform: translateY(-2px);
            transition: all 0.3s;
        }
        .moyenne {
            font-weight: bold;
            font-size: 1.3em;
            color: #1e3c72;
        }
        .validee {
            background: #d4edda;
            color: #155724;
            font-weight: bold;
            border-radius: 10px;
            padding: 8px 15px;
        }
        .non-validee {
            background: #f8d7da;
            color: #721c24;
            font-weight: bold;
            border-radius: 10px;
            padding: 8px 15px;
        }
        .error {
            padding: 60px 20px;
            text-align: center;
            color: #ff6b6b;
            font-size: 1.4em;
        }
        .footer {
            text-align: center;
            padding: 40px;
            opacity: 0.8;
            font-size: 0.9em;
        }
        @media (max-width: 768px) {
            .header h1 { font-size: 2em; }
            table, thead, tbody, th, td, tr { display: block; }
            thead tr { display: none; }
            tr { margin: 15px 0; border-radius: 15px; overflow: hidden; }
            td { text-align: right; position: relative; padding-left: 50%; }
            td:before { 
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                font-weight: bold;
                text-align: left;
                color: #1e3c72;
            }
        }
    </style>
</head>
<body>

    <!-- EN-TÊTE PROPRE SANS AUCUN LIEN -->
    <div class="header">
        <h1>Suivi des validations par matière</h1>
        <p>(depuis le fichier XML)</p>
    </div>

    <div class="container">
        <?php if ($etudiants): ?>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Matière (UE)</th>
                        <th>Moyenne</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($etudiants->etudiant as $etudiant): ?>
                        <?php 
                        $notes = $etudiant->ue->notes;
                        $moyenne = ($notes->DS1 + $notes->DS2 + $notes->TP + $notes->examen) / 4;
                        $statut = ($moyenne >= 10) ? 'Validée' : 'Non validée';
                        $class = ($moyenne >= 10) ? 'validee' : 'non-validee';
                        ?>
                        <tr>
                            <td data-label="Nom"><?= strtoupper(htmlspecialchars($etudiant->nom)) ?></td>
                            <td data-label="Prénom"><?= ucfirst(strtolower(htmlspecialchars($etudiant->prenom))) ?></td>
                            <td data-label="Matière"><?= htmlspecialchars($etudiant->ue->libelleUE) ?></td>
                            <td class="moyenne" data-label="Moyenne"><?= number_format($moyenne, 2) ?></td>
                            <td class="<?= $class ?>" data-label="Statut"><?= $statut ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="error">
                Erreur : Le fichier <strong>etudiants.xml</strong> est introuvable ou corrompu.
            </div>
        <?php endif; ?>
    </div>

    <div class="footer">
        © 2025 FORMATEC - République Togolaise | Système de Gestion des Résultats
    </div>

</body>
</html>