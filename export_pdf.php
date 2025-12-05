<?php
require_once 'vendor/autoload.php'; // Composer

use Dompdf\Dompdf;
use Dompdf\Options;

// Config DomPDF
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);

// Charger les données (depuis ton fichier XML)
$xmlFile = 'etudiants.xml';
$etudiants = file_exists($xmlFile) ? simplexml_load_file($xmlFile) : null;

if (!$etudiants) {
    die("Fichier XML introuvable");
}

ob_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats des Étudiants - PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            background: white;
            color: #333;
            margin: 40px;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 4px solid #1e3c72;
        }
        .header h1 {
            color: #1e3c72;
            font-size: 2.5em;
            margin: 10px 0;
        }
        .header p {
            font-size: 1.3em;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        th {
            background: #1e3c72;
            color: white;
            padding: 18px;
            text-align: center;
            font-weight: bold;
        }
        td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f8f9ff;
        }
        tr:hover {
            background-color: #f0f7ff;
        }
        .moyenne {
            font-weight: bold;
            font-size: 1.3em;
            color: #1e3c72;
        }
        .validee {
            background: #d4edda !important;
            color: #155724;
            font-weight: bold;
        }
        .non-validee {
            background: #f8d7da !important;
            color: #721c24;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 60px;
            padding-top: 20px;
            border-top: 2px solid #1e3c72;
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Suivi des validations par matière</h1>
        <p>Année scolaire 2025-2026 • FORMATEC Togo</p>
        <p>Généré le <?= date('d/m/Y à H:i') ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Filière</th>
                <th>Niveau</th>
                <th>Matière</th>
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
                    <td><?= strtoupper($etudiant->nom) ?></td>
                    <td><?= ucfirst(strtolower($etudiant->prenom)) ?></td>
                    <td><?= $etudiant->filiere ?></td>
                    <td><?= $etudiant->niveau ?></td>
                    <td><?= $etudiant->ue->libelleUE ?></td>
                    <td class="moyenne"><?= number_format($moyenne, 2) ?></td>
                    <td class="<?= $class ?>"><?= $statut ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        Document généré automatiquement par le système de gestion des résultats<br>
        © 2025 FORMATEC - République Togolaise
    </div>

</body>
</html>
<?php
$html = ob_get_clean();

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Téléchargement direct
$dompdf->stream("resultats_etudiants_" . date('Y-m-d') . ".pdf", [
    "Attachment" => true
]);