<?php

namespace App\Controller;

use App\Entity\Apiculteur;
use App\Entity\Intervention;
use App\Entity\Ruche;
use App\Repository\InterventionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Actions sur UNE ruche : consulter ses interventions (8.3), en ajouter (8.4),
 * la supprimer (8.5).
 */
#[IsGranted('ROLE_USER')]
#[Route('/apiculteur/ruche/{id}', requirements: ['id' => '\d+'])]
class RucheController extends AbstractController
{
    private const PAR_PAGE = 10;

    /**
     * Renvoie le contenu de la boîte de dialogue d'une ruche (un morceau de HTML),
     * chargé en JavaScript avec fetch().
     */
    #[Route('/interventions', name: 'app_ruche_interventions', methods: ['GET'])]
    public function interventions(
        #[MapEntity(id: 'id')] Ruche $ruche,
        Request $request,
        InterventionRepository $interventionRepository,
    ): Response {
        $this->verifierProprietaire($ruche);
        $page = max(1, $request->query->getInt('page', 1));

        return $this->afficherListe($ruche, $page, $interventionRepository);
    }

    /**
     * Ajoute une intervention. La date et l'heure sont celles du serveur au moment
     * de l'enregistrement : l'utilisateur ne peut pas les modifier (sujet 8.4).
     */
    #[Route('/interventions', name: 'app_ruche_intervention_ajouter', methods: ['POST'])]
    public function ajouterIntervention(
        #[MapEntity(id: 'id')] Ruche $ruche,
        Request $request,
        InterventionRepository $interventionRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        $this->verifierProprietaire($ruche);

        // Jeton CSRF : la requête vient bien de notre page
        if (!$this->isCsrfTokenValid('intervention'.$ruche->getId(), $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $texte = trim($request->getPayload()->getString('texte'));
        if ('' === $texte || mb_strlen($texte) > 2000) {
            return $this->afficherListe($ruche, 1, $interventionRepository,
                "Le texte de l'intervention est obligatoire (2000 caractères maximum).",
                Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $intervention = new Intervention();
        $intervention->setTexte($texte);
        $intervention->setDate(new \DateTimeImmutable()); // maintenant
        $ruche->addIntervention($intervention);

        $entityManager->persist($intervention);
        $entityManager->flush();

        // On revient sur la première page, où se trouve la nouvelle intervention
        return $this->afficherListe($ruche, 1, $interventionRepository);
    }

    /**
     * Supprime une ruche. Grâce à orphanRemoval (dans Ruche.php), Doctrine supprime
     * aussi toutes ses interventions et récoltes (sujet 8.5).
     */
    #[Route('/supprimer', name: 'app_ruche_supprimer', methods: ['POST'])]
    public function supprimer(
        #[MapEntity(id: 'id')] Ruche $ruche,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $this->verifierProprietaire($ruche);

        if (!$this->isCsrfTokenValid('supprimer'.$ruche->getId(), $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $nom = $ruche->getNom();
        $entityManager->remove($ruche);
        $entityManager->flush();

        $this->addFlash('succes', sprintf('La ruche « %s » a été supprimée.', $nom));

        return $this->redirectToRoute('app_apiculteur');
    }

    /**
     * Sécurité : un apiculteur ne peut voir ou modifier QUE ses propres ruches.
     * Si quelqu'un change l'id dans l'adresse pour viser la ruche d'un autre,
     * on répond « page introuvable » (404) sans rien révéler.
     */
    private function verifierProprietaire(Ruche $ruche): void
    {
        $apiculteur = $this->getUser();
        if (!$apiculteur instanceof Apiculteur || $ruche->getApiculteur()?->getId() !== $apiculteur->getId()) {
            throw $this->createNotFoundException();
        }
    }

    private function afficherListe(
        Ruche $ruche,
        int $page,
        InterventionRepository $interventionRepository,
        ?string $erreur = null,
        int $statut = Response::HTTP_OK,
    ): Response {
        $interventions = $interventionRepository->findPageParRuche($ruche, $page, self::PAR_PAGE);
        $nbPages = max(1, (int) ceil(count($interventions) / self::PAR_PAGE));

        // Page trop grande (ex : ?page=99) : on affiche la dernière
        if ($page > $nbPages) {
            $page = $nbPages;
            $interventions = $interventionRepository->findPageParRuche($ruche, $page, self::PAR_PAGE);
        }

        return $this->render('ruche/_interventions.html.twig', [
            'ruche' => $ruche,
            'interventions' => $interventions,
            'page' => $page,
            'nbPages' => $nbPages,
            'erreur' => $erreur,
        ], new Response(null, $statut));
    }
}
