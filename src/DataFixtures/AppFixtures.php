<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Product;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $product = new Product();
        $product->setName('Test Product');
        $product->setUnit('pcs');
        $product->setPiece(1);
        $product->setDescription('This is a test product.');
        $manager->persist($product);

        $product = new Product();
        $product->setName('Test Product 2');
        $product->setUnit('ton');
        $product->setPiece(5);
        $product->setDescription('This is another test product.');
        $manager->persist($product);

        $manager->flush();
    }
}
