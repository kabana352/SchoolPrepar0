<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EventController extends AbstractController
{
   #[Route('/events', name: 'événements')]
public function index(): Response
{
    return $this->render('event/index.html.twig');
}

#[Route('/events/{id}', name: 'event_detail')]
public function show($id): Response
{
    return $this->render('event/show.html.twig');
}
}
