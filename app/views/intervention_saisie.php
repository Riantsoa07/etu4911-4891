<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Saisie intervention</title>
</head>
<body>

    <h1>Formulaire de saisie d'une intervention</h1>

    <?php if (!empty($message)): ?>
        <p>
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="/intervention/ajouter">

        <p>
            <label>Tracteur :</label>

            <select name="tracteur_id" required>
                <option value="">Choisir un tracteur</option>

                <?php foreach ($tracteurs as $tracteur): ?>
                    <option value="<?= $tracteur['id'] ?>">
                        <?= htmlspecialchars($tracteur['immatriculation']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Chauffeur :</label>

            <select name="chauffeur_id" required>
                <option value="">Choisir un chauffeur</option>

                <?php foreach ($chauffeurs as $chauffeur): ?>
                    <option value="<?= $chauffeur['id'] ?>">
                        <?= htmlspecialchars($chauffeur['nom'] . ' ' . $chauffeur['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Parcelle :</label>

            <select name="parcelle_id" required>
                <option value="">Choisir une parcelle</option>

                <?php foreach ($parcelles as $parcelle): ?>
                    <option value="<?= $parcelle['id'] ?>">
                        <?= htmlspecialchars($parcelle['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Date et heure de début :</label>
            <input type="datetime-local" name="date_heure_debut" required>
        </p>

        <p>
            <label>Date et heure de fin :</label>
            <input type="datetime-local" name="date_heure_fin" required>
        </p>

        <p>
            <label>Recette :</label>
            <input type="number" name="recette" min="0" step="0.01" required>
        </p>

        <p>
            <label>Gasoil :</label>
            <input type="number" name="gasoil" min="0" step="0.01" required>
        </p>

        <button type="submit">Enregistrer</button>

    </form>

    <hr>

    <a href="/liste">Voir la liste des interventions</a>

    <br><br>

    <a href="/salaires">Voir les salaires</a>

</body>
</html>