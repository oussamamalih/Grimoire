# Grimoire — Plateforme de Gestion de Projets de Recherche

Grimoire est une application web conçue pour faciliter le suivi des projets de recherche, la gestion des équipes académiques et le traitement asynchrone des notifications et des rapports de synthèse.

---

## 🛠️ Stack Technique

* **Framework** : Laravel ^13.8
* **Langage** : PHP ^8.3
* **Base de données** : SQLite (environnement local)
* **Assets** : Tailwind CSS, Vite
* **Tests** : PHPUnit ^12.5

---

## 👥 Rôles du Projet

L'application attribue un rôle spécifique à chaque membre au sein d'un projet via la table pivot `project_user` :
* **Responsable** : Dispose d'un contrôle total sur le projet (édition, suppression, ajout/retrait des membres).
* **Chercheur** : Peut consulter le projet et mettre à jour le pourcentage d'avancement.
* **Étudiant Assistant** : Dispose d'un accès en lecture seule.

---

## ⚙️ Installation & Configuration

1. **Cloner le dépôt** :
   ```bash
   git clone <repository-url>
   cd Grimoire
   ```

2. **Installer les dépendances** :
   ```bash
   composer install
   npm install
   ```

3. **Configurer l'environnement** :
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. **Exécuter les migrations et le seeding** :
   ```bash
   php artisan migrate --seed
   ```

5. **Compiler les assets front-end** :
   ```bash
   npm run build
   ```

---

## ⚡ Architecture Asynchrone (Partie Wiam)

La partie asynchrone gère de manière transparente les traitements lourds (envoi de notifications, écriture de rapports) en arrière-plan afin d'améliorer la réactivité de l'application.

### 📋 1. Files d'attente (Queues)
* **Connexion** : L'application utilise le pilote de base de données (`database`).
* **Variable d'environnement** : `QUEUE_CONNECTION=database`
* **Lancement du Worker** :
  Pour traiter les tâches en arrière-plan, lancez le worker artisan :
  ```bash
  php artisan queue:work
  ```
  *(En environnement de développement, le script `npm run dev` configure automatiquement le `queue:listen` en parallèle).*

---

### 🔔 2. Événements & Listeners

#### **Flux 1 : Ajout d'un membre**
Lorsqu'un responsable ajoute un nouvel utilisateur à un projet :
1. L'action est traitée par `ProjectUserController::store()`.
2. L'événement `App\Events\MemberAdded` est dispatché avec l'utilisateur, le projet et le rôle attribué.
3. Le listener `App\Listeners\SendMemberNotification` capte l'événement et l'empile de façon asynchrone (`ShouldQueue`).
4. Le worker traite la tâche et envoie la notification `App\Notifications\MemberAddedNotification` via le canal `database`.
5. La notification est enregistrée dans la table `notifications` et est visible sur le tableau de bord de l'utilisateur.

```text
Action (Ajout Membre)
        ↓
MemberAdded (Event)
        ↓
SendMemberNotification (Listener)
        ↓ [ShouldQueue]
Base de données (Table jobs)
        ↓ (php artisan queue:work)
MemberAddedNotification (Notification)
        ↓ [database channel]
Table notifications (Affichage dans l'UI)
```

#### **Flux 2 : Clôture de Projet**
Lorsqu'un projet est clôturé (statut mis à jour vers `cloture`) :
1. L'action est traitée par `ProjectController::update()`.
2. L'événement `App\Events\ProjectClosed` est dispatché avec le modèle `Project`.
3. Le listener `App\Listeners\GenerateProjectReport` capte l'événement et l'empile de façon asynchrone (`ShouldQueue`).
4. Le worker exécute la tâche et compile un rapport de synthèse au format texte brut `.txt`.
5. Le rapport inclut le titre, la description, l'avancement, la date de clôture ainsi que la liste exhaustive des membres et leurs rôles.
6. Le fichier est archivé automatiquement dans le stockage local :
   `storage/app/reports/rapport_projet_{id}_{timestamp}.txt`

```text
Action (Projet Clôturé)
        ↓
ProjectClosed (Event)
        ↓
GenerateProjectReport (Listener)
        ↓ [ShouldQueue]
Base de données (Table jobs)
        ↓ (php artisan queue:work)
Écriture du fichier rapport (.txt)
        ↓
storage/app/reports/rapport_projet_{id}_{timestamp}.txt
```

---

## 🧪 Tests de la partie Asynchrone

Les fonctionnalités asynchrones sont couvertes par une suite complète de tests d'intégration dans `tests/Feature/` :
* **`MemberAddedEventTest`** : Vérifie le déclenchement de l'événement, la mise en file d'attente du listener, l'envoi de la notification et l'intégrité des données stockées dans la base de données.
* **`ProjectClosedEventTest`** : Vérifie la transition vers l'état `cloture`, l'interception de l'événement, l'exécution asynchrone du listener et l'écriture physique du rapport de synthèse dans le disque local.

Pour lancer tous les tests de l'application :
```bash
php artisan test
```
