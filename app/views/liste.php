
<?php ob_start(); ?>

<h1>Liste des activités par jour</h1>

<form method="GET" action="/liste">
    <label>Date :</label>
    <input type="date" name="date"
           value="<?= htmlspecialchars($date) ?>">
    <button type="submit">Afficher</button>
</form>

<hr>

<h2>Activités du <?= htmlspecialchars($date) ?></h2>

<?php if (count($activites) > 0): ?>

<table border="1" cellpadding="8">
    <tr>
        <th>Tracteur</th>
        <th>Chauffeur</th>
        <th>Hectares travaillés</th>
        <th>Recette</th>
        <th>Gasoil</th>
        <th>Bénéfice tracteur</th>
    </tr>

    <?php foreach ($activites as $a): ?>
    <tr>
        <td><?= htmlspecialchars((string)$a['tracteur_id']) ?></td>
        <td><?= htmlspecialchars((string)$a['chauffeur_id']) ?></td>
        <td><?= htmlspecialchars((string)$a['hectares']) ?></td>
        <td><?= htmlspecialchars((string)$a['recette']) ?></td>
        <td><?= htmlspecialchars((string)$a['gasoil']) ?></td>
        <td><?= htmlspecialchars((string)$a['benefice_tracteur']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>
    Bénéfice total du jour :
    <?= htmlspecialchars((string)$activites[0]['benefice_jour']) ?>
</h3>

<?php else: ?>

<p>Aucune activité trouvée pour cette date.</p>

<?php endif; ?>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>
