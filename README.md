# Grimoire — Application de Gestion de Projets de Recherche

Grimoire est une application Laravel de gestion de projets de recherche universitaire. Elle permet une gestion fine des accès par projet (rôles `responsable`, `chercheur`, `etudiant_assistant`), l'archivage sécurisé (SoftDeletes), et le traitement asynchrone des notifications et rapports de clôture via les queues Laravel.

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
   - **Ajout de membre** (`MemberAddedToProject` -> `SendProjectMemberNotification`) : Déclenche l'envoi d'une notification asynchrone `ShouldQueue` au nouvel arrivant.
   - **Clôture de projet** (`ProjectClosed` -> `GenerateProjectClosureReport`) : Génère un rapport de synthèse transmis aux membres du projet.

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

Options recommandées pour le développement :

```bash
php artisan queue:work --queue=default --tries=3 --timeout=60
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

## 🔍 Exécution des Tests

```bash
php artisan test
```

L'ensemble des 42 tests d'intégration et unitaires valident le respect strict de l'ensemble des règles de gestion et User Stories.

