<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/settings')]
final class SettingsController extends AbstractController
{
    #[Route('', name: 'app_settings', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('settings/index.html.twig');
    }

    #[Route('/edit', name: 'app_settings_edit', methods: ['GET', 'POST'])]
    public function edit(): Response
    {
        return $this->render('settings/edit.html.twig');
    }

    #[Route('/privacy', name: 'app_settings_privacy', methods: ['GET'])]
    public function privacy(): Response
    {
        return $this->render('settings/privacy.html.twig');
    }

    #[Route('/contact', name: 'app_settings_contact', methods: ['GET'])]
    public function contact(): Response
    {
        return $this->render('settings/contact.html.twig');
    }
}