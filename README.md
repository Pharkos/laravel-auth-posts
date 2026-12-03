# Laravel Auth & Posts

**A Laravel 12 blog application with authentication, posts with images, ownership-based authorization and 40 automated tests.**

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![TypeScript](https://img.shields.io/badge/TypeScript-strict-3178C6?logo=typescript&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)
![Tests](https://img.shields.io/badge/tests-40%20passing-success)

[English](#english) · [Italiano](#italiano)

| Home                               | Post                               | Profile                                  |
| ---------------------------------- | ---------------------------------- | ---------------------------------------- |
| ![Home](docs/screenshots/home.png) | ![Post](docs/screenshots/post.png) | ![Profile](docs/screenshots/profile.png) |

---

<a id="english"></a>

## 🇬🇧 English

### About

A portfolio project built step by step to understand how a Laravel application works end to end: routing, controllers, Eloquent, authentication, authorization, file uploads, testing and a small TypeScript frontend.

The user interface is in Italian.

### Features

- **Authentication**: registration, login and logout (session-based), with **rate limiting** on login (5 attempts per email + IP).
- **Posts CRUD** with an optional **image** (JPG, PNG or WEBP, max 2 MB) and pagination.
- **Ownership rules**: only the author can edit or delete a post (`PostPolicy`).
- **Public and protected pages**: anyone can read posts; creating and managing them requires login.
- **User profile**: dashboard with stats, list of own posts, change name, email and password.
- **Image preview** before upload and a **confirmation dialog** before deleting a post.
- **Responsive UI** with Bootstrap 5, Bootstrap Icons and reusable Blade components.
- **Demo data**: a seeder with a demo user, other users and posts with images.

### Key Technical Decisions

- **Authorization on the server, not only in the UI.**
  `PostPolicy` checks ownership; the controller calls `Gate::authorize()` before edit, update and delete, and Blade uses `@can` only to show or hide the buttons. Hiding a button alone would not protect the route.

- **Validation in a Form Request.**
  `PostRequest` holds the rules for both create and update, with clear Italian messages for image errors.

- **Login protection.**
  `RateLimiter` blocks repeated failed attempts (key: email + IP). The error message is always generic, so it does not reveal which emails are registered. After login the session is regenerated (session fixation); on logout the session is invalidated and the CSRF token regenerated.

- **Safe account updates.**
  The password change requires the current password (`current_password` rule). The email change uses `Rule::unique()->ignore()`, so duplicates are blocked while users can keep their own address. Passwords are hashed through the `hashed` cast.

- **Image storage.**
  Files are stored on the `public` disk; the database keeps only the path. On update the new file is saved before the old one is deleted; on delete the database row goes first, then the file, so no orphan files are left.

- **Performance.**
  `with('user')` (eager loading) avoids the N+1 query problem in post lists; `posts()->count()` counts in SQL instead of loading every post.

- **TypeScript in strict mode.**
  The entry point is `app.ts`. With `strict: true`, TypeScript forces null checks on DOM elements, so a script cannot crash on pages where an element does not exist.

### Testing

**40 feature tests** with PHPUnit, run on an in-memory SQLite database (`RefreshDatabase`):

- authentication, including rate limiting and the generic login error
- post CRUD and ownership rules (403 for other users, 404 for missing posts)
- image upload, validation and file cleanup (`Storage::fake`)
- profile updates and the dashboard (only the user's own posts)
- Home page with the latest posts

```bash
php artisan test
```

### Tech Stack

| Technology                    | Purpose                                     |
| ----------------------------- | ------------------------------------------- |
| PHP 8.2+ · Laravel 12         | Backend framework                           |
| Eloquent ORM                  | Models and relationships                    |
| MariaDB / MySQL or SQLite     | Relational database                         |
| Blade                         | Server-rendered views and components        |
| Bootstrap 5 · Bootstrap Icons | Layout, styling and icons                   |
| TypeScript · Vite             | Frontend scripts and asset build            |
| PHPUnit · Laravel Pint        | Testing and code style                      |
| Git · GitHub                  | Version control, branches and pull requests |

### Getting Started

**Requirements:** PHP 8.2+, Composer, Node.js and npm, Git. MariaDB/MySQL is optional (SQLite works out of the box).

```bash
git clone https://github.com/Pharkos/laravel-auth-posts.git
cd laravel-auth-posts

composer install
npm install

cp .env.example .env
php artisan key:generate
```

**Database:** `.env.example` uses SQLite by default. To use MariaDB/MySQL instead, create a database and set `DB_CONNECTION=mysql` and the `DB_*` values in `.env`.

```bash
php artisan storage:link          # makes uploaded images publicly accessible
php artisan migrate:fresh --seed  # creates the tables and the demo data

npm run dev          # terminal 1
php artisan serve    # terminal 2
```

Open `http://127.0.0.1:8000` and log in with the demo account:

- **Email:** `demo@example.com`
- **Password:** `password`

### Useful Commands

| Command             | What it does                             |
| ------------------- | ---------------------------------------- |
| `php artisan test`  | Runs the test suite                      |
| `npm run typecheck` | Checks TypeScript types (`tsc --noEmit`) |
| `npm run build`     | Builds the assets for production         |
| `./vendor/bin/pint` | Formats the PHP code                     |

### Development Approach

Each feature was developed on its own branch and merged through a pull request with a description, using small commits in the Conventional Commits style (`feat:`, `fix:`, `refactor:`, `test:`…). Dependencies are checked with `composer audit` and `npm audit`.

AI tools supported my learning (explanations, debugging and code review). I read, run and test every change before committing, with the goal of being able to explain every part of the code on my own.

### Author

**Vakhtang Pharkosadze** · Junior full-stack developer · Genoa, Italy · GitHub: [@Pharkos](https://github.com/Pharkos)

---

<a id="italiano"></a>

## 🇮🇹 Italiano

### Descrizione

Progetto di portfolio sviluppato passo dopo passo per capire come funziona un'applicazione Laravel nel suo insieme: routing, controller, Eloquent, autenticazione, autorizzazione, upload di file, test e un piccolo frontend in TypeScript.

L'interfaccia è in italiano.

### Funzionalità

- **Autenticazione**: registrazione, login e logout (basati su sessione), con **limite ai tentativi** di login (5 tentativi per email + IP).
- **CRUD dei post** con **immagine** facoltativa (JPG, PNG o WEBP, max 2 MB) e paginazione.
- **Regole di proprietà**: solo l'autore può modificare o eliminare un post (`PostPolicy`).
- **Pagine pubbliche e protette**: chiunque può leggere i post; per crearli e gestirli serve il login.
- **Profilo utente**: dashboard con statistiche, elenco dei propri post, modifica di nome, email e password.
- **Anteprima dell'immagine** prima dell'upload e **finestra di conferma** prima di eliminare un post.
- **Interfaccia responsive** con Bootstrap 5, Bootstrap Icons e componenti Blade riutilizzabili.
- **Dati demo**: un seeder con un utente demo, altri utenti e post con immagini.

### Scelte tecniche principali

- **Autorizzazione sul server, non solo nell'interfaccia.**
  `PostPolicy` verifica la proprietà del post; il controller chiama `Gate::authorize()` prima di modifica, aggiornamento ed eliminazione, mentre Blade usa `@can` solo per mostrare o nascondere i pulsanti. Nascondere un pulsante non basterebbe a proteggere la route.

- **Validazione in una Form Request.**
  `PostRequest` contiene le regole sia per la creazione sia per la modifica, con messaggi chiari in italiano per gli errori sull'immagine.

- **Protezione del login.**
  `RateLimiter` blocca i tentativi falliti ripetuti (chiave: email + IP). Il messaggio di errore è sempre generico, così non rivela quali email sono registrate. Dopo il login la sessione viene rigenerata (session fixation); al logout la sessione viene invalidata e il token CSRF rigenerato.

- **Aggiornamento sicuro dell'account.**
  Per cambiare la password serve quella attuale (regola `current_password`). Per l'email si usa `Rule::unique()->ignore()`: i duplicati sono bloccati, ma l'utente può mantenere il proprio indirizzo. Le password vengono salvate con hash tramite il cast `hashed`.

- **Gestione delle immagini.**
  I file sono salvati sul disco `public`; nel database si salva solo il percorso. In modifica si salva prima il nuovo file e poi si elimina il vecchio; in eliminazione si cancella prima il record e poi il file, così non restano file orfani.

- **Prestazioni.**
  `with('user')` (eager loading) evita il problema delle query N+1 negli elenchi dei post; `posts()->count()` conta in SQL senza caricare tutti i post.

- **TypeScript in modalità strict.**
  L'entry point è `app.ts`. Con `strict: true` TypeScript obbliga a controllare se gli elementi del DOM sono `null`, così uno script non si blocca nelle pagine in cui un elemento non esiste.

### Test

**40 feature test** con PHPUnit, eseguiti su un database SQLite in memoria (`RefreshDatabase`):

- autenticazione, compresi il limite ai tentativi e l'errore generico al login
- CRUD dei post e regole di proprietà (403 per gli altri utenti, 404 per i post inesistenti)
- upload delle immagini, validazione e pulizia dei file (`Storage::fake`)
- modifica del profilo e dashboard (solo i post dell'utente)
- Home con gli ultimi post

```bash
php artisan test
```

### Tecnologie

| Tecnologia                    | Utilizzo                                     |
| ----------------------------- | -------------------------------------------- |
| PHP 8.2+ · Laravel 12         | Framework backend                            |
| Eloquent ORM                  | Model e relazioni                            |
| MariaDB / MySQL o SQLite      | Database relazionale                         |
| Blade                         | View lato server e componenti                |
| Bootstrap 5 · Bootstrap Icons | Layout, stile e icone                        |
| TypeScript · Vite             | Script frontend e build degli asset          |
| PHPUnit · Laravel Pint        | Test e stile del codice                      |
| Git · GitHub                  | Controllo di versione, branch e pull request |

### Installazione

**Requisiti:** PHP 8.2+, Composer, Node.js e npm, Git. MariaDB/MySQL è facoltativo (SQLite funziona senza configurazione).

```bash
git clone https://github.com/Pharkos/laravel-auth-posts.git
cd laravel-auth-posts

composer install
npm install

cp .env.example .env
php artisan key:generate
```

**Database:** `.env.example` usa SQLite come predefinito. Per usare MariaDB/MySQL, creare un database e impostare `DB_CONNECTION=mysql` e i valori `DB_*` nel file `.env`.

```bash
php artisan storage:link          # rende accessibili le immagini caricate
php artisan migrate:fresh --seed  # crea le tabelle e i dati demo

npm run dev          # terminale 1
php artisan serve    # terminale 2
```

Aprire `http://127.0.0.1:8000` e accedere con l'account demo:

- **Email:** `demo@example.com`
- **Password:** `password`

### Comandi utili

| Comando             | Cosa fa                                      |
| ------------------- | -------------------------------------------- |
| `php artisan test`  | Esegue i test                                |
| `npm run typecheck` | Controlla i tipi TypeScript (`tsc --noEmit`) |
| `npm run build`     | Crea gli asset per la produzione             |
| `./vendor/bin/pint` | Formatta il codice PHP                       |

### Approccio allo sviluppo

Ogni funzionalità è stata sviluppata su un branch dedicato e unita tramite pull request con descrizione, con commit piccoli nello stile Conventional Commits (`feat:`, `fix:`, `refactor:`, `test:`…). Le dipendenze vengono controllate con `composer audit` e `npm audit`.

Gli strumenti di AI hanno supportato il mio apprendimento (spiegazioni, debugging e revisione del codice). Leggo, eseguo e testo ogni modifica prima del commit, con l'obiettivo di saper spiegare autonomamente ogni parte del codice.

### Autore

**Vakhtang Pharkosadze** · Sviluppatore full-stack junior · Genova · GitHub: [@Pharkos](https://github.com/Pharkos)
