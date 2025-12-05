<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Étudiants</title>
    <style>
        body {font-family: Arial, sans-serif; background:#f4f7f6; margin:0; padding:20px; color:#333;}
        .nav {display:flex; justify-content:space-between; align-items:center; background:white; padding:20px 40px; box-shadow:0 4px 15px rgba(0,0,0,0.1); margin-bottom:30px; border-radius:12px;}
        .nav img {height:90px; border-radius:12px; border:4px solid #28a745;}
        .nav a {margin:0 20px; color:#495057; text-decoration:none; font-weight:600; font-size:1.1em;}
        .nav a:hover {color:#007bff; text-decoration:underline;}
        table {width:100%; border-collapse:collapse; background:gray; box-shadow:0 5px 20px rgba(58, 179, 128, 0.1); border-radius:12px; overflow:hidden;}
        th {background:#343a40; color:white; padding:18px;}
        td {padding:14px; text-align:center;}
        tr:nth-child(even) {background:#f8f9fa;}
        tr:hover {background:#d4edda; transition:0.3s;}
        h2 {text-align:center; color:#212529; margin:30px 0; font-size:2em;}
    </style>
</head>
<body>

<div class="nav">
    <div>
        <!-- CE CHEMIN EST BON MAINTENANT -->
        <img src="assets/logo.png" alt="logo">
    </div>
    <!--<div>
        <a href="list_etudiants.php">Liste étudiants</a>
        <a href="#">Étudiant n°3</a>
        <a href="moyenne.php">Moyenne</a>
        <a href="moyenne_db.php">Moyenne DB</a>
    </div> -->
</div>

<h2>Liste des Étudiants</h2>

<table>
    <thead>
        <tr>
            <th>Code</th><th>Nom</th><th>Prénom</th><th>Filière</th><th>Niveau</th>
            <th>Libellé UE</th><th>DS1</th><th>DS2</th><th>TP</th><th>Examen</th>
        </tr>
    </thead>
    <tbody>
<?php
if (file_exists('etudiants.xml')) {
    $xml = simplexml_load_file('etudiants.xml');
    foreach ($xml->etudiant as $e) {
        echo "<tr>
            <td>{$e['code']}</td>
            <td>{$e->nom}</td>
            <td>{$e->prenom}</td>
            <td>{$e->filiere}</td>
            <td>{$e->niveau}</td>
            <td>{$e->ue->libelleUE}</td>
            <td>{$e->ue->notes->DS1}</td>
            <td>{$e->ue->notes->DS2}</td>
            <td>{$e->ue->notes->TP}</td>
            <td>{$e->ue->notes->examen}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='10' style='color:red;'>Fichier etudiants.xml manquant dans le dossier jacques !</td></tr>";
}
?>
    </tbody>
</table>

</body>
</html>