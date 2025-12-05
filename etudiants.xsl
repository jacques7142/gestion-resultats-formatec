<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

  <xsl:template match="/">
    <html lang="fr">
      <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Détail Étudiant - Code 3</title>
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
          .note {
            font-weight: bold;
            font-size: 1.4em;
            color: #1e3c72;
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
            td { 
                text-align: right; 
                position: relative; 
                padding-left: 50%; 
            }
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

        <!-- HEADER IDENTIQUE À moyenne_db.php - SANS AUCUN LIEN -->
        <div class="header">
          <h1>Détail de l'étudiant</h1>
          <p>Code étudiant : 3</p>
        </div>

        <div class="container">
          <table>
            <thead>
              <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Filière</th>
                <th>Niveau</th>
                <th>UE</th>
                <th>DS1</th>
                <th>DS2</th>
                <th>TP</th>
                <th>Examen</th>
              </tr>
            </thead>
            <tbody>
              <xsl:for-each select="etudiants/etudiant[@code='3']">
                <tr>
                  <td data-label="Nom"><xsl:value-of select="nom"/></td>
                  <td data-label="Prénom"><xsl:value-of select="prenom"/></td>
                  <td data-label="Filière"><xsl:value-of select="filiere"/></td>
                  <td data-label="Niveau"><xsl:value-of select="niveau"/></td>
                  <td data-label="UE"><xsl:value-of select="ue/libelleUE"/></td>
                  <td class="note" data-label="DS1"><xsl:value-of select="ue/notes/DS1"/></td>
                  <td class="note" data-label="DS2"><xsl:value-of select="ue/notes/DS2"/></td>
                  <td class="note" data-label="TP"><xsl:value-of select="ue/notes/TP"/></td>
                  <td class="note" data-label="Examen"><xsl:value-of select="ue/notes/examen"/></td>
                </tr>
              </xsl:for-each>
            </tbody>
          </table>
        </div>

        <div class="footer">
          © 2025 FORMATEC - République Togolaise
        </div>

      </body>
    </html>
  </xsl:template>

</xsl:stylesheet>