<?php

namespace App\Controller\Admin;

use App\Entity\Doctor;
use App\Form\DoctorType;
use App\Repository\DoctorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[Route('/admin/doctors')]
class AdminDoctorController extends AbstractController
{
    #[Route('/', name: 'admin_doctors')]
    public function index(DoctorRepository $repo): Response
    {
        return $this->render('admin/doctors/index.html.twig', [
            'doctors' => $repo->findAll(),
        ]);
    }

    #[Route('/new', name: 'admin_doctors_new')]
    public function new(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
        $doctor = new Doctor();
        $form = $this->createForm(DoctorType::class, $doctor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // 1️⃣ Get raw password from form
            $plainPassword = $form->get('password')->getData();

            // 2️⃣ Hash the password
           $hashedPassword = $passwordHasher->hashPassword($doctor, $doctor->getPassword());
           $doctor->setPassword($hashedPassword);  

            // 3️⃣ Save doctor
            $em->persist($doctor);
            $em->flush();

            return $this->redirectToRoute('admin_doctors');
        }

        return $this->render('admin/doctors/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/edit/{id}', name: 'admin_doctors_edit')]
    public function edit(
        Doctor $doctor,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $form = $this->createForm(DoctorType::class, $doctor);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('admin_doctors');
        }

        return $this->render('admin/doctors/edit.html.twig', [
            'form' => $form->createView(),
            'doctor' => $doctor
        ]);
    }

    #[Route('/delete/{id}', name: 'admin_doctors_delete')]
    public function delete(Doctor $doctor, EntityManagerInterface $em): Response
    {
        $em->remove($doctor);
        $em->flush();

        return $this->redirectToRoute('admin_doctors');
    }
}
