<?php

namespace App\DataFixtures;

use App\Entity\{About, Classe, ClasseSubject, Location, ParentStudent, Payment, SchoolYear, Sections, Staff, StaffAndRoles, StaffRoles, StaffSections, Student, Subjects, Team, User};
use App\Enum\{Category, Cycle, Gender, SectionType, STransaction};
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private array $firstNamesMale = ['Alain', 'Bernard', 'Charles', 'David', 'Emmanuel', 'François', 'Gaston', 'Henri', 'Isaac', 'Jean', 'Kevin', 'Louis', 'Marc', 'Nicolas', 'Olivier', 'Paul', 'Quentin', 'Robert', 'Serge', 'Thomas', 'Ulrich', 'Victor', 'William', 'Xavier', 'Yves', 'Zacharie', 'Arnaud', 'Bruno', 'Cédric', 'Daniel', 'Éric', 'Fabrice', 'Gilles', 'Hervé', 'Ivan', 'Jacques', 'Kévin', 'Laurent', 'Michel', 'Nathan', 'Patrick', 'Raymond', 'Stéphane', 'Thierry', 'Vincent'];
    
    private array $firstNamesFemale = ['Alice', 'Béatrice', 'Claire', 'Diane', 'Émilie', 'Françoise', 'Gabrielle', 'Hélène', 'Isabelle', 'Julie', 'Karine', 'Laure', 'Marie', 'Nathalie', 'Odette', 'Patricia', 'Rachel', 'Sophie', 'Thérèse', 'Ursule', 'Valérie', 'Wendy', 'Yvonne', 'Zoé', 'Angèle', 'Brigitte', 'Cécile', 'Denise', 'Estelle', 'Florence', 'Gisèle', 'Henriette', 'Irène', 'Jeanne', 'Léonie', 'Marguerite', 'Nadège', 'Pauline', 'Rosalie', 'Sandrine', 'Tatiana', 'Viviane'];
    
    private array $lastNames = ['ABENA', 'ATANGANA', 'BIYA', 'BELLA', 'CHOUPO', 'DJOMO', 'EKANI', 'ESSOMBA', 'FOPA', 'FOTSO', 'GUIMDO', 'HAPPI', 'ITOUA', 'JATO', 'KANA', 'KAMGA', 'LOBE', 'MEKA', 'MBARGA', 'MVONDO', 'NDONGO', 'NKOULOU', 'NGUEMA', 'ONANA', 'OWONA', 'POKAM', 'RIGOBERT', 'SIMO', 'TAGNE', 'TAMBA', 'ABANDA', 'BIKELE', 'DONFACK', 'EBONGUE', 'FOKOU', 'GHOGOMU', 'HAMADOU', 'ISSA', 'JIOFACK', 'KENFACK', 'LAMBO', 'MBOUA', 'NANA', 'OUMAROU', 'PENDA', 'SAIDOU', 'TCHINDA', 'WAMBA', 'YOMBI', 'ZANG'];

    private array $cities = ['Douala', 'Yaoundé', 'Bafoussam', 'Bamenda', 'Garoua', 'Maroua', 'Ngaoundéré', 'Bertoua', 'Ebolowa', 'Kribi'];
    
    private array $professions = ['Ingénieur', 'Médecin', 'Avocat', 'Enseignant', 'Commerçant', 'Comptable', 'Infirmier', 'Pharmacien', 'Architecte', 'Banquier', 'Entrepreneur', 'Fonctionnaire', 'Agriculteur', 'Chauffeur', 'Mécanicien', 'Électricien', 'Menuisier', 'Couturier', 'Coiffeur', 'Restaurateur'];

    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        // === USERS ===
        $users = [
            ['admin@sharonschool.cm', 'ADMIN Système', 'Administrateur', ['ROLE_ADMIN']],
            ['directeur@sharonschool.cm', 'KAMGA Jean-Pierre', 'Directeur Général', ['ROLE_DIRECTOR', 'ROLE_ADMIN']],
            ['censeur@sharonschool.cm', 'FOTSO Michel', 'Censeur', ['ROLE_ADVISOR']],
            ['sg@sharonschool.cm', 'BELLA Martine', 'Surveillant Général', ['ROLE_ADVISOR']],
            ['comptable@sharonschool.cm', 'NKOLO Marie', 'Comptable', ['ROLE_MANAGER']],
            ['secretaire@sharonschool.cm', 'EYENGA Claire', 'Secrétaire', ['ROLE_RECEPTIONIST']],
            ['secretaire2@sharonschool.cm', 'NGONO Sylvie', 'Secrétaire', ['ROLE_RECEPTIONIST']],
        ];
        foreach ($users as [$email, $fullname, $position, $roles]) {
            $manager->persist($this->createUser($email, $fullname, $position, $roles));
        }

        // === ABOUT ===
        $about = new About();
        $about->setContent("Fondé en 2005, le Complexe Scolaire Sharon est un établissement d'excellence qui s'est engagé à offrir une éducation de qualité supérieure. Nous combinons rigueur académique, valeurs morales et épanouissement personnel pour accompagner chaque élève vers la réussite. Notre équipe pédagogique expérimentée de plus de 50 enseignants qualifiés et nos infrastructures modernes font de notre école un lieu d'apprentissage idéal. Avec un taux de réussite de 95% aux examens officiels, nous sommes fiers de former les leaders de demain.");
        $manager->persist($about);

        // === LOCATIONS ===
        $locations = [];
        $locationsData = [
            ['Campus Principal', 'Douala, Bonamoussadi - Face Station Total, BP 12345'],
            ['Annexe Akwa', 'Douala, Akwa - Rue de la Joie, près du Carrefour Ange Raphaël'],
            ['Annexe Bonabéri', 'Douala, Bonabéri - Quartier Combi, après le pont'],
        ];
        foreach ($locationsData as [$name, $address]) {
            $loc = new Location();
            $loc->setName($name)->setAddress($address);
            $manager->persist($loc);
            $locations[] = $loc;
        }

        // === SCHOOL YEARS ===
        $schoolYears = [];
        $yearsData = ['2021-2022' => 2, '2022-2023' => 3, '2023-2024' => 4, '2024-2025' => 1];
        foreach ($yearsData as $label => $ongoing) {
            $sy = new SchoolYear();
            $sy->setLabel($label)->setOngoing($ongoing);
            $manager->persist($sy);
            $schoolYears[$label] = $sy;
        }
        $currentYear = $schoolYears['2024-2025'];

        // === CLASSES ===
        $classes = [];
        $classesData = [
            // Maternelle
            ['Petite Section', Cycle::KINDERGARTEN, Category::PASS],
            ['Moyenne Section', Cycle::KINDERGARTEN, Category::PASS],
            ['Grande Section', Cycle::KINDERGARTEN, Category::PASS],
            // Primaire
            ['SIL', Cycle::ELEMENTARY_SCHOOL, Category::PASS],
            ['CP', Cycle::ELEMENTARY_SCHOOL, Category::PASS],
            ['CE1', Cycle::ELEMENTARY_SCHOOL, Category::PASS],
            ['CE2', Cycle::ELEMENTARY_SCHOOL, Category::PASS],
            ['CM1', Cycle::ELEMENTARY_SCHOOL, Category::PASS],
            ['CM2', Cycle::ELEMENTARY_SCHOOL, Category::EXAM],
            // Collège
            ['6ème', Cycle::MIDDLE_SCHOOL, Category::PASS],
            ['5ème', Cycle::MIDDLE_SCHOOL, Category::PASS],
            ['4ème', Cycle::MIDDLE_SCHOOL, Category::PASS],
            ['3ème Francophone', Cycle::MIDDLE_SCHOOL, Category::EXAM],
            ['3ème Anglophone', Cycle::MIDDLE_SCHOOL, Category::EXAM],
            // Lycée
            ['2nde A', Cycle::HIGH_SCHOOL, Category::PASS],
            ['2nde C', Cycle::HIGH_SCHOOL, Category::PASS],
            ['1ère A', Cycle::HIGH_SCHOOL, Category::PASS],
            ['1ère C', Cycle::HIGH_SCHOOL, Category::PASS],
            ['1ère D', Cycle::HIGH_SCHOOL, Category::PASS],
            ['Tle A', Cycle::HIGH_SCHOOL, Category::EXAM],
            ['Tle C', Cycle::HIGH_SCHOOL, Category::EXAM],
            ['Tle D', Cycle::HIGH_SCHOOL, Category::EXAM],
        ];
        foreach ($classesData as [$name, $cycle, $category]) {
            $classe = new Classe();
            $classe->setName($name)->setCycle($cycle)->setCategory($category);
            $manager->persist($classe);
            $classes[$name] = $classe;
        }

        // === SUBJECTS ===
        $subjects = [];
        $subjectsData = ['Français', 'Anglais', 'Mathématiques', 'Physique', 'Chimie', 'SVT', 'Histoire', 'Géographie', 'ECM', 'Philosophie', 'EPS', 'Informatique', 'Espagnol', 'Allemand', 'Latin', 'Grec', 'Économie', 'Comptabilité', 'Dessin', 'Musique', 'Travaux Manuels'];
        foreach ($subjectsData as $name) {
            $subject = new Subjects();
            $subject->setName($name);
            $manager->persist($subject);
            $subjects[$name] = $subject;
        }

        // === STAFF ROLES ===
        $roles = [];
        $rolesData = ['Enseignant', 'Enseignant Principal', 'Surveillant', 'Comptable', 'Secrétaire', 'Agent d\'entretien', 'Gardien', 'Chauffeur', 'Cuisinier', 'Bibliothécaire'];
        foreach ($rolesData as $name) {
            $role = new StaffRoles();
            $role->setName($name);
            $manager->persist($role);
            $roles[$name] = $role;
        }

        // === SECTIONS ===
        $sections = [];
        $sectionsData = ['Direction', 'Administration', 'Pédagogie', 'Comptabilité', 'Vie Scolaire', 'Entretien', 'Sécurité', 'Restauration', 'Transport'];
        foreach ($sectionsData as $name) {
            $section = new Sections();
            $section->setName($name)->setType(SectionType::GAIN);
            $manager->persist($section);
            $sections[$name] = $section;
        }

        // === STAFF (50+ members) ===
        $staffMembers = [];
        $teachersData = [
            // Enseignants principaux par matière
            ['MBARGA', 'Paul', Gender::MALE, 'Mathématiques', '1975-03-15'],
            ['NKOULOU', 'Jeanne', Gender::FEMALE, 'Français', '1980-07-22'],
            ['FOTSO', 'Michel', Gender::MALE, 'Physique', '1978-11-08'],
            ['EYENGA', 'Claire', Gender::FEMALE, 'Anglais', '1982-04-30'],
            ['TAMBA', 'Robert', Gender::MALE, 'Histoire', '1976-09-12'],
            ['NGONO', 'Sylvie', Gender::FEMALE, 'SVT', '1984-01-25'],
            ['KOUAM', 'Pierre', Gender::MALE, 'Philosophie', '1972-06-18'],
            ['BELLA', 'Martine', Gender::FEMALE, 'EPS', '1985-12-03'],
            ['DONFACK', 'André', Gender::MALE, 'Chimie', '1979-08-14'],
            ['PENDA', 'Rose', Gender::FEMALE, 'Géographie', '1981-02-28'],
            ['WAMBA', 'Jacques', Gender::MALE, 'Informatique', '1988-05-20'],
            ['LAMBO', 'Cécile', Gender::FEMALE, 'Espagnol', '1983-10-07'],
            ['SIMO', 'Gaston', Gender::MALE, 'Allemand', '1977-04-11'],
            ['MBOUA', 'Henriette', Gender::FEMALE, 'ECM', '1986-07-16'],
            ['ZANG', 'Olivier', Gender::MALE, 'Économie', '1980-03-09'],
            // Enseignants supplémentaires
            ['ABANDA', 'François', Gender::MALE, 'Mathématiques', '1982-11-23'],
            ['BIKELE', 'Marie', Gender::FEMALE, 'Français', '1984-06-14'],
            ['EBONGUE', 'Samuel', Gender::MALE, 'Anglais', '1979-09-30'],
            ['FOKOU', 'Thérèse', Gender::FEMALE, 'SVT', '1981-12-05'],
            ['GHOGOMU', 'Peter', Gender::MALE, 'Physique', '1983-02-18'],
            ['HAMADOU', 'Aïcha', Gender::FEMALE, 'Histoire', '1985-08-22'],
            ['JIOFACK', 'Emmanuel', Gender::MALE, 'Géographie', '1978-04-07'],
            ['KENFACK', 'Pauline', Gender::FEMALE, 'Mathématiques', '1987-01-30'],
            ['NANA', 'David', Gender::MALE, 'Français', '1980-10-12'],
            ['OUMAROU', 'Fatima', Gender::FEMALE, 'Anglais', '1986-05-25'],
            ['TCHINDA', 'Bernard', Gender::MALE, 'EPS', '1982-07-08'],
            ['YOMBI', 'Christine', Gender::FEMALE, 'Informatique', '1989-03-17'],
            // Personnel non enseignant
            ['ESSOMBA', 'Jean', Gender::MALE, 'Surveillant', '1975-08-20'],
            ['MVONDO', 'Brigitte', Gender::FEMALE, 'Secrétaire', '1983-11-14'],
            ['ATANGANA', 'Paul', Gender::MALE, 'Comptable', '1978-06-28'],
            ['NGUEMA', 'Marie', Gender::FEMALE, 'Bibliothécaire', '1980-09-03'],
        ];
        
        foreach ($teachersData as [$lastname, $firstname, $gender, $speciality, $birthday]) {
            $staff = new Staff();
            $staff->setLastname($lastname)
                ->setFirstname($firstname)
                ->setGender($gender)
                ->setAddress($this->cities[array_rand($this->cities)] . ', Cameroun')
                ->setPhoneNumber1('+237 6' . rand(50, 99) . ' ' . rand(100, 999) . ' ' . rand(100, 999))
                ->setPhoneNumber2(rand(0, 1) ? '+237 6' . rand(50, 99) . ' ' . rand(100, 999) . ' ' . rand(100, 999) : null)
                ->setEmail(strtolower($firstname . '.' . $lastname) . '@sharonschool.cm')
                ->setMaritalStatus(['Célibataire', 'Marié(e)', 'Divorcé(e)'][rand(0, 2)])
                ->setBirthday(new \DateTime($birthday))
                ->setBirthplace($this->cities[array_rand($this->cities)])
                ->setNationality('Camerounaise')
                ->setHiringDate(new \DateTime(rand(2010, 2023) . '-' . rand(1, 12) . '-01'));
            $manager->persist($staff);
            $staffMembers[$speciality] = $staff;
        }

        // === CLASSE-SUBJECT ===
        $subjectsByLevel = [
            'Petite Section' => [['Français', 2], ['Dessin', 1], ['Musique', 1], ['EPS', 1]],
            'Moyenne Section' => [['Français', 2], ['Mathématiques', 1], ['Dessin', 1], ['Musique', 1], ['EPS', 1]],
            'Grande Section' => [['Français', 2], ['Mathématiques', 2], ['Dessin', 1], ['Musique', 1], ['EPS', 1]],
            'SIL' => [['Français', 4], ['Mathématiques', 3], ['Anglais', 2], ['EPS', 1]],
            'CP' => [['Français', 4], ['Mathématiques', 3], ['Anglais', 2], ['ECM', 1], ['EPS', 1]],
            'CE1' => [['Français', 4], ['Mathématiques', 4], ['Anglais', 2], ['Histoire', 1], ['Géographie', 1], ['ECM', 1], ['EPS', 1]],
            'CE2' => [['Français', 4], ['Mathématiques', 4], ['Anglais', 2], ['Histoire', 2], ['Géographie', 2], ['ECM', 1], ['SVT', 1], ['EPS', 1]],
            'CM1' => [['Français', 4], ['Mathématiques', 4], ['Anglais', 3], ['Histoire', 2], ['Géographie', 2], ['ECM', 2], ['SVT', 2], ['EPS', 1]],
            'CM2' => [['Français', 4], ['Mathématiques', 4], ['Anglais', 3], ['Histoire', 2], ['Géographie', 2], ['ECM', 2], ['SVT', 2], ['EPS', 1]],
            '6ème' => [['Français', 5], ['Anglais', 4], ['Mathématiques', 5], ['Histoire', 2], ['Géographie', 2], ['SVT', 2], ['EPS', 2], ['ECM', 1], ['Informatique', 1]],
            '5ème' => [['Français', 5], ['Anglais', 4], ['Mathématiques', 5], ['Histoire', 2], ['Géographie', 2], ['Physique', 2], ['SVT', 2], ['EPS', 2], ['ECM', 1], ['Informatique', 1]],
            '4ème' => [['Français', 4], ['Anglais', 4], ['Mathématiques', 5], ['Histoire', 2], ['Géographie', 2], ['Physique', 3], ['Chimie', 2], ['SVT', 2], ['EPS', 2], ['ECM', 1], ['Espagnol', 2]],
            '3ème Francophone' => [['Français', 4], ['Anglais', 4], ['Mathématiques', 5], ['Histoire', 2], ['Géographie', 2], ['Physique', 3], ['Chimie', 2], ['SVT', 2], ['EPS', 2], ['ECM', 2], ['Espagnol', 2]],
            '3ème Anglophone' => [['Français', 3], ['Anglais', 5], ['Mathématiques', 5], ['Histoire', 2], ['Géographie', 2], ['Physique', 3], ['Chimie', 2], ['SVT', 2], ['EPS', 2], ['ECM', 2]],
            '2nde A' => [['Français', 4], ['Anglais', 3], ['Mathématiques', 3], ['Histoire', 3], ['Géographie', 3], ['Philosophie', 2], ['EPS', 2], ['Espagnol', 3], ['Allemand', 2]],
            '2nde C' => [['Français', 3], ['Anglais', 2], ['Mathématiques', 6], ['Physique', 4], ['Chimie', 3], ['SVT', 2], ['EPS', 2], ['Informatique', 2]],
            '1ère A' => [['Français', 5], ['Anglais', 3], ['Mathématiques', 2], ['Histoire', 4], ['Géographie', 4], ['Philosophie', 4], ['EPS', 2], ['Espagnol', 3]],
            '1ère C' => [['Français', 2], ['Anglais', 2], ['Mathématiques', 7], ['Physique', 5], ['Chimie', 4], ['EPS', 2], ['Informatique', 2]],
            '1ère D' => [['Français', 2], ['Anglais', 2], ['Mathématiques', 5], ['Physique', 4], ['Chimie', 3], ['SVT', 5], ['EPS', 2]],
            'Tle A' => [['Français', 5], ['Anglais', 3], ['Mathématiques', 2], ['Histoire', 4], ['Géographie', 4], ['Philosophie', 6], ['EPS', 2], ['Espagnol', 3]],
            'Tle C' => [['Français', 2], ['Anglais', 2], ['Mathématiques', 8], ['Physique', 6], ['Chimie', 4], ['Philosophie', 2], ['EPS', 2], ['Informatique', 2]],
            'Tle D' => [['Français', 2], ['Anglais', 2], ['Mathématiques', 5], ['Physique', 4], ['Chimie', 3], ['SVT', 6], ['Philosophie', 2], ['EPS', 2]],
        ];

        foreach ($subjectsByLevel as $classeName => $subjectsList) {
            if (!isset($classes[$classeName])) continue;
            foreach ($subjectsList as [$subjectName, $coeff]) {
                if (!isset($subjects[$subjectName])) continue;
                $cs = new ClasseSubject();
                $cs->setClasse($classes[$classeName])
                    ->setSubject($subjects[$subjectName])
                    ->setCoeff($coeff);
                if (isset($staffMembers[$subjectName])) {
                    $cs->setStaff($staffMembers[$subjectName]);
                }
                $manager->persist($cs);
            }
        }

        // === PARENTS (100+) ===
        $parents = [];
        for ($i = 0; $i < 150; $i++) {
            $gender = rand(0, 1) ? Gender::MALE : Gender::FEMALE;
            $parent = new ParentStudent();
            $parent->setLastname($this->lastNames[array_rand($this->lastNames)])
                ->setFirstname($gender === Gender::MALE ? $this->firstNamesMale[array_rand($this->firstNamesMale)] : $this->firstNamesFemale[array_rand($this->firstNamesFemale)])
                ->setPhoneNumber('+237 6' . rand(50, 99) . ' ' . rand(100, 999) . ' ' . rand(100, 999))
                ->setEmail(strtolower('parent' . ($i + 1)) . '@gmail.com')
                ->setProfession($this->professions[array_rand($this->professions)])
                ->setAddress($this->cities[array_rand($this->cities)] . ', Cameroun')
                ->setEmergencyContact('+237 6' . rand(50, 99) . ' ' . rand(100, 999) . ' ' . rand(100, 999));
            $manager->persist($parent);
            $parents[] = $parent;
        }

        // === STUDENTS (500+) ===
        $studentCount = 0;
        $studentsPerClass = [
            'Petite Section' => 25, 'Moyenne Section' => 28, 'Grande Section' => 30,
            'SIL' => 35, 'CP' => 38, 'CE1' => 40, 'CE2' => 42, 'CM1' => 45, 'CM2' => 48,
            '6ème' => 50, '5ème' => 48, '4ème' => 45, '3ème Francophone' => 42, '3ème Anglophone' => 25,
            '2nde A' => 35, '2nde C' => 40, '1ère A' => 32, '1ère C' => 38, '1ère D' => 35,
            'Tle A' => 30, 'Tle C' => 35, 'Tle D' => 32,
        ];

        $allStudents = [];
        foreach ($studentsPerClass as $classeName => $nbStudents) {
            if (!isset($classes[$classeName])) continue;
            
            $birthYearRange = match($classes[$classeName]->getCycle()) {
                Cycle::KINDERGARTEN => [2019, 2021],
                Cycle::ELEMENTARY_SCHOOL => [2013, 2018],
                Cycle::MIDDLE_SCHOOL => [2008, 2012],
                Cycle::HIGH_SCHOOL => [2005, 2009],
            };

            for ($i = 0; $i < $nbStudents; $i++) {
                $gender = rand(0, 1) ? Gender::MALE : Gender::FEMALE;
                $student = new Student();
                $student->setLastname($this->lastNames[array_rand($this->lastNames)])
                    ->setFirstname($gender === Gender::MALE ? $this->firstNamesMale[array_rand($this->firstNamesMale)] : $this->firstNamesFemale[array_rand($this->firstNamesFemale)])
                    ->setGender($gender)
                    ->setBirthday(new \DateTime(rand($birthYearRange[0], $birthYearRange[1]) . '-' . rand(1, 12) . '-' . rand(1, 28)))
                    ->setBirthplace($this->cities[array_rand($this->cities)])
                    ->setNationality('Camerounaise')
                    ->setAddress($this->cities[array_rand($this->cities)] . ', Cameroun')
                    ->setPhoneNumber(rand(0, 1) ? '+237 6' . rand(50, 99) . ' ' . rand(100, 999) . ' ' . rand(100, 999) : null)
                    ->setClasse($classes[$classeName])
                    ->setLocation($locations[array_rand($locations)])
                    ->setSchoolYear($currentYear)
                    ->setHisParent($parents[array_rand($parents)])
                    ->setMatricule('SHS-' . date('Y') . '-' . str_pad(++$studentCount, 4, '0', STR_PAD_LEFT))
                    ->setIsOrphan(rand(0, 20) === 0);
                $manager->persist($student);
                $allStudents[] = $student;
            }
        }

        // === PAYMENTS ===
        foreach ($allStudents as $student) {
            // Inscription payment
            $payment = new Payment();
            $payment->setStudent($student)
                ->setSchoolYear($currentYear)
                ->setType(STransaction::REGISTRATION)
                ->setAmount(rand(0, 1) ? '15000' : '20000')
                ->setPeriod('Année');
            $manager->persist($payment);

            // Scolarité payments (random months)
            $months = ['Septembre', 'Octobre', 'Novembre', 'Décembre'];
            $paidMonths = rand(1, 4);
            for ($m = 0; $m < $paidMonths; $m++) {
                $payment = new Payment();
                $payment->setStudent($student)
                    ->setSchoolYear($currentYear)
                    ->setType(STransaction::SCHOOL_FEES)
                    ->setAmount(rand(6000, 13000))
                    ->setPeriod($months[$m]);
                $manager->persist($payment);
            }
        }

        // === TEAM ===
        $teamData = [
            ['Dr. KAMGA Jean-Pierre', 'Directeur Général', 1],
            ['Mme NKOLO Marie-Thérèse', 'Directrice Administrative', 2],
            ['M. FOTSO Michel', 'Censeur', 3],
            ['Mme BELLA Martine', 'Surveillante Générale', 4],
            ['M. MBARGA Paul', 'Chef de Département Sciences', 5],
            ['Mme NKOULOU Jeanne', 'Chef de Département Lettres', 6],
        ];
        foreach ($teamData as [$fullname, $role, $position]) {
            $team = new Team();
            $team->setFullname($fullname)->setSRole($role)->setPosition($position);
            $manager->persist($team);
        }

        $manager->flush();
    }

    private function createUser(string $email, string $fullname, string $position, array $roles): User
    {
        $user = new User();
        $user->setEmail($email)
            ->setFullname($fullname)
            ->setPosition($position)
            ->setRoles($roles)
            ->setIsVerified(true)
            ->setIsPasswordDefault(false)
            ->setPassword($this->hasher->hashPassword($user, 'Sharon@2024'));
        return $user;
    }
}
