<?php

namespace App\Controller\Admin;

use App\Entity\{ParentStudent, Student};
use App\Form\{ParentAddStudentType, ParentStudentType};
use App\Repository\ParentStudentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/parents-students')]
final class ParentStudentController extends AbstractController
{
    #[Route(name: 'admin_parents', methods: ['GET'])]
    public function index(ParentStudentRepository $parentStudentRepository): Response
    {
        return $this->render('admin/parent_student/index.html.twig', [
            'parent_students' => $parentStudentRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'admin_parent_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $parentStudent = new ParentStudent();
        $form = $this->createForm(ParentStudentType::class, $parentStudent);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($parentStudent);
            $entityManager->flush();

            $this->addFlash('success', 'Parent/Tuteur ajouté avec succès.');
            return $this->redirectToRoute('admin_parents', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/parent_student/new.html.twig', [
            'parent_student' => $parentStudent,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_parent_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, ParentStudent $parentStudent, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ParentStudentType::class, $parentStudent);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Parent/Tuteur modifié avec succès.');
            return $this->redirectToRoute('admin_parents', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/parent_student/edit.html.twig', [
            'parent_student' => $parentStudent,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin_parent_delete', methods: ['POST'])]
    public function delete(Request $request, ParentStudent $parentStudent, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$parentStudent->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($parentStudent);
            $entityManager->flush();
            $this->addFlash('success', 'Parent/Tuteur supprimé avec succès.');
        }

        return $this->redirectToRoute('admin_parents', [], Response::HTTP_SEE_OTHER);
    }

    #[Route(path: '/{id}/parend-add-student', name: 'admin_parend_add_student', methods: ['GET', 'POST'])]
    public function addStudent(Request $request, ParentStudent $parentStudent, EntityManagerInterface $em): Response
    {
        $student = new Student();
        $student->setHisParent($parentStudent)
            ->setIsOrphan(false);        
        $form = $this->createForm(ParentAddStudentType::class, $student);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($student);
            $em->flush();

            $this->addFlash('success', "Ajout d'élève réussi pour ce parent<br>
                id : {$parentStudent->getId()} -> {$parentStudent->getLastname()} {$parentStudent->getFirstname()}");
            return $this->redirectToRoute('admin_parents', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/parent_student/add-student.html.twig', [
            'form' => $form->createView(),
            'parentStudent' => $parentStudent
        ]);
    }
}
