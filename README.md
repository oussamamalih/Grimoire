# Grimoire — Application de Gestion de Projets de Recherche

Grimoire est une application web conçue pour faciliter le suivi des projets de recherche, la gestion des équipes académiques (rôles `responsable`, `chercheur`, `etudiant_assistant`), l'archivage sécurisé (SoftDeletes) et le traitement asynchrone des notifications et des rapports de synthèse.

---

## 📌 Liens de livrables

- **Jira Board** : `https://aya04sadiq.atlassian.net/jira/software/projects/GRIM/boards/333/backlog`
- **Dépôt GitHub** : `https://github.com/oussamamalih/Grimoire`

---

## 🚀 Key Features & Business Rules

1. **Authentification & Redirection** :
   - Accès restreint via le middleware `auth`. Tout visiteur anonyme tentant d'accéder à une route protégée est automatiquement redirigé vers `/login`.

2. **Rôles par Projet (Table Pivot `project_user`)** :
   - **`responsable`** : Gestion complète du projet (édition, archivage SoftDeletes, clôture, gestion des membres). Un projet possède **toujours au moins un responsable**.
   - **`chercheur`** : Consultation du projet et mise à jour de l'avancement (`avancement` %), sans pouvoir modifier les informations générales ni les membres.
   - **`etudiant_assistant`** : Accès en lecture seule.

3. **SoftDeletes (Archivage)** :
   - La suppression d'un projet par un responsable effectue un archivage (`deleted_at`). Les projets archivés disparaissent des listes actives mais restent consultables via la vue `projects.archived`.

4. **Traitements Asynchrones (Events / Listeners / Queues)** :
   - **Ajout de membre** (`MemberAdded` -> `SendMemberNotification`) : Déclenche l'envoi d'une notification asynchrone `ShouldQueue` au nouvel arrivant enregistrée dans la table `notifications`.
   - **Clôture de projet** (`ProjectClosed` -> `GenerateProjectReport`) : Génère un rapport de synthèse au format `.txt` enregistré dans le stockage local (`storage/app/reports/`).

5. **Optimisation des performances** :
   - Élimination des requêtes N+1 grâce au chargement systématique `with('users')`.

---

## 🛠️ Stack Technique

- **Framework** : Laravel 11 / PHP 8.2+
- **Frontend** : Blade, Vite, Tailwind CSS
- **Base de données** : SQLite / MySQL
- **File d'attente (Queue)** : Driver `database` (`jobs` table)

---

## ⚡ Configuration & Lancement des Queues

Le système d'évènements utilise les Queues Laravel avec le driver `database`.

Dans le fichier `.env` :

```env
QUEUE_CONNECTION=database
```

Pour exécuter le worker de file d'attente en tâche de fond :

```bash
php artisan queue:work
```

---

## 📦 Installation & Démarrage

```bash
# 1. Cloner le projet & installer les dépendances Composer
composer install

# 2. Installer les dépendances NPM & compiler les assets
npm install
npm run build

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 4. Exécuter les migrations et le seeder de test
php artisan migrate:fresh --seed

# 5. Lancer le serveur local
php artisan serve
```

---

## 🧪 Seeder de démonstration

La commande `php artisan migrate:fresh --seed` crée 3 utilisateurs par défaut :

- **Responsable** : `responsable@example.com` / `password`
- **Chercheur** : `chercheur@example.com` / `password`
- **Étudiant Assistant** : `assistant@example.com` / `password`

---

## ⚡ Architecture Asynchrone

### 🔔 Événements & Listeners

#### **Flux 1 : Ajout d'un membre**
Lorsqu'un responsable ajoute un nouvel utilisateur à un projet :
1. L'action est traitée par `ProjectUserController::store()`.
2. L'événement `App\Events\MemberAdded` est dispatché.
3. Le listener `App\Listeners\SendMemberNotification` capte l'événement et l'empile de façon asynchrone (`ShouldQueue`).
4. Le worker traite la tâche et envoie la notification `App\Notifications\MemberAddedNotification` via le canal `database`.

#### **Flux 2 : Clôture de Projet**
Lorsqu'un projet est clôturé (statut mis à jour vers `cloture`) :
1. L'action est traitée par `ProjectController::update()`.
2. L'événement `App\Events\ProjectClosed` est dispatché avec le modèle `Project`.
3. Le listener `App\Listeners\GenerateProjectReport` capte l'événement et l'empile de façon asynchrone (`ShouldQueue`).
4. Le worker exécute la tâche et compile un rapport de synthèse au format `.txt` dans `storage/app/reports/`.

---

## 🔍 Exécution des Tests

```bash
php artisan test
```

