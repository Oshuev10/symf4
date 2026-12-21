<?php

namespace App\Command;

use App\Entity\Product;
use App\Entity\Warehouse;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:warehouse:seed', description: 'Создаёт склады и товары для проверки')]
final class SeedWarehouseCommand extends Command
{
    public function __construct(private EntityManagerInterface $em)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $north = new Warehouse('Склад «Север»', 'Москва, ул. Складская, 1');
        $south = new Warehouse('Склад «Юг»', 'Краснодар, ул. Промышленная, 12');
        $west = new Warehouse('Склад «Запад»', 'Санкт-Петербург, ул. Логистическая, 5');

        foreach ([$north, $south, $west] as $warehouse) {
            $this->em->persist($warehouse);
        }

        $items = [
            [$north, 'Ноутбук', 'Ультрабук 14 дюймов', '89990.00', '1.400'],
            [$north, 'Монитор', '27 дюймов, IPS', '24500.00', '4.200'],
            [$south, 'Клавиатура', 'Механическая, русская раскладка', '4500.00', '0.900'],
            [$south, 'Мышь', 'Беспроводная', '1500.00', '0.100'],
            [$south, 'Принтер', 'Лазерный, ч/б', '12900.00', '6.500'],
        ];

        foreach ($items as [$warehouse, $name, $description, $price, $weight]) {
            $product = new Product($name, $price, $weight);
            $product->setDescription($description);
            $product->setWarehouse($warehouse);
            $this->em->persist($product);
        }

        $this->em->flush();

        $output->writeln('Склады и товары добавлены. «Запад» оставлен пустым.');

        return Command::SUCCESS;
    }
}