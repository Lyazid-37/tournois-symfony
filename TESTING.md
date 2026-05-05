# Guide de Test — Plateforme de Gestion de Tournois

Ce document liste tous les tests à effectuer pour vérifier que le projet répond au sujet.

> Base : `http://127.0.0.1:8000` — Outil : Postman / cURL.
> Prérequis : serveur démarré (`symfony server:start`), base initialisée et fixtures chargées (`php bin/console doctrine:fixtures:load --no-interaction`).

---

## Sommaire

1. [Préparation — récupérer les tokens JWT](#1-préparation)
2. [Tests REST API](#2-tests-rest-api)
3. [Tests des règles métier](#3-règles-métier)
4. [Tests des événements / notifications](#4-événements--notifications)
5. [Tests sécurité](#5-sécurité)
6. [Tests panel d'administration](#6-panel-dadministration)
7. [Tests commande Symfony](#7-commande-symfony)
8. [Tests unitaires & fonctionnels (PHPUnit)](#8-tests-phpunit)
9. [Récapitulatif sur le sujet](#9-récapitulatif)

---

## 1. Préparation

### Comptes disponibles (fixtures)

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Admin | `admin@tournois.fr` | `admin123` |
| Joueur (Dembele) | `dembele@psg.fr` | `toortoor` |
| Joueurs PSG | `doue@psg.fr`, `vitinha@psg.fr`, `barcola@psg.fr` | `password` |
| Autres joueurs | cf. `AppFixtures.php` | `password` |

### Récupérer un token JWT

`POST /api/login` — Body raw JSON :
```json
{ "email": "admin@tournois.fr", "password": "admin123" }
```
**Attendu** : `200` + `{ "token": "eyJ..." }`.

Copie le token et utilise-le dans Postman via **Authorization → Bearer Token** (colle directement la valeur).

Génère 2 tokens distincts pour les tests : un avec `admin@tournois.fr` (token admin) et un avec `dembele@psg.fr` (token joueur).

Toutes les routes `/api/*` sauf `/api/login` et `/api/register` exigent l'en-tête :
```
Authorization: Bearer <token>
```

### IDs de référence (jeu de fixtures actuel)

> ⚠️ Si tu recharges les fixtures (`doctrine:fixtures:load`), les IDs auto-incrémentés peuvent changer. Vérifie via `GET /api/tournaments`, `GET /api/players`, etc. Les valeurs ci-dessous sont celles du dump actuel.

| Variable    | Valeur | Description |
|-------------|:------:|-------------|
| `{tId}`     | **11** | Tournoi "Coupe du Monde" (status `à venir`) |
| `{adminId}` | **55** | Admin (organizer) |
| `{pId}`     | **56** | Dembele (player1 du match 7, inscrit confirmé au tournoi 11) |
| `{p2Id}`    | **57** | Petitjean (player2 du match 7) |
| `{p3Id}`    | **72** | Doué (inscrit confirmé au tournoi 11, registration 26) |
| `{p4Id}`    | **73** | Vitinha (inscrit confirmé au tournoi 11, registration 27) |
| `{otherPId}`| **71** | Payet (joueur **non inscrit** au tournoi 11 — utile pour M5/M9) |
| `{rId}`     | **25** | Registration de Dembele au tournoi 11 (26=Doué, 27=Vitinha, 28=Barcola) |
| `{mId}`     | **7**  | Match du tournoi 11 (Dembele vs Petitjean, déjà `terminé` 3-1) |

---

## 2. Tests REST API

### 2.1 Tournaments

| # | Requête | Body | Attendu |
|---|---------|------|---------|
| T1 | `GET /api/tournaments` | — | `200`, liste JSON, chaque tournoi possède `status` (à venir/en cours/terminé) calculé dynamiquement |
| T2 | `GET /api/tournaments/{tId}` | — | `200`, détails du tournoi |
| T3 | `GET /api/tournaments/9999` | — | **`404`** `{ "error": "Tournament not found" }` |
| T4 | `POST /api/tournaments` (token admin) | voir ci-dessous | `201` + tournoi créé |
| T5 | `POST /api/tournaments` body vide `{}` | `{}` | `400` avec `errors` listant les champs manquants |
| T6 | `PUT /api/tournaments/{tId}` | `{ "tournamentName": "Nouveau nom" }` | `200` + `{ "message": "Tournament updated", "tournament": {...} }` |
| T7 | `PUT /api/tournaments/9999` | `{}` | `404` |
| T8 | `DELETE /api/tournaments/{tId}` | — | `200` + `{ "message": "Tournament deleted" }` |
| T9 | `DELETE /api/tournaments/9999` | — | `404` |

Body T4 :
```json
{
  "tournamentName": "Tournoi de test",
  "startDate": "2026-06-01",
  "endDate": "2026-06-15",
  "description": "Description du tournoi",
  "location": "Paris",
  "maxParticipants": 16,
  "sport": "Tennis",
  "organizerId": 55
}
```

> ⚠️ Vérifier que `status` du tournoi se calcule selon les dates :
> - dates dans le futur → `à venir`
> - dates qui encadrent aujourd'hui → `en cours`
> - dates passées → `terminé`

### 2.2 Players (User)

| # | Requête | Body | Attendu |
|---|---------|------|---------|
| P1 | `POST /api/register` (sans token) | voir ci-dessous | `201` + utilisateur créé, `password` jamais renvoyé en clair |
| P2 | `POST /api/register` body manquant | `{ "firstName": "X" }` | `400` avec `errors` |
| P3 | `GET /api/players` | — | `200` liste |
| P4 | `GET /api/players/{pId}` | — | `200` détails |
| P5 | `GET /api/players/9999` | — | `404` `{ "error": "User not found" }` |
| P6 | `PUT /api/players/{pId}` | `{ "firstName": "Updated" }` | `200` + `{ "message": "User updated", "user": {...} }` |
| P7 | `PUT /api/players/9999` | `{}` | `404` |
| P8 | `DELETE /api/players/{pId}` | — | `200` `{ "message": "User deleted" }` |
| P9 | `DELETE /api/players/9999` | — | `404` |

Body P1 :
```json
{
  "firstName": "Jean",
  "lastName": "Test",
  "username": "jeantest",
  "emailAddress": "jean.test@example.com",
  "password": "secret123"
}
```

### 2.3 Registrations

| # | Requête | Body | Attendu |
|---|---------|------|---------|
| R1 | `GET /api/tournaments/{tId}/registrations` | — | `200`, **chaque registration contient `player.emailAddress`** |
| R2 | `GET /api/tournaments/9999/registrations` | — | `404` `{ "error": "Tournament not found" }` |
| R3 | `POST /api/tournaments/11/registrations` (token admin) | `{ "playerId": 71, "status": "confirmée" }` | `201` (inscrit Payet — non encore inscrit au tournoi 11) |
| R4 | `POST /api/tournaments/11/registrations` | `{ "playerId": 9999 }` | `404` `{ "error": "User not found" }` |
| R5 | `DELETE /api/tournaments/11/registrations/28` | — | `200` `{ "message": "Registration deleted" }` (supprime Barcola) |
| R6 | `DELETE /api/tournaments/9999/registrations/25` | — | `404` `{ "error": "Tournament not found" }` |
| R7 | `DELETE /api/tournaments/11/registrations/9999` | — | `404` `{ "error": "Registration not found" }` |

### 2.4 SportMatchs

| # | Requête | Body | Attendu |
|---|---------|------|---------|
| M1 | `GET /api/tournaments/{tId}/sport-matchs` | — | `200` liste |
| M2 | `GET /api/tournaments/9999/sport-matchs` | — | `404` |
| M3 | `POST /api/tournaments/11/sport-matchs` (token admin) | `{ "player1Id": 72, "player2Id": 73, "matchDate": "2026-07-10" }` | `201` (Doué vs Vitinha, tous deux inscrits) — **note l'`id` retourné = `{newMId}`** |
| M4 | `POST /api/tournaments/11/sport-matchs` (token joueur Dembele) | mêmes données | `403` Access Denied (admin only) |
| M5 | `POST /api/tournaments/11/sport-matchs` (token admin) | `{ "player1Id": 56, "player2Id": 71, "matchDate": "2026-07-10" }` | `400` `Player 71 has no confirmed registration in this tournament` (Payet non inscrit) |
| M6 | `GET /api/tournaments/11/sport-matchs/7` | — | `200` |
| M7 | `GET /api/tournaments/11/sport-matchs/9999` | — | `404` `{ "error": "Match not found" }` |
| M8 | `PUT /api/tournaments/11/sport-matchs/7` (token Dembele = player1) | `{ "scorePlayer1": 4 }` | `200`, score mis à jour |
| M9 | `PUT /api/tournaments/11/sport-matchs/7` (token Doué = id 72, non concerné) | `{ "scorePlayer1": 3 }` | `403` (Voter `MatchScoreVoter`) |
| M10 | `PUT /api/tournaments/11/sport-matchs/7` (token admin) | `{ "scorePlayer1": 5, "scorePlayer2": 2 }` | `200` |
| M11 | `DELETE /api/tournaments/11/sport-matchs/{newMId}` (token Dembele) | — | `403` |
| M12 | `DELETE /api/tournaments/11/sport-matchs/{newMId}` (token admin) | — | `200` `{ "message": "Match deleted" }` |

---

## 3. Règles métier

### 3.1 Statut du tournoi calculé dynamiquement
- Dans `GET /api/tournaments`, lire le champ `status` de chaque tournoi.
- Vérifier la cohérence avec `startDate` / `endDate` :
  - `startDate` future → `à venir`
  - `startDate` passée et `endDate` future → `en cours`
  - `endDate` passée → `terminé`

### 3.2 Une partie ne peut faire jouer que des inscrits confirmés
- Choisir un tournoi.
- Tenter `POST /api/tournaments/{tId}/sport-matchs` avec un joueur qui **n'a pas** d'inscription confirmée dans ce tournoi.
- **Attendu** : `400` avec message `Player X has no confirmed registration in this tournament`.

### 3.3 Statut de la partie passe automatiquement à "terminé"
1. Créer un nouveau match via M3 (`POST /api/tournaments/11/sport-matchs` token admin avec player1Id=72, player2Id=73). Récupère l'`id` → `{newMId}`.
2. `PUT /api/tournaments/11/sport-matchs/{newMId}` (token admin) avec `{ "scorePlayer1": 2 }` → status reste `en attente`.
3. `PUT` avec `{ "scorePlayer2": 1 }` → **status doit passer à `terminé`** automatiquement.
4. Vérifier via `GET /api/tournaments/11/sport-matchs/{newMId}`.

---

## 4. Événements & Notifications

Les notifications sont écrites dans `var/log/dev.log`. Vide-le avant test pour clarté :

```bash
> var/log/dev.log
```

Puis tail dans un autre terminal :
```bash
tail -f var/log/dev.log | grep "[NOTIF]"
```

### 4.1 Notification "score mis à jour" (joueur uniquement)
- `PUT /api/tournaments/11/sport-matchs/7` avec **token Dembele** (id 56, player1) et `{ "scorePlayer1": 4 }`.
- **Attendu** : ligne `[NOTIF] Score mis à jour ...` apparaît dans `dev.log`.

### 4.2 Pas de notification quand l'admin modifie
- `PUT /api/tournaments/11/sport-matchs/7` avec **token admin**.
- **Attendu** : **aucune** ligne `[NOTIF] Score mis à jour` ne doit apparaître.

### 4.3 Notification "tournoi remporté"
- Sur un tournoi où il ne reste qu'**un seul match** non terminé, saisir les deux scores via PUT pour le terminer.
- **Attendu** : ligne `[NOTIF] Tournoi ... remporté par ...` dans `dev.log`.
- Vérifier également via `GET /api/tournaments/{tId}` que `winner` est désormais renseigné.
- Astuce pour mettre en place le scénario : crée un nouveau tournoi avec un seul match (via POST tournament + 2 registrations + 1 sport-matchs), puis termine ce match.

---

## 5. Sécurité

### 5.1 JWT obligatoire sur l'API

| Test | Attendu |
|------|---------|
| `GET /api/tournaments` sans en-tête `Authorization` | `401 Invalid JWT Token` |
| `GET /api/tournaments` avec un token bidon | `401` |
| `GET /api/tournaments` avec un token valide | `200` |
| `POST /api/login` avec mauvais mot de passe | `401 Invalid credentials` |

### 5.2 Voter `MatchScoreVoter` (PUT /api/tournaments/11/sport-matchs/7)

| Token utilisé | id | Attendu |
|---------------|:--:|---------|
| Dembele (player1) | 56 | `200` autorisé |
| Petitjean (player2) | 57 | `200` autorisé |
| Doué (non concerné) | 72 | `403` |
| admin | 55 | `200` autorisé |

### 5.3 Routes admin-only
- `POST /api/tournaments/11/sport-matchs` avec token Dembele (56) → `403`.
- `DELETE /api/tournaments/11/sport-matchs/7` avec token Dembele (56) → `403`.

### 5.4 Endpoints publics
- `POST /api/login` accessible sans token → ✅
- `POST /api/register` accessible sans token → ✅

### 5.5 Mot de passe
- Vérifier qu'aucune réponse JSON n'expose le `password` (ni en clair, ni hashé).

---

## 6. Panel d'administration

URL : `http://127.0.0.1:8000/admin`

### 6.1 Accès
| Action | Attendu |
|--------|---------|
| Visiter `/admin` non connecté | redirection vers `/login` |
| Se connecter avec un compte **joueur** (non admin) | page **403** personnalisée |
| Se connecter avec `admin@tournois.fr` / `admin123` | accès au dashboard `/admin` |

### 6.2 CRUD admin

Pour chacune des sections :
- `/admin/tournament` — créer / modifier / supprimer un tournoi
- `/admin/user` — créer / modifier / supprimer un joueur
- `/admin/registration` — créer / modifier / supprimer une inscription
- `/admin/sport_match` — créer / modifier / supprimer un match

Vérifier que les modifications via le panel sont visibles ensuite via l'API.

---

## 7. Commande Symfony

### 7.1 Stats globales d'un joueur
```bash
php bin/console app:user:stats 56
```
**Attendu** : tableau avec matchs joués / gagnés / perdus / nuls / en attente pour Dembele (id 56).

### 7.2 Stats pour un tournoi spécifique
```bash
php bin/console app:user:stats 56 11
```
**Attendu** : mêmes statistiques mais limitées au tournoi 11 (Coupe du Monde).

### 7.3 Cas d'erreur
```bash
php bin/console app:user:stats 9999
```
**Attendu** : message d'erreur clair (utilisateur non trouvé).

### 7.4 Fixtures
```bash
php bin/console doctrine:fixtures:load --no-interaction
```
**Attendu** : 1 admin + 19 joueurs, 3 tournois, inscriptions et matchs créés.

---

## 8. Tests PHPUnit

```bash
# Préparer la base de test (une fois)
php bin/console --env=test doctrine:database:create
php bin/console --env=test doctrine:schema:create
php bin/console --env=test doctrine:fixtures:load --no-interaction

# Lancer la suite
php bin/phpunit
```
**Attendu** : `OK (5 tests, 8 assertions)`.

Couverture :
- `tests/Security/MatchScoreVoterTest.php` — 3 tests unitaires (player1 grants, stranger denies, admin grants)
- `tests/Controller/TournamentApiTest.php` — 2 tests fonctionnels (`401` sans token, `200` avec JWT)

---

## 9. Récapitulatif

Checklist finale du sujet :

### Respect REST (2 pts)
- [ ] Toutes les routes du sujet existent et répondent aux bons codes HTTP (`200`, `201`, `400`, `401`, `403`, `404`)
- [ ] PUT/DELETE/GET avec id inexistant → `404`
- [ ] POST avec body invalide → `400` avec liste d'erreurs

### Base de données (3 pts)
- [ ] Entités `Tournament`, `User`, `Registration`, `SportMatch` conformes au sujet
- [ ] Relations `organizer`, `winner`, `games` (au pluriel), `player1`, `player2` correctes
- [ ] Schéma généré sans erreur (`doctrine:schema:validate`)
- [ ] Fixtures chargées sans erreur

### Administration (5 pts)
- [ ] `/admin` accessible uniquement aux `ROLE_ADMIN`
- [ ] CRUD tournois / users / inscriptions / matchs depuis le panel
- [ ] Page 403 personnalisée

### Sécurité (5 pts)
- [ ] JWT requis sur `/api/*` (sauf login & register)
- [ ] Mot de passe hashé, jamais exposé
- [ ] `MatchScoreVoter` empêche un autre joueur de modifier le score
- [ ] Validation Symfony (`#[Assert\NotBlank]`, `#[Assert\Email]`, ...)

### Tests unitaires (2 pts)
- [ ] `php bin/phpunit` passe au vert

### Spécificités (3 pts)
- [ ] Status tournoi dynamique (à venir / en cours / terminé)
- [ ] Status match auto → `terminé` quand les 2 scores sont remplis
- [ ] Notification quand un joueur met à jour son score
- [ ] Pas de notification quand un admin modifie
- [ ] Notification de victoire à la fin du tournoi
- [ ] Match créé uniquement avec joueurs ayant inscription confirmée
- [ ] Commande `app:user:stats` (avec et sans `tournamentId`)
- [ ] Fixtures fonctionnelles
