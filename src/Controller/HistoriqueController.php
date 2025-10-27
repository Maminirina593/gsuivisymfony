<?php
namespace App\Controller;

use App\Repository\HistoriqueRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HistoriqueController extends AbstractController
{
    #[Route('/historique', name: 'app_historique')]
    public function index(HistoriqueRepository $historiqueRepository): Response
    {
        // Récupérer l'historique des projets
        $historique = $historiqueRepository->findBy([], ['dateAction' => 'DESC']);

        // Retourner la vue
        return $this->render('historique/index.html.twig', [
            'historique' => $historique,
        ]);
    }

    // Afficher l'historique d'un projet spécifique
    #[Route('/historique/projet/{id}', name: 'app_historique_projet')]
    public function projetHistory(int $id, HistoriqueRepository $historiqueRepository): Response
    {
        $historique = $historiqueRepository->findByProjet($id);

        return $this->render('historique/projet.html.twig', [
            'historique' => $historique,
        ]);
    }
}
