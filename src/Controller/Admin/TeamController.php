<?php

namespace App\Controller\Admin;

use App\Entity\Team;
use App\Form\TeamType;
use App\Repository\TeamRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/team')]
final class TeamController extends AbstractController
{
    #[Route(name: 'admin_teams', methods: ['GET', 'POST'])]
    public function index(Request $request, EntityManagerInterface $em, TeamRepository $repository): Response
    {
        $team = new Team();
        $form = $this->createForm(TeamType::class, $team);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($repository->exists()) {
                $this->addFlash('danger', "Impossible d'ajouter un nouvel membre (Max 4)");
                return $this->redirectToRoute('admin_teams', [], Response::HTTP_SEE_OTHER);
            }
            $em->persist($team);
            $em->flush();
            $this->addFlash('success', 'Nouvel membre ajouté avec succès');
            return $this->redirectToRoute('admin_teams', [], Response::HTTP_SEE_OTHER);
        }
        return $this->render('admin/team/index.html.twig', [
            'teams' => $repository->findBy([], ['id' => 'DESC']),
            'team' => $team,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_team_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Team $team, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TeamType::class, $team);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Détail du membre a été bien modifié');
            return $this->redirectToRoute('admin_teams', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/team/edit.html.twig', [
            'team' => $team,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin_team_delete', methods: ['POST'])]
    public function delete(Request $request, Team $team, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$team->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($team);
            $entityManager->flush();
            $this->addFlash('success', 'Le membre a été bien supprimé');
        }

        return $this->redirectToRoute('admin_teams', [], Response::HTTP_SEE_OTHER);
    }
}
