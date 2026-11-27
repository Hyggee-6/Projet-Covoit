<?php
declare(strict_types=1);

namespace App\Controller;

class ApiDocumentationController extends AppController
{
    public function index(): void
    {
        $this->setResponse($this->getResponse()->withHeader('Cache-Control', 'private, no-store'));
    }
}
