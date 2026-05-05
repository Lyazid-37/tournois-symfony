# Documentation Tournois — Plateforme de Gestion de Tournois de Sport

---

## Sommaire

1. [Fonctionnalités](#fonctionnalités)
2. [Architecture](#architecture)
3. [Installation](#installation)
4. [Comptes de test](#comptes-de-test)
5. [Routes de l'API](#routes-de-lapi)
6. [Panel d'administration](#panel-dadministration)
7. [Sécurité](#sécurité)
8. [Événements](#événements)
9. [Commande Symfony](#commande-symfony)
10. [Fixtures](#fixtures)
11. [Tests](#tests)


---

## Fonctionnalités

- **Gestion des Tournois** : création, modification, suppression, statut calculé dynamiquement (`à venir` / `en cours` / `terminé`) selon les dates.
- **Gestion des Joueurs** : inscription publique, profil, CRUD complet protégé par JWT.
- **Inscriptions** : un joueur s'inscrit à un tournoi (`en attente` ou `confirmée`).
- **Parties** : création/édition/suppression de matchs ; bascule automatique en `terminé` quand les deux scores sont remplis.
- **Administration** : panel `/admin` Twig réservé aux `ROLE_ADMIN` (CRUD sur tournois, users, inscriptions, matchs).
- **Notifications** : événements logués lors des mises à jour de score (joueur uniquement) et de la victoire d'un tournoi.

---

## Architecture

```
src/
├── Command/UserStatsCommand.php       # app:user:stats
├── Controller/
│   ├── Api/                           # API REST (firewall JWT)
│   ├── Admin/                         # Panel Twig (form_login)
│   └── SecurityController.php         # /login, /logout
├── DataFixtures/AppFixtures.php       # Jeu de données déterministe
├── Entity/{User,Tournament,Registration,SportMatch}.php
├── Enum/{User,Tournament,Registration,Match}Status.php
├── Event/{ScoreUpdatedEvent,TournamentWonEvent}.php
├── EventListener/                      # Listeners avec #[AsEventListener]
├── Repository/                         # Repositories Doctrine
└── Security/Voter/MatchScoreVoter.php  # Autorisation édition score

config/
├── packages/security.yaml              # 3 firewalls : login, api, main
├── packages/lexik_jwt_authentication.yaml
└── jwt/                                # Clés RSA (non commit)

templates/
├── admin/                              # Vues panel admin
├── security/                           # /login
├── base.html.twig
└── bundles/TwigBundle/Exception/error403.html.twig

tests/
├── Security/MatchScoreVoterTest.php   # Tests unitaires Voter
└── Controller/TournamentApiTest.php    # Tests fonctionnels JWT
```

---

## Installation

### Prérequis

- **PHP 8.4** (8.4.20 recommandé) — VS17 x64 **Non Thread Safe**
  Attention : PHP 8.5 n'est **pas** compatible (`lcobucci/jwt` exige `~8.2 || ~8.3 || ~8.4`)
- **Composer 2.x**
- **MySQL** (via WAMP, XAMPP, ou installation directe)
- **Symfony CLI** (recommandé pour `symfony serve`)
- **OpenSSL** (livré avec PHP)

Extensions PHP requises : `ctype`, `iconv`, `mbstring`, `openssl`, `pdo_mysql`, `intl`, `sodium`, `curl`, `fileinfo`, `zip`, `gd`.

---

### A. Installation de l'environnement Windows (one-time setup)

#### A.1 — Installer PHP 8.4

1. Télécharger **PHP 8.4.x VS17 x64 Non Thread Safe** :
   https://windows.php.net/downloads/releases/archives/
   Chercher : `php-8.4.X-nts-Win32-vs17-x64.zip` (≈ 30 Mo, **pas** le `php-test-pack`)
2. Extraire dans `C:\php`
3. Le dossier doit contenir : `php.exe`, `php.ini-development`, dossier `ext/`

#### A.2 — Configurer `php.ini`

```powershell
Copy-Item C:\php\php.ini-development C:\php\php.ini
notepad C:\php\php.ini
```

Décommenter (enlever le `;` au début) ces lignes :

```ini
extension_dir = "ext"
extension=curl
extension=fileinfo
extension=gd
extension=intl
extension=mbstring
extension=openssl
extension=pdo_mysql
extension=sodium
extension=zip
extension=opcache
```

#### A.3 — Ajouter PHP au PATH

PowerShell **en administrateur** :

```powershell
[Environment]::SetEnvironmentVariable("Path", $env:Path + ";C:\php", [EnvironmentVariableTarget]::Machine)
```

**Fermer toutes les fenêtres PowerShell**, en rouvrir une nouvelle, puis vérifier :

```powershell
php -v
php -m | Select-String "sodium|intl|pdo_mysql|mbstring|openssl"
```

Doit afficher `PHP 8.4.x` et lister les 5 extensions.

#### A.4 — Configurer `OPENSSL_CONF` (indispensable pour générer les clés JWT)

```powershell
[Environment]::SetEnvironmentVariable("OPENSSL_CONF", "C:\php\extras\ssl\openssl.cnf", [EnvironmentVariableTarget]::User)
```

Fermer/rouvrir PowerShell.

#### A.5 — Installer Composer

https://getcomposer.org/Composer-Setup.exe — exécuter, suivre l'assistant.

Vérifier : `composer -V`

#### A.6 — Installer Symfony CLI

https://symfony.com/download — installeur Windows.

Vérifier : `symfony -v`

#### A.7 — Installer WAMP (ou autre MySQL)

https://www.wampserver.com/

Démarrer WAMP, l'icône doit être **verte** (Apache + MySQL actifs).

> **Changer le navigateur Wamp pour Chrome** : clic gauche sur l'icône Wamp → **Outils** → **Utiliser un navigateur autre que IE** → naviguer vers `C:\Program Files\Google\Chrome\Application\chrome.exe`.

---

### B. Installation du projet

#### B.1 — Dézipper et installer les dépendances

1. **Dézipper** l'archive `tournois-symfony.zip` à l'emplacement de votre choix (ex : `C:\Users\<vous>\Documents\`).
   → vous obtenez un dossier `tournois-symfony/`.

2. Ouvrir un PowerShell dans ce dossier :

```powershell
cd C:\Users\<vous>\Documents\tournois-symfony
composer install
```

> Note : le dossier `vendor/` n'est **pas** inclus dans le zip — c'est `composer install` qui le télécharge (~100 Mo, prend 1-2 min).
> Idem pour `var/cache/`, `var/log/`, et les clés JWT (`config/jwt/*.pem`) qui seront régénérés aux étapes suivantes.

#### B.2 — Configurer la base de données

Créer `.env.local` à la racine (copie de `.env`) :

```powershell
Copy-Item .env .env.local
notepad .env.local
```

Adapter la ligne `DATABASE_URL` selon votre version MySQL(visible dans Wamp → MySQL → Version) :

```env
# MySQL (WAMP par défaut)
DATABASE_URL="mysql://root:@127.0.0.1:3306/tournois?serverVersion=8.0.31&charset=utf8mb4"

```

> Sur WAMP par défaut : user `root`, mot de passe vide, port `3306`.
> S'assurer que l'icône Wamp est **verte** avant de continuer.

#### B.3 — Créer la base et charger les fixtures

```powershell
php bin/console doctrine:database:drop --force --if-exists
php bin/console doctrine:database:create
php bin/console doctrine:schema:create
php bin/console doctrine:fixtures:load --no-interaction
php bin/console cache:clear
```

#### B.4 — Générer les clés JWT (RSA 4096)

```powershell
php bin/console lexik:jwt:generate-keypair --overwrite
```

> Si erreur `error:80000003:system library::No such process`, c'est que `OPENSSL_CONF` n'est pas défini (cf. étape A.4). Solution rapide :
> ```powershell
> $env:OPENSSL_CONF = "C:\php\extras\ssl\openssl.cnf"
> php bin/console lexik:jwt:generate-keypair --overwrite
> ```

Crée `config/jwt/private.pem` + `public.pem` à partir de la passphrase définie dans `.env`.

#### B.5 — Démarrer le serveur

```powershell
symfony server:start

```

L'application est accessible sur **https://127.0.0.1:8000** (ou `http://` selon la commande utilisée).

Pour suivre les logs : `symfony server:log`
Pour arrêter : `symfony server:stop`

#### B.6 — Vérification rapide

```powershell
# Doit retourner un token JWT
curl -X POST http://127.0.0.1:8000/api/login `
  -H "Content-Type: application/json" `
  -d '{\"email\":\"admin@tournois.fr\",\"password\":\"admin123\"}'
```

## Comptes de test

| Rôle  | Email                  | Mot de passe |
|-------|------------------------|--------------|
| Admin | `admin@tournois.fr`    | `admin123`   |
| Joueur (PSG) | `dembele@psg.fr`  | `toortoor`   |
| Joueurs PSG | `doue@psg.fr`, `vitinha@psg.fr`, `barcola@psg.fr` | `password` |
| 15 autres joueurs nommés | (cf. `AppFixtures.php`) | `password` |

---

## Routes de l'API

Toutes les routes `/api/*` (sauf `/api/login` et `/api/register`) exigent un en-tête `Authorization: Bearer <jwt>`.

**Codes HTTP** : `200/201` succès, `400` validation, `401` non authentifié, `403` interdit (Voter ou rôle), `404` ressource inexistante. Les `PUT` et `DELETE` renvoient un message JSON `{ "message": "... updated/deleted" }`.

### Authentification

| Méthode | Route | Description |
|---------|-------|-------------|
| POST | `/api/login` | Body : `{ "email": "...", "password": "..." }` → `{ "token": "..." }` |
| POST | `/api/register` | Création publique d'un compte (public, sans token) |

### Tournois

| Méthode | Route |
|---------|-------|
| GET    | `/api/tournaments` |
| POST   | `/api/tournaments` |
| GET    | `/api/tournaments/{id}` |
| PUT    | `/api/tournaments/{id}` |
| DELETE | `/api/tournaments/{id}` |

### Joueurs

| Méthode | Route |
|---------|-------|
| GET    | `/api/players` |
| GET    | `/api/players/{id}` |
| PUT    | `/api/players/{id}` |
| DELETE | `/api/players/{id}` |

### Inscriptions

| Méthode | Route |
|---------|-------|
| GET    | `/api/tournaments/{id}/registrations` (inclut `player.emailAddress`) |
| POST   | `/api/tournaments/{id}/registrations` |
| DELETE | `/api/tournaments/{idTournament}/registrations/{idRegistration}` |

### Parties

| Méthode | Route |
|---------|-------|
| GET    | `/api/tournaments/{id}/sport-matchs` |
| POST   | `/api/tournaments/{id}/sport-matchs` |
| GET    | `/api/tournaments/{idTournament}/sport-matchs/{idSportMatchs}` |
| PUT    | `/api/tournaments/{idTournament}/sport-matchs/{idSportMatchs}` |
| DELETE | `/api/tournaments/{idTournament}/sport-matchs/{idSportMatchs}` |


---

## Panel d'administration

Accès via `http://127.0.0.1:8000/admin`. Authentification via formulaire (`form_login`), réservée à `ROLE_ADMIN`.

Pages :
- `/admin` — tableau de bord
- `/admin/tournament` — CRUD tournois
- `/admin/user` — CRUD joueurs
- `/admin/registration` — CRUD inscriptions
- `/admin/sport_match` — CRUD parties

Un utilisateur connecté sans `ROLE_ADMIN` est redirigé vers une page **403** personnalisée (`templates/bundles/TwigBundle/Exception/error403.html.twig`).

---

## Sécurité

3 firewalls distincts dans `config/packages/security.yaml` :

| Firewall | Pattern | Méthode |
|----------|---------|---------|
| `login`  | `^/api/login` | `json_login` (clé JSON `email`) |
| `api`    | `^/api`       | JWT stateless (Lexik) |
| `main`   | reste         | `form_login` + cookie de session pour le panel admin |

**Voter `MatchScoreVoter`** : seul `player1`, `player2` du match, ou un `ROLE_ADMIN` peut appeler `PUT /api/tournaments/{idT}/sport-matchs/{idM}`. Implémenté avec `Symfony\Component\Security\Core\Authorization\Voter\Voter` (cf. `src/Security/Voter/MatchScoreVoter.php`).

**Validation** : `#[Assert\NotBlank]`, `#[Assert\Email]`, `#[Assert\Positive]` sur `User` et `Tournament` ; `ValidatorInterface` injecté dans `UserController::register` et `TournamentController::create`.

---

## Événements

Système d'events Symfony avec `EventDispatcher` et listeners auto-câblés via `#[AsEventListener]`.

| Event | Déclencheur | Listener |
|-------|-------------|----------|
| `ScoreUpdatedEvent` | `PUT score` par un **joueur** (pas un admin) | `ScoreUpdatedListener` → log `[NOTIF] Score mis à jour ...` |
| `TournamentWonEvent` | Dernier match du tournoi terminé + winner défini | `TournamentWonListener` → log `[NOTIF] Tournoi ... remporté par ...` |

Les notifications sont envoyées dans `var/log/dev.log` (un projet réel remplacerait `LoggerInterface` par `MailerInterface`).

> Conformément au sujet : **un admin qui modifie un score ne déclenche aucune notification** (clause `!$this->isGranted('ROLE_ADMIN')` dans `SportMatchController::update`).

---

## Commande Symfony

```bash
php bin/console app:user:stats <userId> [tournamentId]
```

Affiche, pour un joueur, le nombre de matchs joués / gagnés / perdus / nuls / en attente, soit globalement soit pour un tournoi spécifique.

Exemples :
```bash
php bin/console app:user:stats 2          # toutes compétitions
php bin/console app:user:stats 2 2        # tournoi id=2 uniquement
```

Implémentation : `src/Command/UserStatsCommand.php` (`#[AsCommand]` + `SymfonyStyle`).

---

## Fixtures

`src/DataFixtures/AppFixtures.php` charge un jeu de données déterministe :

- 1 admin (`ROLE_ADMIN`) + 1 joueur Dembele + 3 joueurs PSG (Doué, Vitinha, Barcola) + 15 joueurs nommés
- 3 tournois : « Master de Tennis » (à venir), « LAN Party Gaming » (en cours), « Coupe du Monde » (à venir, +2 mois)
- 9 inscriptions confirmées
- 2 matchs (1 terminé 3-1, 1 en attente)

```bash
php bin/console doctrine:fixtures:load --no-interaction
```

---

## Tests

```bash
# Préparer la base de test (une fois)
php bin/console --env=test doctrine:database:create
php bin/console --env=test doctrine:schema:create
php bin/console --env=test doctrine:fixtures:load --no-interaction

# Lancer la suite
php bin/phpunit
```

Suite : **5 tests, 8 assertions** :
- `tests/Security/MatchScoreVoterTest.php` — 3 tests unitaires (player1 grants, stranger denies, admin grants)
- `tests/Controller/TournamentApiTest.php` — 2 tests fonctionnels (`401` sans token, `200` avec JWT valide)


