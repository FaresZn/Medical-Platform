<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/patients')]
class AdminPatientController extends AbstractController
{
    #[Route('/', name: 'admin_patients')]
    public function index(): Response
    {
        return $this->render('admin/patients/index.html.twig');
    }
}
