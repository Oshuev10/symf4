<?php

namespace App\Controller;

use App\Repository\WarehouseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WarehouseController extends AbstractController
{
    #[Route('/warehouses', name: 'warehouse_index', methods: ['GET'])]
    public function index(WarehouseRepository $warehouses): Response
    {
        return $this->render('warehouse/index.html.twig', [
            'rows' => $warehouses->findWithProductCount(),
        ]);
    }
}