# Aide Git : creer le depot, pousser, cloner

Cette page explique, pas a pas, le travail Git du binome. Gardez-la ouverte pendant tout le TP.

Vocabulaire : un **depot** est le dossier suivi par Git. Un **commit** est une photo du projet a un moment donne. **Pousser** (`push`) envoie vos commits vers le depot en ligne. **Tirer** (`pull`) recupere ceux de votre binome. **Cloner** copie un depot en ligne sur votre ordinateur.

---

## Etape 0 : preparer Git (chacun, une seule fois)

```bash
git --version
git config --global user.name "Prenom Nom"
git config --global user.email "votre.adresse@exemple.com"
```

Le nom donne ici apparait a cote de chacun de vos commits : c'est ainsi que l'enseignant voit qui a fait quoi.

---

## Etape 1 : l'etudiant A cree le depot en ligne

1. Connectez-vous a **GitHub** ou a **GitLab.com**.
2. Creez un nouveau depot :
   - nom : `cantine-s3-<nom1>-<nom2>` ;
   - visibilite : **Public** ;
   - **ne cochez pas** « Add a README » (le depot doit etre vide).
3. Copiez l'adresse du depot, de la forme `https://github.com/<compte>/cantine-s3-....git`.
4. Ajoutez l'etudiant B comme collaborateur :
   - GitHub : *Settings* → *Collaborators* → *Add people* ;
   - GitLab : *Manage* → *Members* → *Invite members*, role **Developer**.

   L'etudiant B accepte l'invitation recue par e-mail.

---

## Etape 2 : l'etudiant A envoie le projet de depart

Dans le dossier du kit decompresse :

```bash
git init
git add .
git commit -m "Projet de depart"
git branch -M main
git remote add origin https://github.com/<compte>/cantine-s3-....git
git push -u origin main
```

Au moment du `push`, GitHub ne demande plus le mot de passe du compte. Deux possibilites :

- sous Windows, une fenetre du navigateur s'ouvre : connectez-vous, c'est fini ;
- sinon, creez un **jeton d'acces personnel** (GitHub : *Settings* → *Developer settings* → *Personal access tokens*, droit `repo`) et collez-le a la place du mot de passe.

Ne copiez jamais un jeton dans un fichier du projet : le depot est public.

Ouvrez l'adresse du depot dans le navigateur : vous devez voir les fichiers du kit.

---

## Etape 3 : l'etudiant B clone le depot

```bash
git clone https://github.com/<compte>/cantine-s3-....git
cd cantine-s3-....
composer install
php bin/init-db.php
composer start
```

Le dossier `vendor/` et la base `data/cantine.db` ne sont pas dans Git : chaque ordinateur les recree avec ces deux commandes.

---

## Etape 4 : le rythme de travail pour chaque tache

Repetez ces cinq gestes pour **chaque tache** (T1, T2...) :

```bash
git pull                                  # 1. recuperer le travail de l'autre
# ... vous modifiez le code et vous testez dans le navigateur ...
git status                                # 2. voir les fichiers modifies
git add .                                 # 3. preparer le commit
git commit -m "T2 : validation R1 et R2"  # 4. un commit par tache, le message commence par le numero
git push                                  # 5. envoyer
```

Si un jeu d'essai echoue, corrigez puis faites un nouveau commit : plusieurs commits pour une meme tache sont acceptes, mais il en faut au moins un par tache.

---

## Etape 5 : noter le hash d'un commit pour le journal

```bash
git log --oneline
```

Chaque ligne commence par le **hash** du commit, par exemple `a3f9c21`. Recopiez les 7 premiers caracteres dans votre journal, sur la ligne de la tache.

Astuce : faites d'abord le commit de la tache, puis ecrivez le hash dans le journal. La modification du journal fera un autre commit (par exemple « Journal T2 »).

---

## Etape 6 : poser les etiquettes

A la fin du niveau 1, sur le dernier commit du niveau :

```bash
git tag niveau-1
git push origin niveau-1
```

A la fin du niveau 2 :

```bash
git tag niveau-2
git push origin niveau-2
```

Verifiez en ligne : sur GitHub, le menu des branches affiche l'onglet *Tags* ; sur GitLab, *Code* → *Tags*.

---

## Quand le push est refuse

Message : `rejected ... fetch first` ou `Updates were rejected`.
Cause : votre binome a pousse avant vous. Solution :

```bash
git pull
git push
```

## Quand Git annonce un conflit

Vous avez modifie, l'un et l'autre, les memes lignes d'un meme fichier. Git ecrit dans le fichier :

```
<<<<<<< HEAD
votre version
=======
la version de votre binome
>>>>>>> a3f9c21
```

1. Ouvrez le fichier, **parlez avec votre binome** et decidez quelle version garder (ou gardez les deux).
2. Supprimez les trois lignes de marqueurs (`<<<<<<<`, `=======`, `>>>>>>>`).
3. Testez la page dans le navigateur.
4. Enregistrez :

```bash
git add .
git commit -m "Resolution du conflit"
git push
```

Pour eviter les conflits : un fichier par tache, et prevenez votre binome avant de modifier `public/index.php`.

---

## Commandes utiles

| Commande | Role |
|---|---|
| `git status` | voir l'etat du dossier |
| `git log --oneline` | voir les commits |
| `git diff` | voir les modifications non enregistrees |
| `git pull` | recuperer les commits du binome |
| `git push` | envoyer vos commits |

## Verification finale du depot en ligne

Ouvrez le depot dans une **fenetre de navigation privee** (sans etre connecte) :

- le depot s'affiche, donc il est bien public ;
- le premier commit s'appelle « Projet de depart » ;
- les commits des deux etudiants apparaissent ;
- les etiquettes `niveau-1` et `niveau-2` existent ;
- le dossier `journal/` contient quatre fichiers : deux journaux par personne.
