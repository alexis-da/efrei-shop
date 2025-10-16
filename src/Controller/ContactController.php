<?php

namespace App\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class ContactController extends AbstractController
{
    #[Route ('/contact', name:'contact')]
    public function renderCartPage(Request $request) {
        $message = null;
        if ($request->isMethod('POST')) {
            $message = "notre équipe a bien reçu le message, elle reviendra vers vous";
        }
        return $this->render("contact.html.twig", [
            'message' => $message,
        ]);
    }
}