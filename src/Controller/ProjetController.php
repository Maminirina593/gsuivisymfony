<?php

namespace App\Controller;

use App\Entity\Projet;
use App\Entity\ProjetSearch;
use App\Entity\Historique;
use App\Entity\Notification;
use App\Form\ProjetSearchType;
use App\Form\ProjetType;
use App\Repository\ProjetRepository;
use App\Repository\TacheRepository;
use App\Repository\HistoriqueRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Dompdf\Dompdf;
use Dompdf\Options;

class ProjetController extends AbstractController
{
    #[Route('/Projet/Liste', name: 'projet_list')]
    public function index(
        ProjetRepository $projetRepository,
        PaginatorInterface $paginator,
        Request $request
    ): Response {
        // Créer l'objet de recherche et le formulaire
        $search = new ProjetSearch();
        $form = $this->createForm(ProjetSearchType::class, $search);
        $form->handleRequest($request);

        $queryBuilder = $projetRepository->createQueryBuilder('p')
            ->leftJoin('p.categorie', 'c')
            ->leftJoin('p.statut', 's')
            ->addSelect('c, s')
            ->orderBy('p.id', 'DESC');

        // Stocker les paramètres de recherche pour les passer au template
        $searchParams = [
            'searchTerm' => $search->getSearchTerm(),
            'dateDebutSearch' => $search->getDateDebutSearch() ? $search->getDateDebutSearch()->format('Y-m-d') : null,
            'dateFinSearch' => $search->getDateFinSearch() ? $search->getDateFinSearch()->format('Y-m-d') : null,
        ];

        if ($form->isSubmitted() && $form->isValid()) {
            $searchTerm = $search->getSearchTerm();
            $dateDebut = $search->getDateDebutSearch();
            $dateFin = $search->getDateFinSearch();

            if ($searchTerm) {
                $queryBuilder->andWhere('(p.nomP LIKE :searchTerm OR p.description LIKE :searchTerm OR c.libelleC LIKE :searchTerm OR s.libelleS LIKE :searchTerm)')
                    ->setParameter('searchTerm', '%' . $searchTerm . '%');
            }
            if ($dateDebut) {
                $queryBuilder->andWhere('p.dateDebut >= :dateDebut')
                    ->setParameter('dateDebut', $dateDebut);
            }
            if ($dateFin) {
                $queryBuilder->andWhere('p.dateFin <= :dateFin')
                    ->setParameter('dateFin', $dateFin);
            }
        }

        // Récupération du numéro de page dans l’URL : ?page=1, ?page=2, etc.
        $page = $request->query->getInt('page', 1);

        // Pagination avec 7 résultats par page
        $projets = $paginator->paginate(
            $queryBuilder,
            $page,
            7
        );

        // Rendu du template avec le formulaire, les projets et les paramètres de recherche
        return $this->render('projet/ListeProjet.html.twig', [
            'form' => $form->createView(),
            'projets' => $projets,
            'searchParams' => $searchParams,
        ]);
    }

    #[Route('/Projet/Ajout', name: 'ajout_projet', methods: ['GET', 'POST'])]
    public function add(
        Request $request,
        EntityManagerInterface $entityManager,
        UserRepository $userRepository
    ): Response {
        // Création d'un nouveau projet
        $projet = new Projet();
        
        // Création du formulaire lié à l'entité Projet
        $form = $this->createForm(ProjetType::class, $projet);
        $form->handleRequest($request);
    
        // Si le formulaire est soumis et valide
        if ($form->isSubmitted() && $form->isValid()) {
            // Calcul de la date de fin basée sur la date de début et la durée
            $dateDebut = $projet->getDateDebut();
            $duree = $projet->getDuree();
    
            if ($dateDebut && $duree) {
                $dateFin = clone $dateDebut;
                $dateFin->modify("+$duree days");
                $projet->setDateFin($dateFin);
            }
    
            // Vérification que la date de début n'est pas supérieure à la date de fin
            if ($projet->getDateDebut() > $projet->getDateFin()) {
                $this->addFlash('error', 'La date de début ne peut pas être supérieure à la date de fin.');
            } else {
                // Récupération de l'utilisateur connecté ou d'un utilisateur système par défaut
                $user = $this->getUser();
                if (!$user) {
                    $user = $entityManager->getRepository(User::class)->findOneBy(['email' => 'system@example.com']);
                }
    
                if (!$user) {
                    $this->addFlash('error', 'Aucun utilisateur trouvé pour enregistrer l\'historique d\'ajout.');
                    return $this->redirectToRoute('projet_list');
                }

                // Sauvegarde du projet dans la base de données
                $entityManager->persist($projet);
    
                // Enregistrement de l'action dans l'historique
                $historique = new Historique();
                $historique->setProjet($projet);
                $historique->setAction('Ajout');
                $historique->setDateAction(new \DateTimeImmutable());
                $historique->setUser($user);
                $entityManager->persist($historique);

                // Création des notifications pour les admins (ROLE_ADMIN)
                $admins = $userRepository->findByRole('ROLE_ADMIN');
                foreach ($admins as $admin) {
                    $notification = new Notification();
                    $notification->setMessage(sprintf('Nouveau projet ajouté : %s', $projet->getNomP()));
                    $notification->setDate(new \DateTimeImmutable());
                    $notification->setIsRead(false);
                    $notification->setUser($admin);
                    $notification->setAuteur($user);
                    $entityManager->persist($notification);
                }
    
                // Sauvegarde des changements dans la base de données
                $entityManager->flush();
    
                // Message de confirmation après l'ajout du projet
                $this->addFlash('success', 'Projet ajouté avec succès.');
    
                // Redirection vers la liste des projets
                return $this->redirectToRoute('projet_list');
            }
        }
    
        // Affichage du formulaire d'ajout du projet
        return $this->render('projet/AjoutProjet.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    
    #[Route('/Projet/Modifier/{id}', name: 'modifier_projet', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Projet $projet,
        EntityManagerInterface $entityManager,
        UserRepository $userRepository
    ): Response {
        // Stocker l'ancien statut pour comparaison
        $oldStatut = $projet->getStatut() ? $projet->getStatut()->getLibelleS() : null;

        $form = $this->createForm(ProjetType::class, $projet);
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            $dateDebut = $projet->getDateDebut();
            $duree = $projet->getDuree();
    
            if ($dateDebut && $duree) {
                $dateFin = clone $dateDebut;
                $dateFin->modify("+$duree days");
                $projet->setDateFin($dateFin);
            }
    
            if ($projet->getDateDebut() > $projet->getDateFin()) {
                $this->addFlash('error', 'La date de début ne peut pas être supérieure à la date de fin.');
            } else {
                // Assurez-vous que l'utilisateur est récupéré correctement
                $user = $this->getUser();
                if (!$user) {
                    $user = $entityManager->getRepository(User::class)->findOneBy(['email' => 'system@example.com']);
                }
    
                if ($user) {
                    // Enregistrement de l'action dans l'historique
                    $historique = new Historique();
                    $historique->setProjet($projet);
                    $historique->setAction('Modification');
                    $historique->setDateAction(new \DateTimeImmutable());
                    $historique->setUser($user);
                    $entityManager->persist($historique);

                    // Vérifier si le statut a changé à "Terminé"
                    $newStatut = $projet->getStatut() ? $projet->getStatut()->getLibelleS() : null;
                    if ($newStatut === 'Terminé' && $oldStatut !== 'Terminé') {
                        $admins = $userRepository->findByRole('ROLE_ADMIN');
                        foreach ($admins as $admin) {
                            $notification = new Notification();
                            $notification->setMessage(sprintf('Le projet %s est maintenant terminé.', $projet->getNomP()));
                            $notification->setDate(new \DateTimeImmutable());
                            $notification->setIsRead(false);
                            $notification->setUser($admin);
                            $notification->setAuteur($user);
                            $entityManager->persist($notification);
                        }
                    }
    
                    $entityManager->flush();
    
                    $this->addFlash('success', 'Projet modifié avec succès.');
                    return $this->redirectToRoute('projet_list');
                } else {
                    $this->addFlash('error', 'Aucun utilisateur trouvé pour enregistrer l\'historique.');
                }
            }
        }
    
        return $this->render('projet/ModifierProjet.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/projet/voir/{id}', name: 'projet_voir')]
    public function view(int $id, ProjetRepository $projetRepository): Response
    {
        $projet = $projetRepository->findWithTaches($id);
        
        if (!$projet) {
            throw $this->createNotFoundException('Projet introuvable');
        }

        return $this->render('projet/VoirProjet.html.twig', [
            'projet' => $projet,
            'taches' => $projet->getTaches()
        ]);
    }
    
    #[Route('/Projet/Supprimer/{id}', name: 'projet_delete', methods: ['POST'])]
    public function delete(Request $request, Projet $projet, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $projet->getId(), $request->request->get('_token'))) {
            // Enregistrer l'action de suppression dans l'historique
            $historique = new Historique();
            $historique->setProjet($projet);
            $historique->setAction('Suppression');
            $historique->setDateAction(new \DateTimeImmutable());
            $user = $this->getUser();
            if (!$user) {
                $user = $entityManager->getRepository(User::class)->findOneBy(['email' => 'system@example.com']);
            }
            $historique->setUser($user);
            
            // Persister l'historique
            $entityManager->persist($historique);
            
            // Supprimer physiquement le projet
            $entityManager->remove($projet);
            
            // Appliquer les changements dans la base de données
            $entityManager->flush();

            $this->addFlash('success', 'Projet supprimé avec succès.');
            
            // Rediriger vers la liste des projets
            return $this->redirectToRoute('projet_list');
        }

        // Si le token CSRF n'est pas valide
        $this->addFlash('error', 'Erreur lors de la suppression du projet.');
        return $this->redirectToRoute('projet_list');
    }

    #[Route('/Projet/Restauration/{id}', name: 'projet_restore', methods: ['POST'])]
    public function restore(Projet $projet, EntityManagerInterface $entityManager): Response
    {
        // Vérifier si le projet est marqué comme supprimé
        if ($projet->getIsDeleted()) {
            // Restaurer le projet (mettre isDeleted à false)
            $projet->setIsDeleted(false);
    
            // Enregistrer l'action de restauration dans l'historique
            $historique = new Historique();
            $historique->setProjet($projet);
            $historique->setAction('Restauration');
            $historique->setDateAction(new \DateTimeImmutable());
            $user = $this->getUser();
            if (!$user) {
                $user = $entityManager->getRepository(User::class)->findOneBy(['email' => 'system@example.com']);
            }
            $historique->setUser($user);
    
            $entityManager->persist($historique);
            $entityManager->persist($projet);
            $entityManager->flush();
    
            $this->addFlash('success', 'Projet restauré avec succès.');
        } else {
            $this->addFlash('error', 'Le projet n\'est pas marqué comme supprimé.');
        }
    
        return $this->redirectToRoute('projet_list');
    }
        
    #[Route('/Projet/pdf', name: 'projet_pdf')]
    public function printProjectsPdf(ProjetRepository $projetRepository): Response
    {
        $projects = $projetRepository->findAll();

        $html = $this->renderView('projet/pdf_list.html.twig', [
            'projects' => $projects,
        ]);

        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return new Response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="projects.pdf"',
        ]);
    }

    #[Route('/Projet/Historique/{id}', name: 'projet_historique')]
    public function historique(HistoriqueRepository $historiqueRepository, Projet $projet): Response
    {
        $historiques = $historiqueRepository->findBy(['projet' => $projet], ['dateAction' => 'DESC']);

        return $this->render('historique/projet.html.twig', [
            'projet' => $projet,
            'historiques' => $historiques,
        ]);
    }

    #[Route('/Projet/PdfDetail/{id}', name: 'projet_pdf_detail')]
    public function printProjectDetailsPDF(int $id, ProjetRepository $projetRepository): Response
    {
        $projet = $projetRepository->findWithTaches($id);

        if (!$projet) {
            throw $this->createNotFoundException('Projet introuvable');
        }

        $html = $this->renderView('projet/pdf_project_details.html.twig', [
            'projet' => $projet,
            'taches' => $projet->getTaches(),
        ]);

        $options = new Options();
        $options->set('defaultFont', 'Helvetica');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = sprintf('projet_%s_%s.pdf', $projet->getId(), str_replace([' ', '/'], '_', strtolower($projet->getNomP())));
        return new Response(
            $dompdf->output(),
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => sprintf('attachment; filename="%s"', $filename),
            ]
        );
    }
}