<?php

namespace App\Controller\Admin;

use App\Entity\{Classe, ReportCard,SchoolYear, Student};
use App\Form\ReportCardType;
use App\Service\ReportCardService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin/report-card')]
class ReportCardController extends AbstractController
{
    #[Route(path: '/add-note', name: 'admin_report', methods: ['GET'])]
    public function index(Request $request, EntityManagerInterface $em): Response
    {
        $school_years = $em->getRepository(SchoolYear::class)
            ->findBy([], ['label' => 'DESC']);
        $classes = $em->getRepository(Classe::class)
            ->findAll();
        $students = [];
        $sch = $request->query->get('school_year');
        $classe = $request->query->get('classe');
        if ($sch != null && $classe != null) {
            $students = $em->getRepository(Student::class)
                ->findBy(
                    ['school_year' => $sch, 'classe' => $classe],
                    ['matricule' => 'DESC']
                );
        }

        return $this->render('admin/report-card/index.html.twig', [
            'classes' => $classes,
            'schoolYears' => $school_years,
            'students' => $students
        ]);
    }

    #[Route(path: '/add-note/{id}', name: 'admin_report_new', methods: ['GET', 'POST'])]
    public function new(Request $request, Student $student, EntityManagerInterface $em, ReportCardService $report_service): Response
    {
        $report_card = $report_service->createOrLoad($student);
        $form = $this->createForm(ReportCardType::class, $report_card);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
        $em->persist($report_card);
        $em->flush();

        $this->addFlash('success', 'Bulletin enregistré !');
        // return $this->redirectToRoute('eleve_bulletin', ['id' => $eleve->getId()]);
    }

        return $this->render('admin/report-card/new.html.twig', [
            'student' => $student,
            'form' => $form->createView()
        ]);
    }

    #[Route(path: '/{id}/edit', name: 'admin_report_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, ReportCard $reportCard, EntityManagerInterface $em): Response {
        $form = $this->createForm(ReportCardType::class, $reportCard);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush(); // pas besoin de persist(), car l’entité est déjà gérée par Doctrine

            $this->addFlash('success', 'Bulletin mis à jour avec succès !');

            return $this->redirectToRoute('admin_report', [
                'school_year' => $reportCard->getStudent()->getSchoolYear()->getId(),
                'classe' => $reportCard->getStudent()->getClasse()->getId(),
            ]);
        }

        return $this->render('admin/report-card/edit.html.twig', [
            'reportCard' => $reportCard,
            'form' => $form->createView(),
        ]);
    }

}
