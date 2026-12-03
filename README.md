# Formation API Platform : corrections des ateliers

Les corrections des ateliers de la formation "Introduction à API Platform avec Symfony" (Les-Tilleuls.coop).

Chaque atelier a son tag. Un tag contient la solution de l'atelier et celles de tous les ateliers précédents.

| Tag | Atelier |
|---|---|
| `installation` | Projet installé, prêt pour le premier atelier |
| `atelier-01` | Première ressource |
| `atelier-02` | Passer à Doctrine |
| `atelier-03` | Choisir ses opérations |
| `atelier-04` | Company et groupes |
| `atelier-05` | Valider les adresses |
| `atelier-06` | Rechercher des adresses |
| `atelier-07` | Paginer |
| `atelier-08` | Authentification JWT |
| `atelier-09` | Règles par opération |
| `atelier-10` | Ne lister que ses entreprises |
| `atelier-11` | Tester l'API |
| `atelier-12` | Étendre lecture et écriture |
| `atelier-13` | Un annuaire public |
| `atelier-14` | Documenter le carnet d'adresses (facultatif) |
| `atelier-15` | Les adresses d'une entreprise (facultatif) |
| `atelier-16` | Une collection d'admin (facultatif) |
| `atelier-17` | Atelier de synthèse |

Les bonus ne sont pas inclus.

## Rattraper un atelier

En retard ? Repartez de la correction de l'atelier précédent. Par exemple, pour commencer l'atelier 5 :

```bash
git clone https://github.com/coopTilleuls/formation-introduction-a-api-platform-avec-symfony.git
cd formation-introduction-a-api-platform-avec-symfony
git checkout atelier-04
```

Sans Git : téléchargez l'archive du tag depuis la page [Tags](https://github.com/coopTilleuls/formation-introduction-a-api-platform-avec-symfony/tags).

Le dépôt fonctionne avec ou sans Docker. Les commandes sont les mêmes : avec Docker, préfixez-les par `docker compose exec php`.

### Avec Docker

```bash
docker compose build --pull
docker compose up --wait
docker compose exec php bin/console doctrine:schema:update --force
# à partir de atelier-08
docker compose exec php bin/console lexik:jwt:generate-keypair
```

L'API répond sur `https://localhost/docs`.

Sous Linux, les fichiers créés par le conteneur appartiennent à root. Pour les récupérer :

```bash
docker compose run --rm php chown -R $(id -u):$(id -g) .
```

### Sans Docker

PHP 8.4 ou plus, Composer, et une base SQL : la vôtre, ou simplement SQLite.

```bash
composer install
# .env.local : votre base, par exemple SQLite
echo 'DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"' > .env.local
# PostgreSQL, MySQL... : créez d'abord la base (inutile avec SQLite)
# php bin/console doctrine:database:create
php bin/console doctrine:schema:update --force
# à partir de atelier-08
php bin/console lexik:jwt:generate-keypair
php -S 127.0.0.1:8000 -t public
```

L'API répond sur `http://127.0.0.1:8000/docs`, ou sur votre serveur Web (racine : `public/`).

### Changer de tag

```bash
git checkout atelier-07
composer install
php bin/console doctrine:schema:update --force
```

Si la mise à jour du schéma échoue, repartez d'une base vide : avec SQLite, supprimez `var/data.db` ; sinon, `doctrine:database:drop --force` puis `doctrine:database:create`. Relancez ensuite `doctrine:schema:update --force`.

Un tag peut être corrigé entre deux sessions. Pour récupérer la dernière version de tous les tags :

```bash
git fetch --tags --force
```

## Bon à savoir

- **Pas de migrations** : elles dépendent du moteur SQL (PostgreSQL avec Docker, SQLite ou autre sans Docker). Ici, `doctrine:schema:update --force` met la base à jour. Dans votre projet, générez vos migrations avec `make:migration`, comme dans les slides.
- **Propriétés publiques** : les entités suivent le style des slides. Le MakerBundle génère des propriétés privées et des accesseurs : les deux conviennent.
- **Utilisateurs** (à partir de `atelier-08`) : `user@example.com` et `admin@example.com`, mot de passe `password`.
- **Tests** (à partir de `atelier-11`) : sans Docker, avec SQLite, utilisez une base de test séparée.

```bash
echo 'DATABASE_URL="sqlite:///%kernel.project_dir%/var/test.db"' > .env.test.local
php bin/phpunit
```
