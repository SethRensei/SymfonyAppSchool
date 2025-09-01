<?php

namespace App\Controller\Admin;

use App\Entity\ClasseSubject;
use App\Form\ClasseSubjectType;
use App\Repository\ClasseSubjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/classe/subject')]
final class ClasseSubjectController extends AbstractController
{
    #[Route(name: 'admin_classe_sub', methods: ['GET'])]
    public function index(ClasseSubjectRepository $classeSubjectRepository): Response
    {
        return $this->render('admin/classe_subject/index.html.twig', [
            'classe_subjects' => $classeSubjectRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'admin_classe_sub_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $classeSubject = new ClasseSubject();
        $form = $this->createForm(ClasseSubjectType::class, $classeSubject);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($classeSubject);
            $entityManager->flush();
            $this->addFlash('success', 'Matière assignée avec succès.');
            return $this->redirectToRoute('admin_classe_sub', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/classe_subject/new.html.twig', [
            'classe_subject' => $classeSubject,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_classe_sub_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, ClasseSubject $classeSubject, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ClasseSubjectType::class, $classeSubject);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Matière modifiée avec succès.');
            return $this->redirectToRoute('admin_classe_sub', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/classe_subject/edit.html.twig', [
            'classe_subject' => $classeSubject,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin_classe_sub_delete', methods: ['POST'])]
    public function delete(Request $request, ClasseSubject $classeSubject, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$classeSubject->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($classeSubject);
            $entityManager->flush();
            $this->addFlash('success', 'Matière dissociée avec succès.');
        }

        return $this->redirectToRoute('admin_classe_sub', [], Response::HTTP_SEE_OTHER);
    }
}
