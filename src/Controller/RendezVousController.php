<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RendezVousController extends AbstractController
{
    #[Route('/rendezvous', name: 'rendezvous')]
     public function index(): Response
     {
     return $this->render('rendezvous/index.html.twig');
      }

     #[Route('/rendezvous/reserver', name: 'rendezvous_create')]
     public function create(): Response
     {
        return $this->render('rendezvous/create.html.twig');
    }
}
