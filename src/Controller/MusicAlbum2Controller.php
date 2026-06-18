<?php

namespace App\Controller;

use App\Entity\MusicAlbum2;
use App\Form\MusicAlbum2Type;
use App\Repository\MusicAlbum2Repository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/music/album2')]
final class MusicAlbum2Controller extends AbstractController
{
    #[Route(name: 'app_music_album2_index', methods: ['GET'])]
    public function index(MusicAlbum2Repository $musicAlbum2Repository): Response
    {
        return $this->render('music_album2/index.html.twig', [
            'music_album2s' => $musicAlbum2Repository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_music_album2_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $musicAlbum2 = new MusicAlbum2();
        $form = $this->createForm(MusicAlbum2Type::class, $musicAlbum2);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($musicAlbum2);
            $entityManager->flush();

            return $this->redirectToRoute('app_music_album2_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('music_album2/new.html.twig', [
            'music_album2' => $musicAlbum2,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_music_album2_show', methods: ['GET'])]
    public function show(MusicAlbum2 $musicAlbum2): Response
    {
        return $this->render('music_album2/show.html.twig', [
            'music_album2' => $musicAlbum2,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_music_album2_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, MusicAlbum2 $musicAlbum2, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MusicAlbum2Type::class, $musicAlbum2);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_music_album2_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('music_album2/edit.html.twig', [
            'music_album2' => $musicAlbum2,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_music_album2_delete', methods: ['POST'])]
    public function delete(Request $request, MusicAlbum2 $musicAlbum2, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$musicAlbum2->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($musicAlbum2);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_music_album2_index', [], Response::HTTP_SEE_OTHER);
    }
}
