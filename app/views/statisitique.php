<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Interventions rentables</title>
</head>
<body>

<h1>Interventions les plus rentables par jour</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>Date</th>
        <th>Tracteur</th>
        <th>Chauffeur</th>
        <th>Parcelle</th>
        <th>Recette</th>
        <th>Gasoil</th>
        <th>Bénéfice</th>
    </tr>

    <?php foreach ($interventions as $ligne): ?>
    <tr>
        <td><?= htmlspecialchars($ligne['date_jour']) ?></td>
        <td><?= htmlspecialchars($ligne['immatriculation']) ?></td>
        <td><?= htmlspecialchars($ligne['chauffeur']) ?></td>
        <td><?= htmlspecialchars($ligne['parcelle']) ?></td>
        <td><?= $ligne['recette'] ?></td>
        <td><?= $ligne['gasoil'] ?></td>
        <td><?= $ligne['benefice'] ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>