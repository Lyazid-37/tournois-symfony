<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Tournament;
use App\Entity\Registration;
use App\Entity\SportMatch;
use App\Enum\UserStatus;
use App\Enum\RegistrationStatus; // À commenter/adapter si tu n'as pas fait cet Enum
use App\Enum\MatchStatus;        // À commenter/adapter si tu n'as pas fait cet Enum
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Faker\Factory;

class AppFixtures extends Fixture
{
    private $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // Tableau pour stocker les joueurs générés afin de les réutiliser dans les matchs
        $users = [];

        // --- 1. CRÉATION D'UN ADMIN ---
        $admin = new User();
        $admin->setLastName("Admin")
              ->setFirstName("System")
              ->setUsername("admin")
              ->setEmailAddress("admin@tournois.fr")
              ->setStatus(UserStatus::ACTIVE);
        
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin'));
        $manager->persist($admin);
        $users[] = $admin;

        // --- 2. CRÉATION DES USERS (Joueurs) ---
        for ($i = 0; $i < 15; $i++) {
            $user = new User();
            $user->setLastName($faker->lastName)
                 ->setFirstName($faker->firstName)
                 ->setUsername($faker->unique()->userName) // Unicité importante !
                 ->setEmailAddress($faker->unique()->email)
                 ->setStatus(UserStatus::ACTIVE); 
            
            $password = $this->hasher->hashPassword($user, 'password');
            $user->setPassword($password);

            $manager->persist($user);
            $users[] = $user;
        }

        // --- 3. CRÉATION DES TOURNOIS ---
        
        // Tournoi 1 : À venir (Organisé par l'Admin)
        $t1 = new Tournament();
        $t1->setTournamentName("Master de Tennis")
           ->setStartDate(new \DateTime('+1 month'))
           ->setEndDate(new \DateTime('+1 month + 2 days'))
           ->setDescription("Le grand tournoi annuel de tennis.")
           ->setSport("Tennis")
           ->setMaxParticipants(8)
           ->setOrganizer($admin); // CORRECTION : On assigne l'organisateur !
        $manager->persist($t1);

        // Tournoi 2 : En cours (Organisé par un joueur aléatoire)
        $t2 = new Tournament();
        $t2->setTournamentName("LAN Party Gaming")
           ->setStartDate(new \DateTime('-1 day'))
           ->setEndDate(new \DateTime('+1 day'))
           ->setDescription("Tournoi e-sport local en cours.")
           ->setSport("E-sport")
           ->setMaxParticipants(16)
           ->setOrganizer($users[1]); // CORRECTION : On assigne l'organisateur !
        $manager->persist($t2);


        // --- 4. CRÉATION DES INSCRIPTIONS (Registrations) ---
        // On inscrit quelques joueurs au Tournoi 2
        for ($i = 2; $i < 6; $i++) {
            $reg = new Registration();
            $reg->setTournament($t2)
                ->setPlayer($users[$i])
                ->setRegistrationDate($faker->dateTimeBetween('-5 days', '-2 days'))
                // Si tu n'as pas créé l'Enum RegistrationStatus, remplace par ->setStatus('confirmée')
                ->setStatus(RegistrationStatus::CONFIRMED ?? 'confirmée'); 
            
            $manager->persist($reg);
        }


        // --- 5. CRÉATION DES MATCHS (SportMatch) ---
        // On crée 2 matchs pour le Tournoi 2 (En cours)
        
        // Match 1 : Terminé
        $match1 = new SportMatch();
        $match1->setTournament($t2)
               ->setPlayer1($users[2])
               ->setPlayer2($users[3])
               ->setMatchDate(new \DateTime('-2 hours'))
               ->setScorePlayer1(3)
               ->setScorePlayer2(1)
               // Si tu n'as pas créé l'Enum MatchStatus, remplace par ->setStatus('terminé')
               ->setStatus(MatchStatus::FINISHED ?? 'terminé');
        $manager->persist($match1);

        // Match 2 : En attente
        $match2 = new SportMatch();
        $match2->setTournament($t2)
               ->setPlayer1($users[4])
               ->setPlayer2($users[5])
               ->setMatchDate(new \DateTime('+2 hours'))
               ->setScorePlayer1(0)
               ->setScorePlayer2(0)
               // Si tu n'as pas créé l'Enum MatchStatus, remplace par ->setStatus('en attente')
               ->setStatus(MatchStatus::PENDING ?? 'en attente');
        $manager->persist($match2);


        // --- 6. SAUVEGARDE EN BASE ---
        $manager->flush();
    }
}

?>