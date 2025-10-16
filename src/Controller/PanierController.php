<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class PanierController extends AbstractController
{
    #[Route ('/add-cart', name:'add_cart')]
    public function renderCartPage(ProductRepository $productRepository, Request $request) {
        $products = $productRepository->findAll();
        $message = null;
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
//            dump(strlen($email));die;
            if (strlen($email) < 5) {
                $error_message = "Email trop court (min 5 caractères)";
              return  $this->render("addCart.html.twig", [
                    'error_message' => $error_message,
                    'message' => $message,
                    'products' => $products
                ]);
            }
            $message = "votre panier est validé";
        }
        return $this->render("addCart.html.twig", [
            'error_message' => $message,
            'message' => $message,
            'products' => $products
        ]);
    }
}