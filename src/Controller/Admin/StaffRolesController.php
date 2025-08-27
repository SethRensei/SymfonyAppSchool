<?php

namespace App\Controller\Admin;

use App\Entity\StaffRoles;
use App\Form\StaffRolesType;
use App\Repository\StaffRolesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/staffroles')]
final class StaffRolesController extends AbstractController
{
    #[Route(name: 'admin_staffr', methods: ['GET', 'POST'])]
    public function index(Request $request, StaffRolesRepository $staffRolesRepository, EntityManagerInterface $em): Response
    {
        $staffRole = new StaffRoles();
        $form = $this->createForm(StaffRolesType::class, $staffRole);
        if ($request->isMethod('POST')) {
            $form->handleRequest($request);
            if ($form->isSubmitted() && $form->isValid()) {
                $em->persist($staffRole);
                $em->flush();
                $this->addFlash('success', 'Fonction ajoutée avec succès.');
                return $this->redirectToRoute('admin_staffr', [], Response::HTTP_SEE_OTHER);
            }
        }
        
        return $this->render('admin/staff_roles/index.html.twig', [
            'staffRoles' => $staffRolesRepository->findBy([], ['id' => 'DESC']),
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_staffr_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, StaffRoles $staffRole, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(StaffRolesType::class, $staffRole);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Fonction modifiée avec succès.');
            return $this->redirectToRoute('admin_staffr', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/staff_roles/edit.html.twig', [
            'staff_role' => $staffRole,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin_staffr_delete', methods: ['POST'])]
    public function delete(Request $request, StaffRoles $staffRole, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$staffRole->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($staffRole);
            $entityManager->flush();
            $this->addFlash('success', 'Fonction supprimée avec succès.');
        }
        return $this->redirectToRoute('admin_staffr', [], Response::HTTP_SEE_OTHER);
    }
}
