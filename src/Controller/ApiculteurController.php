<?php

namespace App\Controller;

use App\Repository\RucheRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Page de l'apiculteur connecté (sujet 8.1).
 * #[IsGranted] : seul un utilisateur connecté peut y accéder,
 * sinon Symfony le renvoie vers la page de connexion.
 */
#[IsGranted('ROLE_USER')]
class ApiculteurController extends AbstractController
{
    #[Route('/apiculteur', name: 'app_apiculteur')]
    public function index(RucheRepository $rucheRepository): Response
    {
        // Uniquement les ruches de l'apiculteur connecté, jamais celles des autres
        $ruches = $rucheRepository->findBy(
            ['apiculteur' => $this->getUser()],
            ['nom' => 'ASC']
        );

        return $this->render('apiculteur/index.html.twig', [
            'ruches' => $ruches,
        ]);
    }
}
