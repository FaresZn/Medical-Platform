<?php

namespace App\Controller;

use App\Entity\Patient;
use App\Form\AppointmentRequestType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class AppointmentController extends AbstractController
{
    #[Route('/appointment/request', name: 'appointment_request')]
    public function request(
        Request $request,
        EntityManagerInterface $em,
        MailerInterface $mailer
    ): Response {

        $patient = new Patient();

        $form = $this->createForm(AppointmentRequestType::class, $patient);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $patient->setCreatedAt(new \DateTimeImmutable());
            $em->persist($patient);
            $em->flush();

            // SEND EMAIL TO PATIENT
            $email = (new Email())
                ->from('noreply@demomailtrap.com')
                ->to($patient->getEmail())
                ->subject('Your Appointment Request is Pending')
                ->html("
                    <h2>Hello {$patient->getFirstname()}!</h2>
                    <p>Your appointment request has been received.</p>
                    <p><strong>Symptoms:</strong> {$patient->getSymptoms()}</p>
                    <p><strong>Preferred date:</strong> {$patient->getAppointmentTime()->format('Y-m-d H:i')}</p>
                    <p>Our team will review your request and assign a doctor soon.</p>
                ");

            $mailer->send($email);

            return $this->redirectToRoute('appointment_request_success');
        }

        return $this->render('appointment/request.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/appointment/success', name: 'appointment_request_success')]
    public function success(): Response
    {
        return $this->render('appointment/success.html.twig');
    }
}
