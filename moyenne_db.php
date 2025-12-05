<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "school";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Création de la table si elle n'existe pas
$createTableSql = "
CREATE TABLE IF NOT EXISTS etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    filiere VARCHAR(50),
    niveau VARCHAR(10),
    libelleUE VARCHAR(100),
    DS1 DECIMAL(4,2) DEFAULT 0.00,
    DS2 DECIMAL(4,2) DEFAULT 0.00,
    TP DECIMAL(4,2) DEFAULT 0.00,
    examen DECIMAL(4,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$conn->query($createTableSql);

$sql = "SELECT nom, prenom, libelleUE, DS1, DS2, TP, examen FROM etudiants ORDER BY nom, prenom";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats des Étudiants</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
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

    <!-- AUCUN LIEN EN HAUT - JUSTE UN BEAU TITRE -->
    <div class="header">
        <h1>Suivi des validations par matière</h1>
        <p>(depuis la base de données)</p>
    </div>

    <div class="container">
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
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <?php 
                        $moyenne = ($row['DS1'] + $row['DS2'] + $row['TP'] + $row['examen']) / 4;
                        $statut = ($moyenne >= 10) ? 'Validée' : 'Non validée';
                        $class = ($moyenne >= 10) ? 'validee' : 'non-validee';
                        ?>
                        <tr>
                            <td data-label="Nom"><?= strtoupper(htmlspecialchars($row['nom'])) ?></td>
                            <td data-label="Prénom"><?= ucfirst(strtolower(htmlspecialchars($row['prenom']))) ?></td>
                            <td data-label="Matière"><?= htmlspecialchars($row['libelleUE']) ?></td>
                            <td class="moyenne" data-label="Moyenne"><?= number_format($moyenne, 2) ?></td>
                            <td class="<?= $class ?>" data-label="Statut"><?= $statut ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="padding: 50px; text-align: center; color: #999;">
                            Aucun résultat disponible pour le moment.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="footer">
        © 2025 FORMATEC - Tous droits réservés
    </div>

    <?php $conn->close(); ?>
</body>
</html>