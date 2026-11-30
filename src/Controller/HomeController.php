<?php

namespace App\Controller;

use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        return new Response('<h1>cloudploy-matrix-symfony-db</h1>');
    }

    #[Route('/health', name: 'health')]
    public function health(): Response
    {
        return new Response('ok', 200, ['Content-Type' => 'text/plain']);
    }

    #[Route('/db', name: 'db')]
    public function db(Connection $db): Response
    {
        $db->executeStatement('INSERT INTO visit (at) VALUES (now())');
        $count = $db->fetchOne('SELECT count(*) FROM visit');

        return new Response("visits={$count} engine=postgres", 200, ['Content-Type' => 'text/plain']);
    }
}
