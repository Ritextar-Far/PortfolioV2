<?php

namespace App\Controller\Admin;

use App\Form\ProjetType;
use App\Entity\Projet;
use App\Repository\ProjetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

#[IsGranted('ROLE_ADMIN')]
final class ProjetAdminController extends AbstractController
{
    #[Route('/admin/projets', name: 'app_admin_projets', methods: ['GET'])]
    public function index(ProjetRepository $projetRepository): Response
    {
        return $this->render('admin/projets.html.twig', [
            'projets' => $projetRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/admin/projets/nouveau', name: 'app_admin_projets_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        SluggerInterface $slugger,
    ): Response {
        $form = $this->createForm(ProjetType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $image */
            $image = $form->get('Image')->getData();
            $filename = $slugger->slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME))->lower()
                . '-' . bin2hex(random_bytes(6)) . '.' . $image->guessExtension();

            $image->move(
                $this->getParameter('kernel.project_dir') . '/public/images/projets',
                $filename,
            );

            $projet = $form->getData();
            $projet->setImage('images/projets/' . $filename);

            $entityManager->persist($projet);
            $entityManager->flush();

            $this->addFlash('success', 'Le projet a été ajouté.');

            return $this->redirectToRoute('app_admin_projets');
        }

        return $this->render('admin/projet_new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/admin/projets/{id}/modifier', name: 'app_admin_projets_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Projet $projet,
        EntityManagerInterface $entityManager,
        SluggerInterface $slugger,
    ): Response {
        $oldImage = $projet->getImage();
        $form = $this->createForm(ProjetType::class, $projet, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $image */
            $image = $form->get('Image')->getData();

            if ($image !== null) {
                $filename = $slugger->slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME))->lower()
                    . '-' . bin2hex(random_bytes(6)) . '.' . $image->guessExtension();

                $image->move(
                    $this->getParameter('kernel.project_dir') . '/public/images/projets',
                    $filename,
                );
                $projet->setImage('images/projets/' . $filename);

                $oldImagePath = $this->getParameter('kernel.project_dir') . '/public/' . ltrim($oldImage ?? '', '/');
                $projetsImagesPath = $this->getParameter('kernel.project_dir') . '/public/images/projets/';

                if ($oldImagePath !== $projetsImagesPath && str_starts_with($oldImagePath, $projetsImagesPath) && is_file($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $entityManager->flush();
            $this->addFlash('success', 'Le projet a été modifié.');

            return $this->redirectToRoute('app_admin_projets');
        }

        return $this->render('admin/projet_new.html.twig', [
            'form' => $form,
            'projet' => $projet,
            'is_edit' => true,
        ]);
    }

    #[Route('/admin/projets/{id}/supprimer', name: 'app_admin_projets_delete', methods: ['POST'])]
    public function delete(Request $request, Projet $projet, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete-projet-' . $projet->getId(), (string) $request->request->get('_token'))) {
            $imagePath = $this->getParameter('kernel.project_dir') . '/public/' . ltrim($projet->getImage() ?? '', '/');
            $projetsImagesPath = $this->getParameter('kernel.project_dir') . '/public/images/projets/';

            if ($imagePath !== '' && str_starts_with($imagePath, $projetsImagesPath) && is_file($imagePath)) {
                unlink($imagePath);
            }

            $entityManager->remove($projet);
            $entityManager->flush();

            $this->addFlash('success', 'Le projet a été supprimé.');
        }

        return $this->redirectToRoute('app_admin_projets');
    }
}
