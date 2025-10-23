<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Form\UserType;
use App\Security\EmailVerifier;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mime\Address;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/users')]
final class UserController extends AbstractController
{
    public function __construct(private EmailVerifier $emailVerifier)
    {
    }

    #[Route(name: 'admin_users', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function index(UserRepository $userRepository): Response
    {
        return $this->render('admin/user/index.html.twig', [
            'users' => $userRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'admin_user_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $userPasswordHasher): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData();

            $user->setIsVerified(false);
            // encode the plain password
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));

            $entityManager->persist($user);
            $entityManager->flush();

            // generate a signed url and email it to the user
            $this->emailVerifier->sendEmailConfirmation('verify_email', $user,
                (new TemplatedEmail())
                    ->from(new Address(address: $_ENV['MY_MAIL'], name: $_ENV['SITE_NAME']))
                    ->to((string) $user->getEmail())
                    ->subject('Please Confirm your Email')
                    ->htmlTemplate('registration/confirmation_email.html.twig')
            );

            return $this->redirectToRoute('admin_users', [], Response::HTTP_SEE_OTHER);
        }
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($user);
            $entityManager->flush();

        }

        return $this->render('admin/user/new.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }

    #[Route('/resend-verify-email/{id}', name: 'admin_user_vresend')]
    #[IsGranted('ROLE_ADMIN')]
    public function resendVerifyEmail(User $user, EntityManagerInterface $em): Response
    {
        $this->emailVerifier->sendEmailConfirmation('verify_email', $user,
            (new TemplatedEmail())
                ->from(new Address(address: $_ENV['MY_MAIL'], name: $_ENV['SITE_NAME']))
                ->to((string) $user->getEmail())
                ->subject('Please Confirm your Email')
                ->htmlTemplate('registration/confirmation_email.html.twig')
        );

        $user->setIsVerified(false);
        // Remove ROLE_VERIFIED if it exists
        $roles = array_values(array_unique(array_filter($user->getRoles(), fn($r) => $r !== 'ROLE_VERIFIED')));
        $user->setRoles($roles);

        $em->persist($user);
        $em->flush();

        $this->addFlash('success', 'Email de vérification renvoyé.');

        return $this->redirectToRoute('admin_users', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/edit', name: 'admin_user_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('admin_users', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/user/edit.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin_user_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$user->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($user);
            $entityManager->flush();
        }

        return $this->redirectToRoute('admin_users', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/change-password/{id}', name: 'admin_user_change_pass', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_VERIFIED')]
    public function changePassword(Request $request, User $user, UserPasswordHasherInterface $hasher, EntityManagerInterface $entityManager): Response
    {
        if ($request->isMethod('POST')) {
            $oldPassword = $request->getPayload()->getString('oldPassword');
            $newPassword = $request->getPayload()->getString('newPassword');

            // Non null
            if(empty($oldPassword) || empty($newPassword)) {
                $this->addFlash('danger', 'Les champs ne peuvent pas être vides.');
                return $this->redirectToRoute('admin_user_change_pass', ['id' => $user->getId()], Response::HTTP_SEE_OTHER);
            }
            
            if($oldPassword === $newPassword){
                $this->addFlash('danger', 'Le nouveau mot de passe doit être différent de l\'ancien.');
                return $this->redirectToRoute('admin_user_change_pass', ['id' => $user->getId()], Response::HTTP_SEE_OTHER);
            }

            // Vérification de l'ancien mot de passe
            if (!$hasher->isPasswordValid($user, $oldPassword)) {
                $this->addFlash('danger', 'L\'ancien mot de passe est incorrect.');
                return $this->redirectToRoute('admin_user_change_pass', ['id' => $user->getId()], Response::HTTP_SEE_OTHER);
            }

            if($newPassword == "after@2025") {
                $this->addFlash('danger', 'Le mot de passe ne peut pas être "after@2025".');
                return $this->redirectToRoute('admin_user_change_pass', ['id' => $user->getId()], Response::HTTP_SEE_OTHER);
            }

            // Regex sur le nouveau mot de passe
            if(!preg_match('/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&]).{6,30}$/', $newPassword)){
                $this->addFlash('danger', 'Le nouveau mot de passe doit contenir entre 6 et 30 caractères, au moins une lettre, un chiffre et un caractère spécial (@$!%*#?&).');
                return $this->redirectToRoute('admin_user_change_pass', ['id' => $user->getId()], Response::HTTP_SEE_OTHER);
            }

            $hashedPassword = $hasher->hashPassword($user, $newPassword);
            $user->setPassword($hashedPassword);
            $user->setIsPasswordDefault(false);

            $entityManager->flush();

            $this->addFlash('success', 'Le mot de passe a été mis à jour avec succès.');

            return $this->redirectToRoute('admin_home', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/user/change_password.html.twig', [
            'user' => $user,
        ]);
    }
}
