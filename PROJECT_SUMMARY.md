# 📚 SymfonyAppSchool - Résumé du Projet

## 🎯 Description Générale

Application web de gestion scolaire développée avec **Symfony 7.3** et **PHP 8.2+**. Elle permet de gérer l'ensemble des opérations d'un établissement scolaire : élèves, personnel, notes, bulletins, paiements, etc.

---

## 🏗️ Architecture Technique

### Stack Technologique
| Composant | Version/Technologie |
|-----------|---------------------|
| Framework | Symfony 7.3 |
| PHP | >= 8.2 |
| ORM | Doctrine ORM 3.5 |
| Base de données | MySQL/MariaDB (via Doctrine DBAL 3) |
| Moteur de templates | Twig 3.x |
| Génération PDF | DomPDF 3.1 |
| Upload fichiers | VichUploaderBundle 2.7 |
| Authentification | Symfony Security Bundle |
| Envoi emails | Symfony Mailer |
| Tests | PHPUnit 12.3 |

### Structure des Dossiers
```
src/
├── Controller/         # Contrôleurs (Admin + Public)
├── DTO/               # Data Transfer Objects
├── Entity/            # Entités Doctrine (18 entités)
├── Enum/              # Énumérations PHP 8.1+
├── EventListener/     # Listeners Doctrine
├── Form/              # Types de formulaires
├── Repository/        # Repositories Doctrine
├── Security/          # Authentification personnalisée
├── Service/           # Services métier
└── Twig/              # Extensions Twig
```

---

## 📊 Modèle de Données

### Entités Principales

#### 👨‍🎓 Student (Élève)
- Matricule auto-généré
- Informations personnelles (nom, prénom, date/lieu naissance, genre, nationalité)
- Contact (adresse, téléphone, email)
- Liens : Classe, Parent, Location, SchoolYear
- Relations : Notes, Payments, ReportCards

#### 👨‍🏫 Staff (Personnel)
- Informations personnelles complètes
- Photo (via VichUploader)
- Informations bancaires (RIB, compte)
- Contact d'urgence
- Relations : Sections, Rôles, ClasseSubjects

#### 📝 ReportCard (Bulletin)
- Lié à un élève et une année scolaire
- Type d'examen (1er, 2ème, 3ème trimestre)
- Collection de Notes
- Calcul automatique de la moyenne générale

#### 📊 Note
- Liée à un élève, une matière (ClasseSubject) et un bulletin
- Composantes : Devoir, Interrogation, Composition
- Calcul automatique de la moyenne pondérée par coefficient

#### 💰 Payment (Paiement)
- Types : Inscription, Scolarité, etc. (enum STransaction)
- Montant avec validation
- Période de paiement
- Lié à un élève et une année scolaire

#### 🏫 Classe
- Nom, Cycle (enum), Catégorie (enum)
- Relations : Students, ClasseSubjects

#### 📚 Subjects / ClasseSubject
- Matières avec coefficients
- Association classe-matière-enseignant

#### 👨‍👩‍👧 ParentStudent
- Informations du parent/tuteur
- Contact d'urgence
- Profession
- Relation avec plusieurs élèves

#### 🗓️ SchoolYear (Année Scolaire)
- Label (ex: "2024-2025")
- Statut en cours (ongoing)

### Énumérations (Enums)
| Enum | Valeurs |
|------|---------|
| Gender | Masculin, Féminin |
| Cycle | Primaire, Secondaire, etc. |
| Category | Francophone, Anglophone |
| ExamEnum | 1er, 2ème, 3ème Trimestre |
| STransaction | Types de paiements |
| Roles | Rôles du personnel |

---

## 🔐 Système d'Authentification

### Rôles Utilisateurs
- `ROLE_RECEPTIONIST` : Rôle par défaut
- `ROLE_VERIFIED` : Utilisateur vérifié par email
- `ROLE_ADMIN` : Administrateur
- `ROLE_ADVISOR` : Conseiller
- `ROLE_DIRECTOR` : Directeur
- `ROLE_MANAGER` : Gestionnaire

### Sécurité
- Authentification personnalisée (`AppAuthenticator`)
- Vérification email (`EmailVerifier`)
- Mot de passe avec règles strictes (lettres, chiffres, caractères spéciaux)
- Remember Me activé
- Protection CSRF

### Contrôle d'Accès
```yaml
access_control:
  - { path: ^/admin, roles: [ROLE_VERIFIED, ROLE_ADMIN, ROLE_ADVISOR] }
```

---

## 🖥️ Fonctionnalités Existantes

### Partie Publique (Frontend)
- ✅ Page d'accueil
- ✅ Page "À propos" avec équipe
- ✅ Formulaire de pré-inscription (envoi email)
- ✅ Formulaire de contact (envoi email)
- ✅ Page examens (placeholder)
- ✅ Authentification (login/logout)

### Partie Administration (Backend)
- ✅ Dashboard avec statistiques
- ✅ Gestion des élèves (CRUD complet)
- ✅ Gestion du personnel (CRUD + photo)
- ✅ Gestion des classes
- ✅ Gestion des matières et associations classe-matière
- ✅ Gestion des parents d'élèves
- ✅ Gestion des paiements
- ✅ Gestion des bulletins de notes
- ✅ Génération PDF des bulletins
- ✅ Gestion des utilisateurs
- ✅ Gestion des rôles du personnel
- ✅ Gestion des sections/départements
- ✅ Gestion de l'équipe (page À propos)
- ✅ Gestion du contenu "À propos"

---

## 🔧 Points d'Amélioration Identifiés

### 🔴 Priorité Haute

#### 1. Tests Unitaires et Fonctionnels
- **État actuel** : Dossier `tests/` quasi vide (seulement `bootstrap.php`)
- **Recommandation** : Ajouter des tests pour les services critiques, les entités et les contrôleurs

#### 2. Gestion des Erreurs
- **État actuel** : Pas de gestion centralisée des exceptions
- **Recommandation** : Créer un `ExceptionListener` et des pages d'erreur personnalisées

#### 3. Validation des Données
- **État actuel** : Validation basique sur les entités
- **Recommandation** : Ajouter des contraintes de validation plus poussées (ex: validation croisée entre champs)

#### 4. Sécurité des Fichiers Uploadés
- **État actuel** : VichUploader configuré mais pas de scan antivirus
- **Recommandation** : Ajouter une validation plus stricte des fichiers

### 🟡 Priorité Moyenne

#### 5. API REST
- **État actuel** : Aucune API
- **Recommandation** : Créer une API pour permettre l'intégration mobile ou avec d'autres systèmes
- **Suggestion** : Utiliser API Platform ou créer des endpoints JSON manuels

#### 6. Système de Notifications
- **État actuel** : Emails basiques
- **Recommandation** : 
  - Notifications en temps réel (Mercure)
  - Notifications push
  - SMS pour les parents (Twilio/Vonage)

#### 7. Tableau de Bord Amélioré
- **État actuel** : Dashboard basique
- **Recommandation** :
  - Graphiques interactifs (Chart.js déjà présent)
  - KPIs dynamiques
  - Filtres par période/classe

#### 8. Gestion des Absences et Retards
- **État actuel** : Non implémenté
- **Recommandation** : Créer une entité `Attendance` avec :
  - Date, Élève, Type (absence/retard)
  - Justification
  - Notification automatique aux parents

#### 9. Emploi du Temps
- **État actuel** : Non implémenté
- **Recommandation** : 
  - Entité `Schedule` / `TimeSlot`
  - Interface calendrier (FullCalendar.js)
  - Export PDF/iCal

#### 10. Système de Messagerie Interne
- **État actuel** : Non implémenté
- **Recommandation** : Communication parents-enseignants-administration

### 🟢 Priorité Basse (Nice to Have)

#### 11. Internationalisation (i18n)
- **État actuel** : Messages en français hardcodés
- **Recommandation** : Utiliser le composant Translation de Symfony

#### 12. Mode Hors-Ligne (PWA)
- **État actuel** : Application web classique
- **Recommandation** : Service Worker pour consultation hors-ligne

#### 13. Export de Données
- **État actuel** : PDF pour bulletins uniquement
- **Recommandation** : 
  - Export Excel/CSV des listes
  - Export statistiques
  - Rapports personnalisables

#### 14. Historique et Audit
- **État actuel** : Pas de traçabilité des modifications
- **Recommandation** : 
  - Utiliser DoctrineExtensions (Loggable)
  - Journal des actions utilisateurs

#### 15. Gestion des Documents
- **État actuel** : Photos du personnel uniquement
- **Recommandation** :
  - Documents administratifs des élèves
  - Certificats de scolarité
  - Attestations diverses

#### 16. Portail Parents/Élèves
- **État actuel** : Accès admin uniquement
- **Recommandation** :
  - Espace parent pour consulter notes/absences
  - Espace élève pour consulter emploi du temps

#### 17. Gestion Financière Avancée
- **État actuel** : Paiements basiques
- **Recommandation** :
  - Échéanciers de paiement
  - Relances automatiques
  - Rapports financiers
  - Intégration paiement en ligne

#### 18. Bibliothèque Scolaire
- **État actuel** : Non implémenté
- **Recommandation** : Gestion des emprunts de livres

---

## 🛠️ Améliorations Techniques

### Code Quality
```bash
# Outils recommandés à ajouter
composer require --dev phpstan/phpstan
composer require --dev squizlabs/php_codesniffer
composer require --dev friendsofphp/php-cs-fixer
```

### Performance
- [ ] Ajouter du cache Redis/Memcached
- [ ] Optimiser les requêtes Doctrine (eager loading)
- [ ] Implémenter la pagination sur toutes les listes
- [ ] Minifier les assets CSS/JS

### DevOps
- [ ] Dockerfile pour containerisation
- [ ] CI/CD (GitHub Actions / GitLab CI)
- [ ] Environnement de staging
- [ ] Backups automatisés de la BDD

### Documentation
- [ ] README.md avec instructions d'installation
- [ ] Documentation API (si créée)
- [ ] Guide utilisateur

---

## 📁 Fichiers de Configuration Clés

| Fichier | Description |
|---------|-------------|
| `.env` | Variables d'environnement |
| `config/packages/security.yaml` | Configuration sécurité |
| `config/packages/doctrine.yaml` | Configuration BDD |
| `config/packages/vich_uploader.yaml` | Configuration uploads |
| `config/services.yaml` | Services et injection de dépendances |

---

## 🚀 Prochaines Étapes Suggérées

1. **Court terme (1-2 semaines)**
   - Ajouter des tests unitaires pour les services existants
   - Implémenter la gestion des absences
   - Améliorer le dashboard avec des graphiques

2. **Moyen terme (1-2 mois)**
   - Créer une API REST basique
   - Implémenter l'emploi du temps
   - Ajouter le système de notifications

3. **Long terme (3-6 mois)**
   - Portail parents/élèves
   - Application mobile (ou PWA)
   - Gestion financière avancée

---

## 📝 Notes Techniques

### Calcul des Moyennes
Le système utilise une formule pondérée :
```php
// Note.php
$c_moy = (homework + departmental_duty) / 2;
$g_moy = ($c_moy + composition) / 2;
$final = $g_moy * coefficient;
```

### Génération des Matricules
Gérée par `StudentListener` (EventListener Doctrine) - génération automatique à la création.

### Classement des Élèves
Implémenté dans `ReportCardController` avec gestion des ex-aequo.

---

*Document généré le 24/12/2024*
