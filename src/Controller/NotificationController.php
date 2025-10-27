<?php
namespace App\Controller;

use App\Entity\Notification;
use App\Repository\NotificationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Psr\Log\LoggerInterface;

#[Route('/notifications')]
class NotificationController extends AbstractController
{
    private $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    #[Route('/', name: 'app_notifications')]
    public function index(NotificationRepository $notificationRepository): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $this->logger->error('Utilisateur non connecté pour accéder aux notifications');
            throw $this->createAccessDeniedException('Utilisateur non connecté');
        }
        $notifications = $notificationRepository->findBy(['user' => $user], ['date' => 'DESC']);

        return $this->render('notification/index.html.twig', [
            'notifications' => $notifications,
        ]);
    }

    #[Route('/mark-as-read/{id}', name: 'notification_read', methods: ['GET'])]
    public function markAsRead(int $id, NotificationRepository $repo, EntityManagerInterface $em, Request $request): JsonResponse
    {
        $this->logger->info('Tentative de marquage comme lu pour la notification ID: ' . $id . ', Requête AJAX: ' . ($request->isXmlHttpRequest() ? 'Oui' : 'Non'));

        try {
            // Vérifier si l'utilisateur est connecté
            $user = $this->getUser();
            if (!$user) {
                $this->logger->error('Utilisateur non connecté pour la notification ID: ' . $id);
                return new JsonResponse(['success' => false, 'message' => 'Utilisateur non connecté'], 401);
            }

            // Vérifier si l'utilisateur a ROLE_ADMIN (optionnel, commenté pour tester)
            /*
            if (!$this->isGranted('ROLE_ADMIN')) {
                $this->logger->error('Utilisateur non autorisé (ROLE_ADMIN requis) pour la notification ID: ' . $id);
                return new JsonResponse(['success' => false, 'message' => 'Non autorisé: ROLE_ADMIN requis'], 403);
            }
            */

            // Trouver la notification
            $notification = $repo->find($id);
            if (!$notification) {
                $this->logger->error('Notification non trouvée pour ID: ' . $id);
                return new JsonResponse(['success' => false, 'message' => 'Notification non trouvée'], 404);
            }

            // Vérifier si l'utilisateur est le destinataire
            if ($notification->getUser() !== $user) {
                $this->logger->error('Utilisateur non autorisé pour la notification ID: ' . $id);
                return new JsonResponse(['success' => false, 'message' => 'Non autorisé'], 403);
            }

            // Marquer comme lu
            $notification->setIsRead(true);
            $em->flush();

            $this->logger->info('Notification ID: ' . $id . ' marquée comme lue avec succès');
            return new JsonResponse(['success' => true], 200);
        } catch (\Exception $e) {
            $this->logger->error('Erreur lors du marquage comme lu pour la notification ID: ' . $id . ': ' . $e->getMessage());
            return new JsonResponse(['success' => false, 'message' => 'Erreur serveur: ' . $e->getMessage()], 500);
        }
    }
}