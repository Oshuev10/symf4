<?php

namespace App\Controller;

use App\Entity\Product;
use App\Form\ProductType;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    #[Route('/products', name: 'product_index', methods: ['GET'])]
    public function index(ProductRepository $products): Response
    {
        return $this->render('product/index.html.twig', [
            'products' => $products->findAllWithWarehouse(),
        ]);
    }

    #[Route('/products/new', name: 'product_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $em->persist($product);
                $em->flush();

                $this->addFlash('success', sprintf(
                    'Товар «%s» добавлен на склад «%s».',
                    $product->getName(),
                    $product->getWarehouse()->getName(),
                ));

                return $this->redirectToRoute('product_index');
            }

            $this->addFlash('error', 'Проверьте поля формы: часть данных заполнена неверно.');
        }

        return $this->render('product/new.html.twig', ['form' => $form]);
    }
}