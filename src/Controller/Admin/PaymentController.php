<?php

namespace App\Controller\Admin;

use App\Entity\Payment;
use App\Entity\Student;
use App\Form\PaymentType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/school-payment')]
final class PaymentController extends AbstractController
{
    #[Route(name: 'admin_payment', methods: ['GET'])]
    public function index(Request $request, EntityManagerInterface $em): Response
    {
        $matricule = $request->query->get('matricule');
        $student = null;
        $payments = [];

        if ($matricule) {
            $student = $em->getRepository(Student::class)->findOneBy(['matricule' => $matricule]);
            if ($student) {
                $payments = $student->getPayments();
            }
        }

        return $this->render('admin/payment/index.html.twig', [
            'student' => $student,
            'payments' => $payments,
            'matricule' => $matricule,
        ]);
    }

    #[Route('/edit-payment-for-student/{id}/', name: 'admin_pay_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Payment $payment, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PaymentType::class, $payment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Le paiement a été mis à jour avec succès.');
            return $this->redirectToRoute('admin_student_show', ['id' => $payment->getStudent()->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/payment/edit.html.twig', [
            'payment' => $payment,
            'form' => $form,
        ]);
    }
}
