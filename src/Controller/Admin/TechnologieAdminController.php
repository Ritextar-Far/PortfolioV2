<?php

namespace App\Controller\Admin;

use App\Form\TechnologieType;
use App\Repository\TechnologieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Entity\Technologie;

#[IsGranted('ROLE_ADMIN')]
final class TechnologieAdminController extends AbstractController
{
    #[Route('/admin/technologies', name: 'app_admin_technologies', methods: ['GET'])]
    public function index(TechnologieRepository $technologieRepository): Response
    {
        return $this->render('admin/technologie.html.twig', [
            'technologies' => $technologieRepository->findBy([], ['Nom' => 'ASC']),
        ]);
    }

    #[Route('/admin/technologies/nouvelle', name: 'app_admin_technologies_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TechnologieType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($form->getData());
            $entityManager->flush();

            $this->addFlash('success', 'La technologie a été ajoutée.');

            return $this->redirectToRoute('app_admin_technologies');
        }

        return $this->render('admin/technologie_new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/admin/technologies/{id}/modifier', name: 'app_admin_technologies_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Technologie $technologie, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TechnologieType::class, $technologie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'La technologie a été modifiée.');

            return $this->redirectToRoute('app_admin_technologies');
        }

        return $this->render('admin/technologie_new.html.twig', [
            'form' => $form,
            'technologie' => $technologie,
            'is_edit' => true,
        ]);
    }

    #[Route('/admin/technologies/{id}/supprimer', name: 'app_admin_technologies_delete', methods: ['POST'])]
    public function delete(Request $request, Technologie $technologie, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete-technologie-' . $technologie->getId(), (string) $request->request->get('_token'))) {
            $entityManager->remove($technologie);
            $entityManager->flush();

            $this->addFlash('success', 'La technologie a été supprimée.');
        }

        return $this->redirectToRoute('app_admin_technologies');
    }
}
