<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    /**
     * Page d'accueil publique = formulaire de connexion (sujet 8.1).
     * Symfony traite lui-même l'envoi du formulaire (form_login dans security.yaml) :
     * cette méthode ne fait qu'afficher la page, avec l'erreur éventuelle.
     */
    #[Route('/', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Déjà connecté : on va directement sur la page apiculteur
        if ($this->getUser()) {
            return $this->redirectToRoute('app_apiculteur');
        }

        return $this->render('security/login.html.twig', [
            // dernière erreur de connexion (mauvais email ou mot de passe)
            'error' => $authenticationUtils->getLastAuthenticationError(),
            // dernier email saisi, pour pré-remplir le champ
            'last_username' => $authenticationUtils->getLastUsername(),
        ]);
    }

    /**
     * La déconnexion est gérée par Symfony (logout dans security.yaml).
     * Cette méthode n'est jamais exécutée, elle sert juste à déclarer la route.
     */
    #[Route('/logout', name: 'app_logout')]
    public function logout(): never
    {
        throw new \LogicException('Cette méthode est interceptée par le pare-feu (firewall).');
    }
}
