<?php
namespace App\Controller\Admin;

use App\Entity\Player;
use App\Repository\AvisRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PlayerAdminController extends AbstractController
{
    #[Route('/player/{id}/avis', name: 'avis_joueur')]
    public function avisJoueur(Player $player, AvisRepository $avisRepository): Response
    {
        // Trier par Date au lieu de createdAt
        $avis = $avisRepository->findBy(['Player' => $player], ['Date' => 'DESC']);

        return $this->render('player/avis_joueur.html.twig', [
            'player' => $player,
            'avis' => $avis,
        ]);
    }
}
