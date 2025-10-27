<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TypeRessourceController extends AbstractController
{
    #[Route('/type/ressource', name: 'app_type_ressource')]
    public function index(): Response
    {
        return $this->render('type_ressource/index.html.twig', [
            'controller_name' => 'TypeRessourceController',
        ]);
    }
}
