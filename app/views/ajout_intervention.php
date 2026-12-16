<?php ob_start(); ?>
<h1>Ajouter un étudiant</h1>

<?php if (!empty($error)): ?>
    <p style="color:red"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form action="/etudiant/ajouter" method="POST">
    <p>Nom: <input type="text" name="nom" required></p>
    <p>Prenom: <input type="text" name="prenom" required></p>
    <p>Email: <input type="email" name="email" required></p>
    <p>Promo: <input type="text" name="promo" required></p>
    <p>
        <input type="submit" value="OK">
        <a href="/">Annuler</a>
    </p>
    </form>
<?php $content = ob_get_clean();
include __DIR__ . '/layout.php';
?>
