<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Repository\ContactRepository;

#[IsGranted('ROLE_ADMIN')]
final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('admin/index.html.twig');
    }

    #[Route('/admin/contact', name: 'app_admin_contact', methods: ['GET'])]
    public function contact(ContactRepository $contactRepository): Response
    {
        return $this->render('admin/contact.html.twig', [
            'messages' => $contactRepository->findBy([], ['id' => 'DESC']),
        ]);
    }
}
