<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Product;
use App\Form\ItemType;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ItemController extends AbstractController
{
    #[Route('/items', name: 'app_item_index')]
    public function index(EntityManagerInterface $em, SerializerInterface $serializer): Response
    {
        $products = $em->getRepository(Product::class)->findAll();

        return $this->render('item/index.html.twig', [
            'controller_name' => 'ItemController', 'products' => $products,
        ]);
    }

    #[Route('/items/{id<\d+>}', name: 'app_item_show', methods: ['GET'])]
    public function show(Product $product): Response
    {
        return $this->render('item/show.html.twig', [
            'product' => $product,
        ]);
    }


    #[Route('/items/create', name: 'app_item_create')]
    public function create(Request $request, EntityManagerInterface $manager): Response
    {
        $product = new Product;
       $form = $this->createForm(ItemType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $manager->persist($product);
            $manager->flush();

            $this->addFlash('notice', 'Item created successfully.');

            return $this->redirectToRoute('app_item_show', ['id' => $product->getId()]);
        }

        return $this->render('item/create.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/items/{id<\d+>}/edit', name: 'app_item_edit')]
    public function edit(Request $request, Product $product, EntityManagerInterface $manager): Response
    {
        $form = $this->createForm(ItemType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $manager->persist($product);
            $manager->flush();

            $this->addFlash('notice', 'Item updated successfully.');

            return $this->redirectToRoute('app_item_show', ['id' => $product->getId()]);
        }
        return $this->render('item/edit.html.twig', [
            'form' => $form,
            'product' => $product,
        ]);
    }

    #[Route('/items/{id<\d+>}/delete', name: 'app_item_delete')]
    public function delete(Request $request, EntityManagerInterface $manager, Product $product): Response
    {
        if ($request->isMethod('POST')) {
            $manager->remove($product);
            $manager->flush();
            $this->addFlash('notice', 'Product deleted successfully.');
            return $this->redirectToRoute('app_item_index');
        }

       return $this->render('item/delete.html.twig', [
            'id' => $product->getId(),
        ]);
    }
}
