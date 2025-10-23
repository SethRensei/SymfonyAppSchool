<?php

namespace App\Controller\Admin;

use App\Repository\{ClasseRepository, StaffRepository, StudentRepository};
use App\Service\SchoolYearManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_RECEPTIONIST')]
final class MainController extends AbstractController
{
    #[Route(name: 'admin_home')]
    public function index(
        ClasseRepository $classeRepository,
        StaffRepository $staffRepository,
        StudentRepository $studentRepository
    ):Response
    {
        return $this->render('admin/index.html.twig', [
            'nbClasses' => $classeRepository->count([]),
            'nbStaffs' => $staffRepository->count([]),
            'nbStudents' => $studentRepository->count([]),
            'studentsByGender' => $studentRepository->countByStudentsByGender(),
            'studentsByClass' => $studentRepository->countByStudentsByClass(),
        ]);
    }

    #[Route('/school-year/new', name: 'admin_schoolyear_new')]
    #[IsGranted(new Expression("is_granted('ROLE_ADMIN') or is_granted('ROLE_ADVISOR') or is_granted('ROLE_DIRECTOR') or is_granted('ROLE_MANAGER')"))]
    public function new(SchoolYearManager $manager): Response
    {
        try {
            $schoolYear = $manager->newSchoolYear();
            $this->addFlash('success', "L'année scolaire {$schoolYear->getLabel()} a été créée avec succès.");
        } catch (\RuntimeException $e) {
            $this->addFlash('danger', $e->getMessage());
        }

        return $this->redirectToRoute('admin_home', [], Response::HTTP_SEE_OTHER);
    }
}
