<?php

namespace App\Controller;

use App\DTO\{ContactDTO, EnrollmentDTO};
use App\Entity\User;
use App\Form\{ContactType, EnrollmentType};
use App\Repository\{AboutRepository, TeamRepository};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        /* $user = new User();
        $user->setEmail('promo@dev.fr')
            ->setFullname('Seth SITA')
            ->setIsVerified(true)
            ->setPosition('Admin')
            ->setRoles(['ROLE_ADMIN', 'ROLE_ADVISOR', 'ROLE_DIRECTOR', 'ROLE_MANAGER', 'ROLE_RECEPTIONIST', 'ROLE_VERIFIED'])
            ->setPassword($hasher->hashPassword($user, 'askip@123'));
        $em->persist($user);
        $em->flush(); */
        return $this->render('main/index.html.twig');
    }

    #[Route('/about', 'app_about')]
    public function about(AboutRepository $repository, TeamRepository $t_rep): Response
    {
        $about = $repository->find(1);
        $teams = $t_rep->findBy([], ['position' => 'ASC']);
        return $this->render("main/about.html.twig", [
            'about' => $about,
            'teams' => $teams,
        ]);
    }

    #[Route('/registration-student', 'app_enrollment', methods: ['GET', 'POST'])]
    public function enrollment(Request $request, MailerInterface $mailer): Response
    {
        $data = new EnrollmentDTO();
        $form = $this->createForm(EnrollmentType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $mail = (new TemplatedEmail())
                ->to($_ENV['MY_MAIL'])
                ->from($data->email)
                ->subject('Demande d\'inscription')
                ->context(['data' => $data])
                ->htmlTemplate('emails/enrollment.html.twig');
            
            try {
                $mailer->send($mail);
                $this->addFlash('success', 'Demande d\'inscription envoyée avec succès');
                return $this->redirectToRoute('app_enrollment');
            } catch (\Throwable $th) {
                $this->addFlash('danger', 'Demande non envoyée');
            }
        }

        return $this->render('main/enrollment.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/contact', 'app_contact')]
    public function contact(Request $request, MailerInterface $mailer): Response
    {
        $data = new ContactDTO();

        $form = $this->createForm(ContactType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $mail = (new TemplatedEmail())
                ->to($_ENV['MY_MAIL'])
                ->from($data->email)
                ->subject($data->subject)
                ->htmlTemplate('emails/contact.html.twig')
                ->context(['data' => $data]);
            try {
                $mailer->send($mail);
                $this->addFlash('success', 'Votre mail a bien été envoyé');
                return $this->redirectToRoute('app_contact');
            } catch (\Exception $e) {
                $this->addFlash('danger', 'Impossible d\'envoyer le mail');
            }

        }
        return $this->render('main/contact.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/exams', 'app_exams')]
    public function exams(): Response
    {
        return $this->render('main/exams.html.twig');
    }

}
