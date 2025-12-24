# 🌱 Data Fixtures (Seeds) - Production-like Data

## Installation

```bash
composer require --dev doctrine/doctrine-fixtures-bundle
```

## Utilisation

```bash
# Charger les fixtures (efface les données existantes)
php bin/console doctrine:fixtures:load

# Sans confirmation
php bin/console doctrine:fixtures:load --no-interaction
```

## 📊 Données créées (Production-like)

### Utilisateurs (7)
| Email | Mot de passe | Rôle |
|-------|--------------|------|
| admin@sharonschool.cm | Sharon@2024 | ROLE_ADMIN |
| directeur@sharonschool.cm | Sharon@2024 | ROLE_DIRECTOR |
| censeur@sharonschool.cm | Sharon@2024 | ROLE_ADVISOR |
| sg@sharonschool.cm | Sharon@2024 | ROLE_ADVISOR |
| comptable@sharonschool.cm | Sharon@2024 | ROLE_MANAGER |
| secretaire@sharonschool.cm | Sharon@2024 | ROLE_RECEPTIONIST |
| secretaire2@sharonschool.cm | Sharon@2024 | ROLE_RECEPTIONIST |

### Statistiques
| Entité | Quantité |
|--------|----------|
| Locations (sites) | 3 |
| Années scolaires | 4 (2021-2025) |
| Classes | 22 (Maternelle → Terminale) |
| Matières | 21 |
| Rôles du personnel | 10 |
| Sections | 9 |
| Personnel (Staff) | 31 |
| Associations classe-matière | ~150 |
| Parents | 150 |
| **Élèves** | **~800** |
| Paiements | ~2500 |
| Équipe (About) | 6 |

### Répartition des élèves par classe
| Cycle | Classes | Élèves/classe |
|-------|---------|---------------|
| Maternelle | 3 | 25-30 |
| Primaire | 6 | 35-48 |
| Collège | 5 | 25-50 |
| Lycée | 8 | 30-40 |

### Données réalistes
- ✅ Noms camerounais authentiques (50+ noms/prénoms)
- ✅ Villes du Cameroun (10 villes)
- ✅ Professions variées (20 professions)
- ✅ Numéros de téléphone format camerounais
- ✅ Emails professionnels
- ✅ Dates de naissance cohérentes par cycle
- ✅ Paiements (inscription + scolarité mensuelle)
- ✅ Coefficients réalistes par matière/classe
