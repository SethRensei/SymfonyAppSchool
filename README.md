# 📚 SymfonyAppSchool

Application web de gestion scolaire développée avec Symfony 7.3 pour gérer l'ensemble des opérations d'un établissement scolaire.

## 🚀 Fonctionnalités

- **Gestion des élèves** : Inscription, profils, suivi académique
- **Gestion du personnel** : Enseignants, administration, rôles
- **Système de notes** : Évaluations, bulletins, moyennes
- **Génération de bulletins PDF** : Rapports automatisés
- **Gestion des paiements** : Frais de scolarité, suivi financier
- **Authentification sécurisée** : Rôles et permissions
- **Interface d'administration** : Tableau de bord complet

## 🛠️ Technologies

- **Framework** : Symfony 7.3
- **PHP** : >= 8.2
- **Base de données** : MySQL/MariaDB
- **ORM** : Doctrine ORM 3.5
- **Templates** : Twig
- **PDF** : DomPDF 3.1
- **Tests** : PHPUnit 12.3

## 📋 Prérequis

- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Node.js (pour les assets)
- Docker (optionnel)

## ⚡ Installation

1. **Cloner le projet**
```bash
git clone https://github.com/SethRensei/SymfonyAppSchool.git
cd SymfonyAppSchool
```

2. **Installer les dépendances**
```bash
composer install
```

3. **Configuration de l'environnement**
```bash
cp .env .env.local
# Éditer .env.local avec vos paramètres de base de données
```

4. **Créer la base de données**
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

5. **Charger les données de test (optionnel)**
```bash
php bin/console doctrine:fixtures:load
```

6. **Démarrer le serveur**
```bash
symfony server:start
# ou
php -S localhost:8000 -t public/
```

## 🐳 Installation avec Docker

```bash
docker-compose up -d
```

## 🧪 Tests

```bash
# Tous les tests
php bin/phpunit

# Tests spécifiques
php bin/phpunit tests/Unit/
php bin/phpunit tests/Functional/
```

## 📁 Structure du projet

```
src/
├── Controller/         # Contrôleurs (Admin + Public)
├── DTO/               # Data Transfer Objects
├── Entity/            # Entités Doctrine
├── Enum/              # Énumérations
├── EventListener/     # Écouteurs d'événements
├── Form/              # Formulaires Symfony
├── Repository/        # Repositories Doctrine
├── Security/          # Authentification et autorisation
├── Service/           # Services métier
└── Twig/              # Extensions Twig

config/                # Configuration Symfony
migrations/            # Migrations de base de données
public/                # Point d'entrée web
templates/             # Templates Twig
tests/                 # Tests unitaires et fonctionnels
```

## 🔧 Configuration

### Variables d'environnement principales

```env
# Base de données
DATABASE_URL="mysql://user:password@127.0.0.1:3306/symfony_school"

# Mailer
MAILER_DSN=smtp://localhost

# Environnement
APP_ENV=dev
APP_SECRET=your-secret-key
```

## 📖 Utilisation

### Accès à l'application

- **Interface publique** : `http://localhost:8000`
- **Administration** : `http://localhost:8000/admin`

### Comptes par défaut (après fixtures)

- **Admin** : admin@school.com / password
- **Enseignant** : teacher@school.com / password
- **Élève** : student@school.com / password

## 🤝 Contribution

1. Fork le projet
2. Créer une branche feature (`git checkout -b feature/nouvelle-fonctionnalite`)
3. Commit les changements (`git commit -am 'Ajout nouvelle fonctionnalité'`)
4. Push vers la branche (`git push origin feature/nouvelle-fonctionnalite`)
5. Créer une Pull Request

## 📝 Standards de code

- PSR-12 pour le style de code
- PHPStan niveau 6 pour l'analyse statique
- Tests unitaires obligatoires pour les nouvelles fonctionnalités

## 🐛 Signaler un bug

Créer une issue sur GitHub avec :
- Description détaillée du problème
- Étapes pour reproduire
- Environnement (OS, PHP, navigateur)
- Logs d'erreur si disponibles

## 📄 Licence

Ce projet est sous licence propriétaire. Voir le fichier `LICENSE` pour plus de détails.

## 👥 Équipe

- **Développeur principal** : [Votre nom]
- **Contact** : [votre-email@domain.com]

## 🔗 Liens utiles

- [Documentation Symfony](https://symfony.com/doc)
- [Doctrine ORM](https://www.doctrine-project.org/projects/orm.html)
- [Twig](https://twig.symfony.com/)
