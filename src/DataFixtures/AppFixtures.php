<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Tournament;
use App\Entity\Registration;
use App\Entity\SportMatch;
use App\Enum\UserStatus;
use App\Enum\RegistrationStatus;
use App\Enum\MatchStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private const PLAYERS = [
        ['Petitjean', 'Édouard', 'zlanglois', 'thomas.gautier@dossantos.com'],
        ['Blanc', 'Capucine', 'rmartins', 'thomas.guichard@morin.fr'],
        ['Devaux', 'Guillaume', 'christine03', 'richard.bigot@peltier.com'],
        ['Jourdan', 'André', 'charrier.isabelle', 'tdupont@yahoo.fr'],
        ['Renaud', 'Suzanne', 'bvallee', 'marques.gregoire@michaud.com'],
        ['Thierry', 'Aimé', 'jmorel', 'jcollet@bouvet.com'],
        ['Da Costa', 'Bernadette', 'gilles44', 'dominique67@pereira.net'],
        ['Petit', 'Aimé', 'pcolas', 'anastasie03@fabre.org'],
        ['Le Gall', 'Pauline', 'ilouis', 'emile.legendre@vallet.fr'],
        ['Dupre', 'Benjamin', 'mhoareau', 'bparent@orange.fr'],
        ['Duhamel', 'Richard', 'vvidal', 'lebon.astrid@launay.fr'],
        ['Michel', 'Guillaume', 'bouvier.philippe', 'navarro.victor@yahoo.fr'],
        ['Sanchez', 'Cécile', 'emmanuelle05', 'emmanuel13@masse.fr'],
        ['Guerin', 'Louise', 'zbodin', 'xbarbier@orange.fr'],
        ['Payet', 'Matthieu', 'amelie26', 'weiss.brigitte@tele2.fr'],
    ];

    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        $users = [];

        $admin = (new User())
            ->setLastName('Admin')->setFirstName('System')
            ->setUsername('admin')->setEmailAddress('admin@tournois.fr')
            ->setStatus(UserStatus::ACTIVE)->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);
        $users[] = $admin;

        $known = (new User())
            ->setLastName('Dembele')->setFirstName('Ousmane')
            ->setUsername('dembele')->setEmailAddress('dembele@psg.fr')
            ->setStatus(UserStatus::ACTIVE);
        $known->setPassword($this->hasher->hashPassword($known, 'toortoor'));
        $manager->persist($known);
        $users[] = $known;

        foreach (self::PLAYERS as [$last, $first, $username, $email]) {
            $u = (new User())
                ->setLastName($last)->setFirstName($first)
                ->setUsername($username)->setEmailAddress($email)
                ->setStatus(UserStatus::ACTIVE);
            $u->setPassword($this->hasher->hashPassword($u, 'password'));
            $manager->persist($u);
            $users[] = $u;
        }

        $t1 = (new Tournament())
            ->setTournamentName('Master de Tennis')
            ->setStartDate(new \DateTime('+1 month'))
            ->setEndDate(new \DateTime('+1 month + 2 days'))
            ->setDescription('Le grand tournoi annuel de tennis.')
            ->setSport('Tennis')->setMaxParticipants(8)
            ->setLocation('Roland-Garros')->setOrganizer($admin);
        $manager->persist($t1);

        $t2 = (new Tournament())
            ->setTournamentName('LAN Party Gaming')
            ->setStartDate(new \DateTime('-1 day'))
            ->setEndDate(new \DateTime('+1 day'))
            ->setDescription('Tournoi e-sport local en cours.')
            ->setSport('E-sport')->setMaxParticipants(16)
            ->setLocation('Paris')->setOrganizer($users[1]);
        $manager->persist($t2);

        foreach ([1, 2, 3, 4, 5] as $idx) {
            $reg = (new Registration())
                ->setTournament($t2)->setPlayer($users[$idx])
                ->setRegistrationDate(new \DateTime('-3 days'))
                ->setStatus(RegistrationStatus::CONFIRMED);
            $manager->persist($reg);
        }

        $m1 = (new SportMatch())
            ->setTournament($t2)->setPlayer1($users[1])->setPlayer2($users[2])
            ->setMatchDate(new \DateTime('-2 hours'))
            ->setScorePlayer1(3)->setScorePlayer2(1)
            ->setStatus(MatchStatus::FINISHED);
        $manager->persist($m1);

        $m2 = (new SportMatch())
            ->setTournament($t2)->setPlayer1($users[3])->setPlayer2($users[4])
            ->setMatchDate(new \DateTime('+2 hours'))
            ->setStatus(MatchStatus::PENDING);
        $manager->persist($m2);

        $psg = [];
        foreach ([
            ['Doue', 'Desire', 'doue', 'doue@psg.fr'],
            ['Vitinha', 'Vitor', 'vitinha', 'vitinha@psg.fr'],
            ['Barcola', 'Bradley', 'barcola', 'barcola@psg.fr'],
        ] as [$last, $first, $username, $email]) {
            $u = (new User())
                ->setLastName($last)->setFirstName($first)
                ->setUsername($username)->setEmailAddress($email)
                ->setStatus(UserStatus::ACTIVE);
            $u->setPassword($this->hasher->hashPassword($u, 'password'));
            $manager->persist($u);
            $psg[] = $u;
        }

        $t3 = (new Tournament())
            ->setTournamentName('Coupe du Monde')
            ->setStartDate(new \DateTime('+2 months'))
            ->setEndDate(new \DateTime('+2 months + 30 days'))
            ->setDescription('Coupe du Monde de football.')
            ->setSport('Football')->setMaxParticipants(32)
            ->setLocation('International')->setOrganizer($admin);
        $manager->persist($t3);

        foreach ([$known, ...$psg] as $player) {
            $reg = (new Registration())
                ->setTournament($t3)->setPlayer($player)
                ->setRegistrationDate(new \DateTime('-1 day'))
                ->setStatus(RegistrationStatus::CONFIRMED);
            $manager->persist($reg);
        }

        $manager->flush();
    }
}
