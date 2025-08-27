<?php

namespace App\Controller\Admin;

use App\Entity\Subjects;
use App\Form\SubjectsType;
use App\Repository\SubjectsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/subject')]
final class SubjectController extends AbstractController
{
    #[Route(name: 'admin_subject', methods: ['GET', 'POST'])]
    public function index(Request $request, SubjectsRepository $repository, EntityManagerInterface $em): Response
    {
        $subject = new Subjects();
        $form = $this->createForm(SubjectsType::class, $subject);
        if ($request->isMethod('POST')) {
            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                $em->persist($subject);
                $em->flush();
                $this->addFlash('success', 'Matière créée avec succès.');
                return $this->redirectToRoute('admin_subject');
            }
        }

        return $this->render('admin/subject/index.html.twig', [
            'subjects' => $repository->findBy([], ['id' => 'DESC']),
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_subject_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Subjects $subject, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(SubjectsType::class, $subject);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Matière mise à jour avec succès.');
            return $this->redirectToRoute('admin_subject', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/subject/edit.html.twig', [
            'subject' => $subject,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin_subject_delete', methods: ['POST'])]
    public function delete(Request $request, Subjects $subject, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$subject->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($subject);
            $entityManager->flush();
        }

        return $this->redirectToRoute('admin_subject', [], Response::HTTP_SEE_OTHER);
    }
}
