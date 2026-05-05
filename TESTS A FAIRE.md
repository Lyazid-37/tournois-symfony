# Guide d'installation et de tests — Tournois Symfony

Projet Symfony 8 / PHP 8.4+ — gestion de tournois (API REST + JWT, panel admin Twig, events, fixtures, tests PHPUnit).

---

## 1. Prérequis

- **WAMP** (ou MySQL 8 standalone) — MySQL doit tourner sur `127.0.0.1:3306`
- **PHP 8.4+** (le projet a été testé avec PHP 8.5 de WAMP : `C:\wamp64\bin\php\php8.5.0`)
- **Composer** : https://getcomposer.org/
- **OpenSSL** (livré avec Git Bash) — pour générer les clés JWT
- **Postman** — pour tester l'API

> Windows : ajouter `C:\wamp64\bin\php\php8.5.0`

---

## 2. Installation

```bash
# 1. Récupérer le projet
git clone <url> tournois-symfony
cd tournois-symfony

# 2. Installer les dépendances PHP
composer install

# 3. Configurer la base — créer .env.local à la racine
```

`.env.local` :
```env
DATABASE_URL="mysql://root@127.0.0.1:3306/tournois?serverVersion=8.0.32&charset=utf8mb4"
APP_ENV=dev
```

> Adapter user/mot de passe MySQL si besoin (ex: `mysql://root:monpass@...`).

```bash
# 4. Créer la base + le schéma
php bin/console doctrine:database:create
php bin/console doctrine:schema:create

# 5. Charger les fixtures (utilisateurs, tournois, matchs)
php bin/console doctrine:fixtures:load --no-interaction
```

### 2.1. Génération des clés JWT

```bash
mkdir -p config/jwt
# Récupère la passphrase depuis .env (variable JWT_PASSPHRASE)
PASS=$(grep JWT_PASSPHRASE .env | cut -d= -f2)

openssl genrsa -aes256 -passout pass:$PASS -out config/jwt/private.pem 4096
openssl rsa -pubout -in config/jwt/private.pem -passin pass:$PASS -out config/jwt/public.pem
```

### 2.2. Démarrer le serveur

```bash
symfony server:start
# ou : php -S 127.0.0.1:8000 -t public
```

---

## 3. Comptes de test (fixtures)

| Rôle    | Email                 | Mot de passe |
|---------|-----------------------|--------------|
| Admin   | admin@tournois.fr     | admin123     |
| Joueur  | dembele@psg.fr        | toortoor     |
| PSG     | doue@psg.fr / vitinha@psg.fr / barcola@psg.fr | password |
| Autres  | (15 joueurs nommés, fixtures) | password |

---

## 4. Tests dans l'ordre

### 4.1. Test API — JWT login

**Postman** — `POST http://127.0.0.1:8000/api/login`
- Body → raw → JSON :
```json
{ "email": "admin@tournois.fr", "password": "admin123" }
```
- Réponse attendue : `{ "token": "eyJ..." }`

**Astuce Postman** : dans l'onglet *Tests* de la requête, ajouter :
```js
pm.globals.set("jwt", pm.response.json().token);
```
Le token sera réutilisable via `{{jwt}}` dans toutes les autres requêtes.

### 4.2. Test API — liste des tournois (auth requise)

`GET http://127.0.0.1:8000/api/tournaments`
- Auth → Bearer Token → `{{jwt}}`
- Réponse attendue : `200 OK` + JSON liste de tournois.
- Sans token : `401 Unauthorized`.

### 4.3. Test du Voter — édition de score

Récupérer un token Dembele (`dembele@psg.fr` / `toortoor`).

`PUT http://127.0.0.1:8000/api/tournaments/2/sport-matchs/1` avec `{ "scorePlayer1": 5, "scorePlayer2": 2 }` :
- Avec token **admin** → `200 OK` (et **aucune** notification dispatchée).
- Avec token **Dembele** sur le match #1 (où il joue) → `200 OK` + log `[NOTIF]`.
- Avec token **Dembele** sur un match où il ne joue pas → `403 Forbidden`.

### 4.4. Test des Events

Vider le log puis modifier un score :
```bash
> var/log/dev.log
# fais une requête PUT /api/tournaments/2/sport-matchs/1 qui termine le match
grep "\[NOTIF\]" var/log/dev.log
```
Tu dois voir :
- `[NOTIF] Score mis à jour pour le match ...`
- `[NOTIF] Tournoi "..." remporté par ...` (si tous les matchs du tournoi sont terminés).

### 4.5. Test de la commande Console

```bash
php bin/console app:user:stats 2
# Affiche les stats du user id=2 (Dembele)

php bin/console app:user:stats 2 2
# Stats user id=2 limitées au tournoi id=2

php bin/console app:user:stats 9999
# Erreur "Utilisateur introuvable"
```

### 4.6. Test PHPUnit

Préparer la base de test (une seule fois) :
```bash
php bin/console --env=test doctrine:database:create
php bin/console --env=test doctrine:schema:create
php bin/console --env=test doctrine:fixtures:load --no-interaction
```

Lancer la suite :
```bash
php bin/phpunit
# Attendu : OK — 5 tests (3 Voter + 2 API JWT)
```

### 4.7. Test du panel admin (Twig)

1. Aller sur `http://127.0.0.1:8000/admin`
2. Redirige vers `/login` → se connecter en admin (`admin@tournois.fr` / `admin123`).
3. Vérifier les pages CRUD :
   - `/admin/tournament` — liste, création, édition, suppression d'un tournoi
   - `/admin/user` — liste des users
   - `/admin/registration` — liste des inscriptions
   - `/admin/sport_match` — liste des matchs
4. Se déconnecter (`/logout`), se reconnecter en **Dembele** → tenter `/admin` → page **403** personnalisée s'affiche (en `prod` ; en `dev` la page debug Symfony s'affiche normalement).

### 4.8. CRUD complet — Tournois

> Toutes les requêtes API exigent l'en-tête `Authorization: Bearer {{jwt}}` (token admin sauf mention contraire).

**POST `/api/tournaments`** — créer un tournoi
```json
{
  "tournamentName": "Coupe de France",
  "startDate": "2026-09-01",
  "endDate": "2026-09-15",
  "description": "Coupe nationale",
  "sport": "Football",
  "maxParticipants": 16,
  "location": "Paris",
  "organizerId": 1
}
```
→ `201` + JSON du tournoi créé (status calculé `à venir`).

**Validation** : envoyer un body vide → `400` avec `errors: { tournamentName: "...", description: "...", sport: "..." }`.

**GET `/api/tournaments/4`** → `200` détail.
**PUT `/api/tournaments/4`** avec `{ "description": "Modifiée" }` → `200`.
**DELETE `/api/tournaments/4`** → `204`.

### 4.9. CRUD complet — Joueurs

**POST `/register`** (public, pas de token requis)
```json
{ "lastName": "Test", "firstName": "User", "username": "testuser", "emailAddress": "test@test.fr", "password": "secret" }
```
→ `201` + user créé. Sans `password` ou avec email invalide → `400` avec `errors`.

**GET `/api/players`** → `200` liste de 20 users.
**GET `/api/players/2`** → `200` Dembele.
**PUT `/api/players/2`** avec `{ "firstName": "Ousmane2" }` → `200`.
**DELETE `/api/players/{id}`** → `204` (sur un user de test, pas Dembele).

### 4.10. CRUD complet — Inscriptions

**GET `/api/tournaments/2/registrations`** → `200` liste 5 inscriptions LAN Party.

**POST `/api/tournaments/1/registrations`**
```json
{ "playerId": 5, "status": "confirmée" }
```
→ `201`.

**DELETE `/api/tournaments/1/registrations/{id}`** → `204`.

### 4.11. CRUD complet — Matchs

**GET `/api/tournaments/2/sport-matchs`** → `200` liste les matchs LAN Party.
**GET `/api/tournaments/2/sport-matchs/1`** → `200` détail.
**DELETE `/api/tournaments/2/sport-matchs/2`** → `204`.

**POST `/api/tournaments/2/sport-matchs`** (admin uniquement)
```json
{ "player1Id": 2, "player2Id": 3, "matchDate": "2026-05-01" }
```
→ `201` si les deux joueurs ont une inscription confirmée dans ce tournoi.

### 4.12. Spécificité — Règle "inscription confirmée"

POST un match avec un joueur **non inscrit** au tournoi :
```json
POST /api/tournaments/2/sport-matchs
{ "player1Id": 2, "player2Id": 15, "matchDate": "2026-05-01" }
```
→ `400` avec `error: "Player 15 has no confirmed registration in this tournament"`.

### 4.13. Spécificité — Bascule auto en `terminé`

Match en attente avec scores nuls. Faire :
```
PUT /api/tournaments/2/sport-matchs/2
{ "scorePlayer1": 2, "scorePlayer2": 1 }
```
→ Réponse JSON : `"status": "terminé"` (alors qu'il était `en attente`).

### 4.14. Spécificité — Pas de notif si admin

```bash
> var/log/dev.log
```
Avec **token admin**, faire `PUT /api/tournaments/2/sport-matchs/1` avec de nouveaux scores.
```bash
grep "\[NOTIF\] Score mis" var/log/dev.log
```
→ **Aucune ligne** ne doit ressortir (l'admin ne déclenche pas `ScoreUpdatedEvent`).

À l'inverse, avec **token Dembele** sur le match #1 :
```bash
> var/log/dev.log
# PUT avec token Dembele
grep "\[NOTIF\] Score mis" var/log/dev.log
```
→ La ligne `[NOTIF] Score mis à jour ...` apparaît.

### 4.15. Spécificité — Notification TournamentWon

Pour déclencher : terminer **tous** les matchs d'un tournoi (mettre des scores aux 2 matchs du tournoi 2 en tant qu'admin ou via un joueur). Au dernier match terminé, le `winner` du tournoi est défini et :
```bash
grep "remporté par" var/log/dev.log
```
→ `[NOTIF] Tournoi "LAN Party Gaming" remporté par ...`.

### 4.16. Login JWT joueur (non-admin)

Vérifier qu'un joueur classique peut aussi obtenir un token :
```json
POST /api/login
{ "email": "dembele@psg.fr", "password": "toortoor" }
```
→ `200` + token. Avec ce token : `GET /api/tournaments` → `200`. Mais `POST /api/tournaments/2/sport-matchs` → `403` (admin only pour la création).

### 4.17. Test page 403

Pour voir le template custom `templates/bundles/TwigBundle/Exception/error403.html.twig` :
```bash
APP_ENV=prod php bin/console cache:clear
# puis se connecter en Dembele et aller sur /admin
```

---

## 5. Commandes utiles

```bash
# Reset complet de la base + fixtures
php bin/console doctrine:schema:drop --force --full-database
php bin/console doctrine:schema:create
php bin/console doctrine:fixtures:load --no-interaction

# Vider les logs
> var/log/dev.log

# Vider le cache
php bin/console cache:clear
```

---

Mathieu : Faire Schéma Relationnel de la BDD avec Excalidraw (3 Logiquement comme ce que l'on a vue dans le cours SQL MDP / MCP etc dans le bon ordre logique)

Faudra voir pour faire la présentation ensuite 