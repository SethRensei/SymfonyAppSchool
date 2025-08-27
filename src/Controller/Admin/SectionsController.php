<?php

namespace App\Controller\Admin;

use App\Entity\Sections;
use App\Form\SectionsType;
use App\Repository\SectionsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/sections')]
final class SectionsController extends AbstractController
{
    #[Route(name: 'admin_sections', methods: ['GET'])]
    public function index(SectionsRepository $sectionsRepository): Response
    {
        return $this->render('admin/sections/index.html.twig', [
            'sections' => $sectionsRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'admin_sections_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $section = new Sections();
        $form = $this->createForm(SectionsType::class, $section);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($section);
            $entityManager->flush();

            return $this->redirectToRoute('admin_sections', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/sections/new.html.twig', [
            'section' => $section,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin_sections_show', methods: ['GET'])]
    public function show(Sections $section): Response
    {
        return $this->render('admin/sections/show.html.twig', [
            'section' => $section,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_sections_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Sections $section, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SectionsType::class, $section);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('admin_sections', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/sections/edit.html.twig', [
            'section' => $section,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin_sections_delete', methods: ['POST'])]
    public function delete(Request $request, Sections $section, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$section->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($section);
            $entityManager->flush();
        }

        return $this->redirectToRoute('admin_sections', [], Response::HTTP_SEE_OTHER);
    }
}
