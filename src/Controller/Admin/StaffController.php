<?php

namespace App\Controller\Admin;

use App\Entity\Staff;
use App\Form\StaffType;
use App\Repository\StaffRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/staff')]
final class StaffController extends AbstractController
{
    #[Route(name: 'admin_staff', methods: ['GET'])]
    public function index(StaffRepository $staffRepository): Response
    {
        return $this->render('admin/staff/index.html.twig', [
            'staff' => $staffRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'admin_staff_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $staff = new Staff();
        $form = $this->createForm(StaffType::class, $staff);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($staff);
            $entityManager->flush();
            $this->addFlash('success', 'Membre du personnel créé avec succès.');
            return $this->redirectToRoute('admin_staff', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/staff/new.html.twig', [
            'staff' => $staff,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin_staff_show', methods: ['GET'])]
    public function show(Staff $staff): Response
    {
        return $this->render('admin/staff/show.html.twig', [
            'staff' => $staff,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_staff_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Staff $staff, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(StaffType::class, $staff);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Membre du personnel modifié avec succès.');
            return $this->redirectToRoute('admin_staff', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/staff/edit.html.twig', [
            'staff' => $staff,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin_staff_delete', methods: ['POST'])]
    public function delete(Request $request, Staff $staff, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$staff->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($staff);
            $entityManager->flush();
            $this->addFlash('success', 'Membre du personnel supprimé avec succès.');
        }
        
        return $this->redirectToRoute('admin_staff', [], Response::HTTP_SEE_OTHER);
    }
}
