<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    #[Route('/products', name: 'list_products')]
    public function renderListProductPage(ProductRepository $productRepository)
    {
        $products = $productRepository->findAll();
        return $this->render("listProducts.html.twig", [
            'products' => $products
        ]);
    }

    #[Route('/products/{id}', name: 'single_product')]

    public function renderSingleProductPage($id, ProductRepository $productRepository) {

        $product = $productRepository->find($id);

        return $this->render("singleProduct.html.twig", [
            'product' => $product
        ]);
    }

    #[Route('/create-product', name: 'create_product')]
    public function renderCreateProductePage(Request $request, EntityManagerInterface $entityManager, ProductRepository $productRepository)
    {

        $title = null;
        $message = null;

        if ($request->isMethod('POST')) {
            $title = $request->request->get('title');
            $description = $request->request->get('description');
            $price = $request->request->get("price");
            $promotional_price = $request->request->get("promotional_price");
            $image = $request->request->get("image");


            $product = new Product();
            if (strlen($title) < 5) {
                $message = "Titre trop court (min 5 caractères)";
                return $this->render("createProduct.html.twig", [
                    'message' => $message,
                    'title' => $title
                ]);
            } else if (strlen($description) < 5) {
                $message = "description trop courte (min 5 caractères)";
                return $this->render("createProduct.html.twig", [
                    'message' => $message,
                    'title' => $title
                ]);
            } else if ((int)$price < 0) {
                $message = "Le prix doit être supérieur à 0";
                return $this->render("createProduct.html.twig", [
                    'message' => $message,
                    'title' => $title
                ]);
            } else if ((int) $promotional_price < 0) {
                $message = "Le prix doit être supérieur à 0";
                return $this->render("createProduct.html.twig", [
                    'message' => $message,
                    'title' => $title
                ]);


            }
            $product->setTitle($title);
            $product->setDescription($description);
            $product->setPrice((int)$price);
            $product->setPromotionalPrice((int)$promotional_price);
            $product->setImage($image);

            $entityManager->persist($product);
            $entityManager->flush();
        }
        return $this->render("createProduct.html.twig", [
            'title' => $title,
            'message' => $message
        ]);

    }

    #[Route('/products/delete/{id}', name: 'delete_product')]
    public function renderDeleteProduct($id, Request $request, ProductRepository $productRepository, EntityManagerInterface $entityManager) {
        $product = $productRepository->find($id);

        $entityManager->remove($product);
        $entityManager->flush();

        return $this->redirectToRoute("list_products");
    }

    #[Route('/products/update/{id}', name: 'update_product')]
    public function renderUpdateProduct($id, Request $request, EntityManagerInterface $entityManager, ProductRepository $productRepository) {

        $title = null;
        $product = $productRepository->find($id);

        if($request->isMethod('POST')){
            $title = $request->request->get('title');
            $description = $request->request->get('description');
            $price = $request->request->get("price");
            $promotional_price = $request->request->get("promotional_price");
            $image = $request->request->get("image");

            if (strlen($title) < 5) {
                $message = "Titre trop court (min 5 caractères)";
                $this->render("createProduct.html.twig", [
                    'message' => $message,
                    'title' => $title
                ]);
            } else if (strlen($description) < 5) {
                $message = "description trop courte (min 5 caractères)";
                $this->render("createProduct.html.twig", [
                    'message' => $message,
                    'title' => $title
                ]);
            } else if ((int)$price < 0) {
                $message = "Le prix doit être supérieur à 0";
                $this->render("createProduct.html.twig", [
                    'message' => $message,
                    'title' => $title
                ]);
            } else if ((int) $promotional_price < 0) {
                $message = "Le prix doit être supérieur à 0";
                $this->render("createProduct.html.twig", [
                    'message' => $message,
                    'title' => $title
                ]);
            }

            $product->setTitle($title);
            $product->setDescription($description);
            $product->setPrice((int)$price);
            $product->setPromotionalPrice((int)$promotional_price);
            $product->setImage($image);

            $entityManager->persist($product);
            $entityManager->flush();
            return $this->redirectToRoute("list_products");
        }

        return $this->render("updateProduct.html.twig",[
            'product' => $product]);
    }
}
