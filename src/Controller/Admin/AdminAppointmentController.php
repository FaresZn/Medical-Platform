<?php

namespace App\Controller\Admin;

use App\Entity\Patient;
use App\Entity\Doctor;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

#[Route('/admin/appointments')]
class AdminAppointmentController extends AbstractController
{
    #[Route('/', name: 'admin_appointments')]
    public function index(EntityManagerInterface $em): Response
    {
        // Show ALL appointments (PENDING, APPROVED, CONFIRMED)
        $appointments = $em->getRepository(Patient::class)->findBy(
            [],
            ['createdAt' => 'DESC']
        );

        $doctors = $em->getRepository(Doctor::class)->findAll();

        return $this->render('admin/appointments/index.html.twig', [
            'appointments' => $appointments,
            'doctors' => $doctors
        ]);
    }

    #[Route('/assign/{id}', name: 'admin_appointments_assign', methods: ['POST'])]
    public function assign(
        Request $request,
        Patient $appointment,
        EntityManagerInterface $em
    ): Response {
        
        $doctorId = $request->request->get('doctor_id');
        $doctor = $em->getRepository(Doctor::class)->find($doctorId);

        if (!$doctor) {
            $this->addFlash('error', 'Doctor not found.');
            return $this->redirectToRoute('admin_appointments');
        }

        // Assign doctor + update appointment status
        $appointment->setDoctor($doctor);
        $appointment->setStatus('APPROVED');

        $em->flush();

        $this->addFlash('success', 'Doctor assigned successfully!');
        return $this->redirectToRoute('admin_appointments');
    }

    #[Route('/confirm/{id}', name: 'admin_appointments_confirm', methods: ['POST'])]
    public function confirmAppointment(
        Patient $appointment,
        EntityManagerInterface $em,
        MailerInterface $mailer
    ): Response {

        if (!$appointment->getDoctor()) {
            $this->addFlash('error', 'Please assign a doctor before confirming.');
            return $this->redirectToRoute('admin_appointments');
        }

        // Update status
        $appointment->setStatus('CONFIRMED');
        $em->flush();

        // Build & send the email
        $email = (new Email())
            ->from('noreply@demomailtrap.com')
            ->to($appointment->getEmail())
            ->subject('Your Appointment is Confirmed')
            ->html("
                <h2>Hello {$appointment->getFirstname()},</h2>
                <p>Your appointment has been <strong>confirmed</strong>.</p>
                
                <p><strong>Doctor:</strong> {$appointment->getDoctor()->getFirstname()} {$appointment->getDoctor()->getLastname()}</p>
                <p><strong>Speciality:</strong> {$appointment->getDoctor()->getSpeciality()}</p>
                <p><strong>Date & Time:</strong> {$appointment->getAppointmentTime()->format('Y-m-d H:i')}</p>
                
                <p>Thank you for choosing our clinic.</p>
            ");

        $mailer->send($email);

        $this->addFlash('success', 'Appointment confirmed and email sent.');
        return $this->redirectToRoute('admin_appointments');
    }
}
