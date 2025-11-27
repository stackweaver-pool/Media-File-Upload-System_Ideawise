<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class OptionsController
{
    #[Route('/api/{path}', name: 'api_preflight', methods: ['OPTIONS'], requirements: ['path' => '.*'])]
    public function preflight(): Response
    {
        return new Response('', 204);
    }
}
