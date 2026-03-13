<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ConseillerController extends AbstractController
{
    #[Route('/conseillers', name: 'conseillers')]
      public function index(): Response
     {
     return $this->render('conseiller/index.html.twig');
     }

     #[Route('/conseillers/{id}', name: 'conseiller_detail')]
     public function show($id): Response
     {
     return $this->render('conseiller/show.html.twig');
     }
}
