<?php

namespace App\Controller\Admin;

use App\Enum\ExamEnum;
use App\Form\ReportCardType;
use App\Service\ReportCardService;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\{Dompdf, Options};
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\{Classe, Note, ReportCard, SchoolYear, Student};
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin/report-card')]
class ReportCardController extends AbstractController
{

    #[Route(path: '/show-exam', name: 'admin_report', methods: ['GET'])]
    public function index(Request $request, EntityManagerInterface $em): Response
    {
        $classes = $em->getRepository(Classe::class)->findAll();

        // liste pour le select (comme avant)
        $reportsSelect = $em->getRepository(ReportCard::class)
            ->createQueryBuilder('rs')
            ->join('rs.school_year', 'sy')
            ->select('DISTINCT rs.exam_type, sy.id AS school_year_id, sy.label AS label')
            ->orderBy('rs.exam_type', 'DESC')
            ->addOrderBy('sy.label', 'DESC')
            ->getQuery()
            ->getScalarResult();

        // construction des options (comme déjà fait)
        $reportOptions = [];
        $reports = [];
        $selectedClasse = null;
        $selectedExamDisplay = null;

        foreach ($reportsSelect as $r) {
            $examValue = $r['exam_type'];
            $examEnum = ExamEnum::tryFrom($examValue);
            $value = $examValue . '|' . $r['school_year_id'];
            $reportOptions[] = [
                'value' => $value,
                'label' => ($examEnum ? $examEnum->label() : $examValue) . ' (' . $r['label'] . ')',
                'raw' => $r,
            ];
        }

        // lecture des paramètres GET
        $reportParam = $request->query->get('report_card'); // ex: "THIRD_QUATER|3"
        $classeId = $request->query->get('classe');

        if ($reportParam && $classeId) {
            // parse safely
            $parts = explode('|', $reportParam);
            if (count($parts) === 2) {
                [$examValue, $schoolYearId] = $parts;
                $examEnum = ExamEnum::tryFrom($examValue);

                // si l'enum n'existe pas, on ignore la requête (ou on pourrait lever une erreur)
                if ($examEnum) {
                    // requête : chercher les reportCards dont
                    // - le student appartient à la classe sélectionnée
                    // - rc.exam_type = examValue
                    // - rc.school_year.id = schoolYearId
                    // on joint notes pour hydrater et éviter N+1
                    $qb = $em->getRepository(ReportCard::class)->createQueryBuilder('rc')
                        ->join('rc.student', 's')
                        ->join('s.classe', 'c')
                        ->join('rc.school_year', 'sy')
                        ->leftJoin('rc.notes', 'n')
                        ->addSelect('s', 'sy', 'n')
                        ->where('c.id = :classeId')
                        ->andWhere('sy.id = :syId')
                        ->andWhere('rc.exam_type = :examType')
                        ->setParameter('classeId', (int) $classeId)
                        ->setParameter('syId', (int) $schoolYearId)
                        ->setParameter('examType', $examEnum->value)
                        ->orderBy('s.lastname', 'ASC')
                        ->addOrderBy('s.firstname', 'ASC');

                    $reports = $qb->getQuery()->getResult(); // hydrate des entités ReportCard
                }
            }
        }

        if ($classeId)
            $selectedClasse = $em->getRepository(Classe::class)->find($classeId);

        if ($reportParam) {
            $parts = explode('|', $reportParam);
            if (count($parts) === 2) {
                [$examValue, $schoolYearId] = $parts;
                $examEnum = ExamEnum::tryFrom($examValue);
                $schoolYear = $em->getRepository(SchoolYear::class)->find($schoolYearId);

                if ($examEnum && $schoolYear)
                    $selectedExamDisplay = $examEnum->label() . ' (' . $schoolYear->getLabel() . ')';
            }
        }

        usort($reports, function($a, $b) {
            return $b->calculateGeneralAverage() <=> $a->calculateGeneralAverage();
        });

        $rankedReports = [];
        $currentRank = 0;
        $lastAverage = null;
        $position = 0; // position brute dans le tableau trié

        foreach ($reports as $report) {
            $position++;
            $average = $report->calculateGeneralAverage();

            if ($lastAverage === null || $average < $lastAverage)
                // nouvelle moyenne plus basse → rang = position courante
                $currentRank = $position;
            // sinon même moyenne → on garde le même rang

            $rankedReports[] = [
                'report' => $report,
                'average' => $average,
                'rank' => $currentRank,
                'position'=> $position,
            ];

            $lastAverage = $average;
        }

        $classSize   = count($rankedReports);
        $topAverage  = $classSize > 0 ? $rankedReports[0]['average'] : null;
        $bottomAverage = $classSize > 0 ? $rankedReports[$classSize - 1]['average'] : null;


        return $this->render('admin/report-card/index.html.twig', [
            'classes' => $classes,
            'reportOptions' => $reportOptions,
            'rankedReports' => $rankedReports,
            'selectedClasse' => $selectedClasse,
            'selectedExamDisplay' => $selectedExamDisplay,
            'classSize' => $classSize,
            'topAverage' => $topAverage,
            'bottomAverage' => $bottomAverage,
        ]);
    }

    #[Route(path: '/add-note', name: 'admin_report_add', methods: ['GET'])]
    public function addNote(Request $request, EntityManagerInterface $em): Response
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

        return $this->render('admin/report-card/add-note.html.twig', [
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
        return $this->redirectToRoute('admin_report', [], Response::HTTP_SEE_OTHER);
    }

        return $this->render('admin/report-card/new.html.twig', [
            'student' => $student,
            'form' => $form->createView()
        ]);
    }

    #[Route('/report-card/student/{id}', name: 'admin_report_pdf', methods: ['GET'])]
    public function reportPDF(Request $request, ReportCard $reportCard, EntityManagerInterface $em): Response
    {
        $notes = $em->getRepository(Note::class)
            ->findBy(
                ['reportCard' => $reportCard],
                ['id' => 'ASC']
        );
        $student = $reportCard->getStudent();
        $schoolYear = $reportCard->getSchoolYear();

        $repo = $em->getRepository(ReportCard::class);
        $first = $repo->findOneBy([
            'student' => $student,
            'school_year' => $schoolYear,
            'exam_type' => ExamEnum::FIRST_QUATER, // adapte la constante à ton enum
        ]);

        $second = $repo->findOneBy([
            'student' => $student,
            'school_year' => $schoolYear,
            'exam_type' => ExamEnum::SECOND_QUATER,
        ]);

        $third = $repo->findOneBy([
            'student' => $student,
            'school_year' => $schoolYear,
            'exam_type' => ExamEnum::THIRD_QUATER,
        ]);
        
        $rank = $request->query->get('rank'); // string|null
        $classSize = $request->query->get('classSize');
        $topAverage = $request->query->get('topAverage');
        $bottomAverage = $request->query->get('bottomAverage');

        // casts simples (optionnel)
        $rank = $rank !== null ? (int)$rank : null;
        $classSize = $classSize !== null ? (int)$classSize : null;
        $topAverage = $topAverage !== null ? (float)$topAverage : null;
        $bottomAverage = $bottomAverage !== null ? (float)$bottomAverage : null;

        $html = $this->render('admin/report-card/report-pdf.html.twig', [
            'reportCard' => $reportCard,
            'notes' => $notes,
            'firstTrimester' => $first,
            'secondTrimester' => $second,
            'thirdTrimester' => $third,
            'report_card_rank' => $rank,
            'classSize' => $classSize,
            'topAverage' => $topAverage,
            'bottomAverage' => $bottomAverage,
            'absolute_base' => $request->getSchemeAndHttpHost(),
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true); // permet charger images/fonts via URL absolue
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $pdfOutput = $dompdf->output();

        return new Response($pdfOutput, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="bulletin_' . $student->getMatricule()
            . '-' . $student->getSchoolYear()->getLabel() . '.pdf"',
            'Content-Length' => strlen($pdfOutput),
        ]);
    }

    #[Route(path: '/{id}/edit', name: 'admin_report_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, ReportCard $reportCard, EntityManagerInterface $em): Response {
        $form = $this->createForm(ReportCardType::class, $reportCard);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush(); // pas besoin de persist(), car l’entité est déjà gérée par Doctrine

            $this->addFlash('success', 'Bulletin mis à jour avec succès !');

            return $this->redirectToRoute('admin_report', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/report-card/edit.html.twig', [
            'reportCard' => $reportCard,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'admin_report_delete', methods: ['POST'])]
    public function delete(Request $request, ReportCard $reportCard, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$reportCard->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($reportCard);
            $em->flush();
        }

        return $this->redirectToRoute('admin_report', [], Response::HTTP_SEE_OTHER);
    }

}
