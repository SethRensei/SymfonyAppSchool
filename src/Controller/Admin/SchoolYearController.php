<?php

namespace App\Controller\Admin;

use App\Service\SchoolYearManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SchoolYearController extends AbstractController
{
    #[Route('/admin/school-year/new', name: 'admin_schoolyear_new')]
    public function new(SchoolYearManager $manager): Response
    {
        $schoolYear = $manager->newSchoolYear();
        $this->addFlash('success', "L'année scolaire {$schoolYear->getLabel()} a été créée avec succès.");
        return $this->redirectToRoute('admin_home', [], Response::HTTP_SEE_OTHER);
    }
}
