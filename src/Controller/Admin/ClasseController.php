<?php

namespace App\Controller\Admin;

use App\Entity\Classe;
use App\Form\ClasseType;
use App\Repository\ClasseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/classe')]
final class ClasseController extends AbstractController
{
    #[Route(name: 'admin_classe', methods: ['GET', 'POST'])]
    public function index(Request $request, ClasseRepository $repository, EntityManagerInterface $em): Response
    {
        $subject = new Classe();
        $form = $this->createForm(ClasseType::class, $subject);
        if ($request->isMethod('POST')) {
            $form->handleRequest($request);
            if ($form->isSubmitted() && $form->isValid()) {
                $em->persist($subject);
                $em->flush();
                $this->addFlash('success', 'Classe ajoutée avec succès.');
                return $this->redirectToRoute('admin_classe');
            }
        }

        return $this->render('admin/classe/index.html.twig', [
            'classes' => $repository->findBy([], ['id' => 'DESC']),
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_classe_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Classe $classe, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ClasseType::class, $classe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Classe modifiée avec succès.');
            return $this->redirectToRoute('admin_classe', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/classe/edit.html.twig', [
            'classe' => $classe,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin_classe_delete', methods: ['POST'])]
    public function delete(Request $request, Classe $classe, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$classe->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($classe);
            $entityManager->flush();
        }

        return $this->redirectToRoute('admin_classe', [], Response::HTTP_SEE_OTHER);
    }
}
