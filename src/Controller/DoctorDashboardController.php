<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DoctorDashboardController extends AbstractController
{
    #[Route('/doctor/dashboard', name: 'doctor_dashboard')]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_DOCTOR');
        return $this->render('doctor/dashboard.html.twig', [
            'controller_name' => 'DoctorDashboardController',
        ]);
    }
}
