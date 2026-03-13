<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EtablissementController extends AbstractController
{
   #[Route('/etablissements', name: 'etablissements')]
      public function index(): Response
     {
     return $this->render('etablissement/index.html.twig');
      }

     #[Route('/etablissements/{id}', name: 'etablissement_detail')]
       public function show($id): Response
      {
     return $this->render('etablissement/show.html.twig');
     }
}
