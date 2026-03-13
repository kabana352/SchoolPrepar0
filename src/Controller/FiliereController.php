<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FiliereController extends AbstractController
{
   #[Route('/filieres', name: 'filieres')]
   public function index(): Response
   {
    return $this->render('filiere/index.html.twig');
  }
  #[Route('/filieres/{id}', name: 'filiere_detail')]
    public function show($id): Response
  {
    return $this->render('filiere/show.html.twig');
}
}