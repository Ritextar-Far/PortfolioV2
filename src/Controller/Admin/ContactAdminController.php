<?php

namespace App\Controller\Admin;

use App\Repository\ContactRepository;
use App\Entity\Contact;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\Request;

#[IsGranted('ROLE_ADMIN')]
final class ContactAdminController extends AbstractController
{
    #[Route('/admin/contact', name: 'app_admin_contact', methods: ['GET'])]
    public function index(ContactRepository $contactRepository): Response
    {
        return $this->render('admin/contact.html.twig', [
            'messages' => $contactRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/admin/contact/{id}/supprimer', name: 'app_admin_contact_delete', methods: ['POST'])]
    public function delete(Request $request, Contact $contact, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete-contact-' . $contact->getId(), (string) $request->request->get('_token'))) {
            $entityManager->remove($contact);
            $entityManager->flush();

            $this->addFlash('success', 'Le message a été supprimé.');
        }

        return $this->redirectToRoute('app_admin_contact');
    }
}
