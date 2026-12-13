# Projet de lecteur musical

Application web de gestion et d'écoute de morceaux, construite avec Laravel, Vue.js et Inertia.js.

## Fonctionnalités

- Parcourir et écouter les morceaux visibles.
- Créer et gérer ses playlists.
- Créer des clés API pour consulter ses playlists au format JSON.
- Attribuer le rôle administrateur à l'inscription avec un code professeur.
- En tant qu'administrateur, voir tous les morceaux (y compris ceux masqués), toutes les playlists et les métadonnées des clés API.

Les clés API sont enregistrées sous forme hachée et ne sont affichées qu'une seule fois à leur création. Même un administrateur ne peut pas retrouver leur valeur.

## Prérequis

- PHP 8.3 ou supérieur, avec l'extension PDO SQLite activée.
- Composer.
- Node.js et npm.
- Git.

## Installation locale sous Windows

Ouvre PowerShell, clone le dépôt GitHub, puis place-toi dans le dossier du projet :

```powershell
git clone <URL_DU_DEPOT>
cd <DOSSIER_DU_DEPOT>
```

Installe les dépendances PHP et crée le fichier de configuration local s'il n'existe pas déjà :

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
```

Le projet utilise SQLite par défaut. Crée le fichier de base de données s'il n'existe pas, puis applique les migrations et ajoute les morceaux de démonstration :

```powershell
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite | Out-Null }
php artisan migrate
php artisan storage:link
php artisan db:seed --class=TrackSeeder
```

Installe et compile les dépendances front-end :

```powershell
npm install
npm run build
```

Pour lancer le site en développement, ouvre deux fenêtres PowerShell dans le dossier du projet.

Dans la première :

```powershell
php artisan serve
```

Dans la seconde :

```powershell
npm run dev
```

Ouvre ensuite [http://127.0.0.1:8000](http://127.0.0.1:8000).

## Créer un compte administrateur pour le professeur

Le code est réutilisable : toute personne qui le connaît peut créer un compte administrateur. Transmets-le au professeur par un moyen privé. Ne le publie pas dans ce README ni sur GitHub.

1. Dans PowerShell, génère un code aléatoire :

   ```powershell
   php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
   ```

2. Copie la valeur affichée dans le fichier `.env` local, sur la ligne suivante :

   ```dotenv
   PROFESSOR_ADMIN_CODE=COLLER_ICI_LE_CODE_GENERE
   ```

   `.env` est un fichier local et ne doit pas être ajouté à Git. Le fichier `.env.example` contient volontairement une valeur vide.

3. Recharge la configuration Laravel et redémarre le serveur PHP :

   ```powershell
   php artisan config:clear
   ```

   Si `php artisan serve` est déjà en cours, arrête-le avec `Ctrl+C`, puis relance-le.

4. Le professeur ouvre `http://127.0.0.1:8000/register`, remplit le formulaire avec son nom, son adresse e-mail et son mot de passe, puis saisit le code dans **Code professeur (facultatif)**.

5. Après une inscription réussie, son compte dispose du rôle administrateur. Il peut vérifier l'accès aux morceaux sur `/`, aux playlists sur `/playlists` et aux métadonnées des clés API sur `/api-keys`.

Sans code, l'inscription crée un compte normal. Un code incorrect empêche l'inscription. Le code agit uniquement lors de la création d'un compte ; il ne transforme pas un compte déjà existant.

### Accès administrateur

L'administrateur peut :

- voir et gérer les morceaux, y compris ceux qui sont masqués ;
- consulter toutes les playlists, leur propriétaire et leurs morceaux ;
- consulter le nom, le propriétaire et la date de création de toutes les clés API.

L'administrateur ne peut pas voir les valeurs des clés API. Les actions de modification et de suppression d'une playlist ou d'une clé restent réservées à son propriétaire.

## Tester l'API des playlists

1. Connecte-toi au site et crée une clé API depuis la page **Clés API**.
2. Copie la valeur affichée à la création : elle ne sera plus visible ensuite.
3. Dans PowerShell, remplace `VOTRE_CLE_API` par cette valeur :

   ```powershell
   curl.exe -H "x-api-key: VOTRE_CLE_API" http://127.0.0.1:8000/api/playlists
   ```

La réponse est un JSON contenant les playlists appartenant à l'utilisateur associé à cette clé. Sans clé valide, l'API refuse la requête.

## Tests

Pour exécuter les tests automatisés :

```powershell
php artisan test
```

## Données de démonstration et sécurité

`php artisan db:seed --class=TrackSeeder` ajoute uniquement les morceaux de démonstration. Évite `php artisan db:seed` sur une instance accessible publiquement : le seeder général crée aussi le compte administrateur de test `test@example.com` avec le mot de passe `password`.

Ne partage jamais le contenu de `.env` et ne pousse pas ce fichier sur GitHub. Pour un déploiement, configure `APP_KEY` et `PROFESSOR_ADMIN_CODE` directement dans l'environnement du serveur.

Les crédits et licences des fichiers audio fournis sont listés dans [`database/seeders/files/CREDITS.txt`](database/seeders/files/CREDITS.txt).
