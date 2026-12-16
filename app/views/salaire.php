<?php ob_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
Flight::set('flight.handle_errors', false);
 ?>

<h1>Gestion des salaires</h1>

<p style="color:red;">
    <?= htmlspecialchars($messageErreur ?? '') ?>
</p>

<hr>

<h2>1. Afficher les salaires journaliers</h2>

<form method="GET" action="/salaires">
    <label>Choisir une date :</label>

    <input
        type="date"
        name="date"
        value="<?= htmlspecialchars($date) ?>"
        required
    >

    <button type="submit">Afficher</button>
</form>

<br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Chauffeur</th>
        <th>Tracteur</th>
        <th>Recette journalière</th>
        <th>Recette minimum</th>
        <th>Pourcentage</th>
        <th>Salaire</th>
    </tr>

    <?php if (count($salaires) > 0): ?>

        <?php foreach ($salaires as $s): ?>
            <tr>
                <td>
                    <?= htmlspecialchars($s['prenom'] . ' ' . $s['nom']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($s['immatriculation']) ?>
                </td>

                <td>
                    <?= number_format($s['recette_journaliere'], 0, ',', ' ') ?> Ar
                </td>

                <td>
                    <?= number_format($s['recette_minimum'], 0, ',', ' ') ?> Ar
                </td>

                <td>
                    <?= htmlspecialchars($s['pourcentage_applique']) ?> %
                </td>

                <td>
                    <strong>
                        <?= number_format($s['montant_salaire'], 0, ',', ' ') ?> Ar
                    </strong>
                </td>
            </tr>
        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="6">Aucun salaire pour cette date.</td>
        </tr>

    <?php endif; ?>
</table>

<hr>

<h2>2. Modifier la recette minimum par tracteur</h2>

<?php foreach ($tracteurs as $t): ?>

    <form method="POST" action="/salaires/minimum"
          style="margin-bottom:15px;">

        <input
            type="hidden"
            name="tracteur_id"
            value="<?= $t['id'] ?>"
        >

        <label>
            <?= htmlspecialchars($t['immatriculation']) ?>
        </label>

        <input
            type="number"
            name="recette_minimum"
            min="1"
            step="0.01"
            value="<?= htmlspecialchars($t['recette_minimum']) ?>"
            required
        >

        <button type="submit">Modifier</button>
    </form>

<?php endforeach; ?>

<hr>

<h2>3. Modifier les pourcentages du salaire</h2>

<form method="POST" action="/salaires/pourcentages">

    <label>Taux inférieur (%) :</label>

    <input
        type="number"
        name="taux_bas"
        min="0.01"
        max="100"
        step="0.01"
        value="<?= htmlspecialchars($taux['taux_bas']) ?>"
        required
    >

    <br><br>

    <label>Taux supérieur (%) :</label>

    <input
        type="number"
        name="taux_haut"
        min="0.01"
        max="100"
        step="0.01"
        value="<?= htmlspecialchars($taux['taux_haut']) ?>"
        required
    >

    <br><br>

    <label>Date d'effet :</label>

    <input
        type="date"
        name="date_effet"
        value="<?= htmlspecialchars($date) ?>"
        required
    >

    <br><br>

    <button type="submit">Enregistrer les nouveaux taux</button>

</form>

<br>

<a href="/liste">Retour à la liste des interventions</a>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>