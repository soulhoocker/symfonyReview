<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class productController extends AbstractController
{
    #[Route('/product')]
    public function index(): Response
    {
        return $this->render('product/index.html.twig');
    }
    #[Route('/products', name: 'list_produit')]

    public function list_produit(): Response
    {
        $products = [
            [
                'id' => 1,
                'name' => 'Dell XPS 15',
                'price' => 2200,
                'brand' => 'Dell',
                'image' => '/images/dell-xps15.jpg'
            ],
            [
                'id' => 2,
                'name' => 'MacBook Pro M3',
                'price' => 3200,
                'brand' => 'Apple',
                'image' => '/images/macbook-pro-m3.jpg'
            ],
            [
                'id' => 3,
                'name' => 'HP Spectre x360',
                'price' => 1800,
                'brand' => 'HP',
                'image' => '/images/hp-spectre.jpg'
            ],
        ];



        return $this->render('product/product.html.twig', [
            'products' => $products
        ]);

    }

    #[Route('/product/{id}', name: 'show_product')]
    public function showProduct(int $id): Response
    {
        $products = [
            ['id' => 1, 'name' => 'Dell XPS 15', 'price' => 2200, 'brand' => 'Dell', 'image' => '/images/dell-xps15.jpg'],
            ['id' => 2, 'name' => 'MacBook Pro M3', 'price' => 3200, 'brand' => 'Apple', 'image' => '/images/macbook-pro-m3.jpg'],
            ['id' => 3, 'name' => 'HP Spectre x360', 'price' => 1800, 'brand' => 'HP', 'image' => '/images/hp-spectre.jpg'],
        ];

        $product = null;
        foreach ($products as $p) {
            if ($p['id'] === $id) {
                $product = $p;
                break;
            }
        }

        if (!$product) {
            throw $this->createNotFoundException("Product not found");
        }

        return $this->render('product/show.html.twig', [
            'product' => $product
        ]);
    }


}
