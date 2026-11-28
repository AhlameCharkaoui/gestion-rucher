<?php

namespace App\Controller;

use App\Entity\Apiculteur;
use App\Entity\Ruche;
use App\Form\RucheType;
use App\Repository\RucheRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Page de l'apiculteur connecté (sujet 8.1 et 8.2).
 * #[IsGranted] : seul un utilisateur connecté peut y accéder,
 * sinon Symfony le renvoie vers la page de connexion.
 */
#[IsGranted('ROLE_USER')]
class ApiculteurController extends AbstractController
{
    #[Route('/apiculteur', name: 'app_apiculteur', methods: ['GET', 'POST'])]
    public function index(Request $request, RucheRepository $rucheRepository, EntityManagerInterface $entityManager): Response
    {
        $apiculteur = $this->getUser();
        if (!$apiculteur instanceof Apiculteur) {
            throw $this->createAccessDeniedException();
        }

        // Formulaire d'ajout de ruche (affiché dans la boîte de dialogue)
        $ruche = new Ruche();
        $form = $this->createForm(RucheType::class, $ruche);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // La ruche appartient toujours à l'apiculteur connecté
            $ruche->setApiculteur($apiculteur);
            $entityManager->persist($ruche); // « prépare » l'enregistrement
            $entityManager->flush();         // exécute l'INSERT dans la base

            $this->addFlash('succes', sprintf('La ruche « %s » a été ajoutée.', $ruche->getNom()));

            // Redirection après un POST : évite de renvoyer le formulaire en actualisant la page
            return $this->redirectToRoute('app_apiculteur');
        }

        // Uniquement les ruches de l'apiculteur connecté, jamais celles des autres
        $ruches = $rucheRepository->findBy(['apiculteur' => $apiculteur], ['nom' => 'ASC']);

        return $this->render('apiculteur/index.html.twig', [
            'ruches' => $ruches,
            'form' => $form,
            // si le formulaire envoyé contient des erreurs, on rouvre la boîte de dialogue
            'ouvrir_dialogue' => $form->isSubmitted(),
        ]);
    }
}
