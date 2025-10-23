<?php

namespace App\Controller\Admin;

use App\Entity\About;
use App\Form\AboutType;
use App\Repository\AboutRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\ExpressionLanguage\Expression;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/about')]
#[IsGranted(new Expression("is_granted('ROLE_ADMIN') or is_granted('ROLE_ADVISOR') or is_granted('ROLE_DIRECTOR') or is_granted('ROLE_MANAGER')"))]
final class AboutController extends AbstractController
{

    #[Route('/new', name: 'admin_about_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, AboutRepository $repository): Response
    {
        $about = new About();

        if ($repository->exists()) {
            $this->addFlash('warning', "Impossible d'ajouter un nouveau contenu");
            return $this->redirectToRoute('admin_home', [], Response::HTTP_PERMANENTLY_REDIRECT);
        }

        $form = $this->createForm(AboutType::class, $about);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($about);
            $em->flush();
            $this->addFlash('success', "Contenu < À propos > ajouté avec succès");
            return $this->redirectToRoute('admin_home', [], Response::HTTP_PERMANENTLY_REDIRECT);
        }

        return $this->render('admin/about/new.html.twig', [
            'about' => $about,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_about_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, About $about, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AboutType::class, $about);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', "Contenu < À propos > a bien été modifié");
            return $this->redirectToRoute('admin_home', [], Response::HTTP_PERMANENTLY_REDIRECT);
        }

        return $this->render('admin/about/edit.html.twig', [
            'about' => $about,
            'form' => $form,
        ]);
    }
}
