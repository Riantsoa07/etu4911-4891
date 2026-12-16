
<?php ob_start(); ?>

<h1>Liste</h1>

<form method="GET" action="/liste">
    <label>Date :</label>
    <input type="date" name="date"
           value="<?= htmlspecialchars($date) ?>">
    <button type="submit">Afficher</button>
</form>

<hr>
<p>
    <a href="/salaires">Gérer les salaires des chauffeurs</a>
</p>
<h2>Liste du <?= htmlspecialchars($date) ?></h2>

<?php if (count($activites) > 0): ?>

<table border="1" cellpadding="8">
    <tr>
        <th>Tracteur</th>
        <th>Chauffeur</th>
        <th>Hectares travaillés</th>
        <th>Montant recette</th>
        <th>Montant gasoil</th>
    </tr>

    <?php foreach ($activites as $a): ?>
    <tr>
        <td><?= htmlspecialchars($a['tracteur']) ?></td>
        <td><?= htmlspecialchars($a['nom_chauffeur'] . ' ' . $a['prenom_chauffeur']) ?></td>
        <td><?= htmlspecialchars((string)$a['hectares']) ?></td>
        <td><?= htmlspecialchars((string)$a['recette']) ?></td>
        <td><?= htmlspecialchars((string)$a['gasoil']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php else: ?>
<p>Aucune activité trouvée pour cette date.</p>
<?php endif; ?>

<hr>

<h2>Total du bénéfice par tracteur</h2>

<?php if (count($benefices) > 0): ?>
<table border="1" cellpadding="8">
    <tr>
        <th>Tracteur</th>
        <th>Total recette</th>
        <th>Total gasoil</th>
        <th>Bénéfice</th>
    </tr>

    <?php foreach ($benefices as $b): ?>
    <tr>
        <td><?= htmlspecialchars($b['tracteur']) ?></td>
        <td><?= htmlspecialchars((string)$b['total_recette']) ?></td>
        <td><?= htmlspecialchars((string)$b['total_gasoil']) ?></td>
        <td><?= htmlspecialchars((string)$b['benefice']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>

<hr>

<h2>Total du montant bénéfice par jour</h2>

<?php if (count($beneficesJour) > 0): ?>
<table border="1" cellpadding="8">
    <tr>
        <th>Jour</th>
        <th>Total recette</th>
        <th>Total gasoil</th>
        <th>Bénéfice</th>
    </tr>

    <?php foreach ($beneficesJour as $b): ?>
    <tr>
        <td><?= htmlspecialchars($b['jour']) ?></td>
        <td><?= htmlspecialchars((string)$b['total_recette']) ?></td>
        <td><?= htmlspecialchars((string)$b['total_gasoil']) ?></td>
        <td><?= htmlspecialchars((string)$b['benefice']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php else: ?>
<p>Aucun bénéfice trouvé.</p>
<?php endif; ?>

<hr>

<h2>Tracteurs disponibles</h2>

<p>
    Date choisie :
    <strong><?= htmlspecialchars($date) ?></strong>
</p>

<?php if (count($tracteursDisponibles) > 0): ?>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Immatriculation</th>
        <th>Modèle</th>
    </tr>

    <?php foreach ($tracteursDisponibles as $t): ?>
    <tr>
        <td><?= htmlspecialchars((string)$t['id']) ?></td>
        <td><?= htmlspecialchars($t['immatriculation']) ?></td>
        <td><?= htmlspecialchars($t['modele']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php else: ?>
<p>Aucun tracteur disponible à cette date.</p>
<?php endif; ?>

<hr>

<h2>Taux de pannes par mois et par tracteur</h2>

<p>Base de calcul : 22 jours de travail par mois.</p>

<?php if (count($tauxPannes) > 0): ?>

<table border="1" cellpadding="8">
    <tr>
        <th>Tracteur</th>
        <th>Mois</th>
        <th>Nombre de jours en panne</th>
        <th>Taux de panne (%)</th>
    </tr>

    <?php foreach ($tauxPannes as $p): ?>
    <tr>
        <td><?= htmlspecialchars($p['tracteur']) ?></td>
        <td><?= htmlspecialchars($p['mois']) ?></td>
        <td><?= htmlspecialchars((string)$p['nombre_jours_panne']) ?></td>
        <td><?= htmlspecialchars((string)$p['taux_panne']) ?> %</td>
    </tr>
    <?php endforeach; ?>
</table>

<?php else: ?>

<p>Aucune panne enregistrée.</p>

<?php endif; ?>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>