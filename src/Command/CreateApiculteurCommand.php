<?php

namespace App\Command;

use App\Entity\Apiculteur;
use App\Repository\ApiculteurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Crée un compte apiculteur depuis le terminal :
 *   php bin/console app:create-apiculteur email@exemple.fr Prénom Nom
 * Le mot de passe est demandé sans être affiché, puis haché avant d'être enregistré.
 */
#[AsCommand(name: 'app:create-apiculteur', description: 'Crée un compte apiculteur')]
class CreateApiculteurCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly ApiculteurRepository $apiculteurRepository,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::REQUIRED, "Email de l'apiculteur")
            ->addArgument('prenom', InputArgument::REQUIRED, "Prénom de l'apiculteur")
            ->addArgument('nom', InputArgument::REQUIRED, "Nom de l'apiculteur");
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = trim((string) $input->getArgument('email'));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $io->error('Email invalide.');

            return Command::FAILURE;
        }

        if ($this->apiculteurRepository->findOneBy(['email' => $email])) {
            $io->error('Un apiculteur avec cet email existe déjà.');

            return Command::FAILURE;
        }

        // askHidden : le mot de passe ne s'affiche pas pendant la saisie
        $motDePasse = (string) $io->askHidden('Mot de passe (8 caractères minimum)');
        if (mb_strlen($motDePasse) < 8) {
            $io->error('Le mot de passe doit faire au moins 8 caractères.');

            return Command::FAILURE;
        }

        $apiculteur = new Apiculteur();
        $apiculteur->setEmail($email);
        $apiculteur->setPrenom(trim((string) $input->getArgument('prenom')));
        $apiculteur->setNom(trim((string) $input->getArgument('nom')));
        // On n'enregistre JAMAIS le mot de passe en clair : on enregistre son hachage
        $apiculteur->setPassword($this->passwordHasher->hashPassword($apiculteur, $motDePasse));

        $this->entityManager->persist($apiculteur);
        $this->entityManager->flush();

        $io->success(sprintf('Apiculteur %s (%s) créé.', $apiculteur->getNomComplet(), $email));

        return Command::SUCCESS;
    }
}
