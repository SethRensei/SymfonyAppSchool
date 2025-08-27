<?php

namespace App\Controller\Admin;

use App\Service\SchoolYearManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
final class MainController extends AbstractController
{
    #[Route(name: 'admin_home')]
    public function index():Response
    {
        return $this->render('admin/index.html.twig');
    }

    #[Route('/school-year/new', name: 'admin_schoolyear_new')]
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
