# Guide de collaboration Git & GitHub Desktop (Travail en binôme)

Ce guide résume toutes les étapes pour initialiser un projet, créer une branche de travail (`dev`) avant la branche officielle (`main`), inviter une collaboratrice et travailler à deux sans conflit.

---

## Architecture des branches
* **`main`** : Branche officielle contenant uniquement la version propre, testée et prête à être rendue. **On ne code jamais directement dessus.**
* **`dev`** : Branche de travail commune (« avant `main` »). C'est ici que l'on code, teste et assemble les parties du devoir au quotidien.

---

## Phase 1 : Mise en place initiale (À faire par la créatrice du projet)

### 1. Initialiser le dépôt local et publier `main`
1. Ouvrir **GitHub Desktop**.
2. Aller dans **File** > **Add local repository...** et sélectionner le dossier du devoir.
3. Cliquer sur le lien bleu **create a repository** si le dossier n'est pas encore un dépôt Git.
4. Remplir le nom du projet, laisser le chemin local tel quel, et cliquer sur **Create repository**.
5. Cliquer sur le bouton bleu **Publish repository** en haut.
6. Cocher **Keep this code private** (pour garder le devoir privé), puis valider avec **Publish repository**.

### 2. Créer et publier la branche `dev`
1. Dans GitHub Desktop, cliquer en haut sur **Current branch** (`main`).
2. Cliquer sur **New branch**, taper **`dev`**, puis cliquer sur **Create branch**.
3. Cliquer sur le bouton bleu **Publish branch** tout en haut pour envoyer `dev` sur GitHub.

### 3. Inviter la collaboratrice sur GitHub.com
1. Aller sur la page du dépôt sur **GitHub.com** (`Kanto007-Andria/my-project`).
2. Cliquer sur l'onglet **Settings** (en haut à droite de la barre du projet, après *Insights*).
3. Dans le menu de gauche, cliquer sur **Collaborators** (sous *Access*).
4. Cliquer sur **Add people**, entrer le pseudo GitHub ou l'e-mail de la binôme et valider.
5. *(Astuce)* Copier le lien d'invitation via l'icône à droite de *Pending Invite* pour lui envoyer directement.

---

## Phase 2 : Rejoindre le projet (À faire par la collaboratrice)

### 1. Accepter l'invitation
1. Ouvrir le lien d'invitation (ou la cloche de notifications en haut à droite sur **GitHub.com**).
2. Cliquer sur le bouton vert **Accept invitation**.

### 2. Cloner le projet dans un dossier vide
1. Ouvrir **GitHub Desktop** et aller dans **File** > **Clone repository...**
2. Sélectionner **`Kanto007-Andria/my-project`** dans la liste.
3. Dans *Local path*, choisir un dossier parent (ex. `htdocs` ou `Documents`) afin que GitHub Desktop crée un nouveau dossier vide `my-project` *(ne pas cloner dans un dossier contenant déjà des fichiers)*.
4. Cliquer sur **Clone**.
5. **Étape obligatoire :** En haut de GitHub Desktop, cliquer sur **Current branch** (`main`) et basculer sur **`dev`**.

---

## Phase 3 : Routine quotidienne de travail à deux (Pour vous deux)

> **Règle d'or :** Toujours vérifier en haut de GitHub Desktop que `Current branch` indique **`dev`**, et se répartir les fichiers à l'avance pour éviter les conflits.

### 1. Avant de commencer à coder
1. Ouvrir GitHub Desktop sur la branche **`dev`**.
2. Cliquer sur **Fetch origin** puis **Pull origin** en haut pour récupérer les dernières modifications de l'autre.

### 2. Après avoir avancé sur sa partie
1. Enregistrer les fichiers modifiés dans l'éditeur de code (VS Code, etc.).
2. Ouvrir GitHub Desktop (les fichiers modifiés apparaissent à gauche).
3. En bas à gauche, dans **Summary (required)**, écrire un court message décrivant la modification (ex. `Ajout de la page accueil`).
4. Cliquer sur le bouton bleu **Commit to dev**.
5. Cliquer sur le bouton bleu **Push origin** tout en haut pour envoyer le travail en ligne.

---

## Phase 4 : Finalisation du devoir (À faire par une seule personne à la fin)

Une fois que tout le devoir est terminé, assemblé et testé sur `dev` :

1. S'assurer d'avoir fait un dernier **Fetch origin** / **Pull origin** sur **`dev`** pour avoir le dernier travail de la binôme.
2. En haut de GitHub Desktop, cliquer sur **Current branch** (`dev`) et basculer sur **`main`**.
3. Dans le menu supérieur de l'application, cliquer sur **Branch** > **Merge into current branch...**
4. Sélectionner **`dev`**, puis cliquer sur **Create a merge commit**.
5. Cliquer sur **Push origin** en haut pour mettre à jour la branche officielle `main` sur GitHub.

*(La collaboratrice pourra ensuite simplement basculer sur `main` chez elle et cliquer sur **Fetch origin** > **Pull origin** pour avoir la version finale).*

