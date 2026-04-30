<?php

namespace App\Command;

use App\Enum\MatchStatus;
use App\Repository\SportMatchRepository;
use App\Repository\TournamentRepository;
use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:user:stats', description: 'Affiche les statistiques d\'un joueur (matchs joués / gagnés / perdus).')]
class UserStatsCommand extends Command
{
    public function __construct(
        private UserRepository $users,
        private TournamentRepository $tournaments,
        private SportMatchRepository $matches,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('userId', InputArgument::REQUIRED, 'ID du joueur')
             ->addArgument('tournamentId', InputArgument::OPTIONAL, 'ID du tournoi (optionnel)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $user = $this->users->find((int) $input->getArgument('userId'));
        if (!$user) { $io->error('Utilisateur introuvable.'); return Command::FAILURE; }

        $criteria = ['player' => $user];
        $tournament = null;
        if ($tid = $input->getArgument('tournamentId')) {
            $tournament = $this->tournaments->find((int) $tid);
            if (!$tournament) { $io->error('Tournoi introuvable.'); return Command::FAILURE; }
        }

        $qb = $this->matches->createQueryBuilder('m')
            ->where('m.player1 = :u OR m.player2 = :u')
            ->setParameter('u', $user);
        if ($tournament) {
            $qb->andWhere('m.tournament = :t')->setParameter('t', $tournament);
        }
        $games = $qb->getQuery()->getResult();

        $played = $won = $lost = $draw = $pending = 0;
        foreach ($games as $m) {
            if ($m->getStatus() !== MatchStatus::FINISHED) { $pending++; continue; }
            $played++;
            $s1 = $m->getScorePlayer1(); $s2 = $m->getScorePlayer2();
            $isP1 = $m->getPlayer1()->getId() === $user->getId();
            $myScore = $isP1 ? $s1 : $s2;
            $opp = $isP1 ? $s2 : $s1;
            if ($myScore > $opp) $won++;
            elseif ($myScore < $opp) $lost++;
            else $draw++;
        }

        $io->title(sprintf('Stats — %s %s%s',
            $user->getFirstName(), $user->getLastName(),
            $tournament ? ' / Tournoi: ' . $tournament->getTournamentName() : ''
        ));
        $io->definitionList(
            ['Matchs terminés' => $played],
            ['Gagnés' => $won],
            ['Perdus' => $lost],
            ['Nuls' => $draw],
            ['En attente / en cours' => $pending],
        );

        return Command::SUCCESS;
    }
}
