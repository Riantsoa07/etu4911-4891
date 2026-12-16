<?php ob_start(); ?>
<h1>Modifier un étudiant</h1>
<?php if (!empty($error)): ?>
    <p style="color:red"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form action="/etudiant/<?= $e['id'] ?>/modifier" method="POST">
    <p>Nom: <input type="text" name="nom" value="<?= htmlspecialchars($e['nom']) ?>"required></p>
    <p>Prenom: <input type="text" name="prenom" value="<?= htmlspecialchars($e['prenom']) ?>"required></p>
    <p>Email: <input type="email" name="email" value="<?= htmlspecialchars($e['email']) ?>"required></p>
    <p>Promo: <input type="text" name="promo" value="<?= htmlspecialchars($e['promo']) ?>"required></p>
    <p>
        <input type="submit" value="OK">
        <a href="/etudiant/<?= $e['id'] ?>">Annuler</a>
    </p>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>