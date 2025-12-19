<?php

namespace App\Controller;

use App\Entity\Item;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/admin/item")
 */
class ItemController extends AbstractController
{
    /**
     * @Route("/", name="item_list")
     */
    public function list(EntityManagerInterface $em): Response
    {
        $items = $em->getRepository(Item::class)->findAll();
        return $this->render('admin/item/list.html.twig', ['items' => $items]);
    }

    /**
     * @Route("/new", name="item_new")
     */
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $name = $request->request->get('name');
            $rarity = $request->request->get('rarity');
            $price = (float)$request->request->get('price');

            $item = new Item();
            $item->setName($name);
            $item->setRarity($rarity);
            $item->setPrice($price);

            $em->persist($item);
            $em->flush();

            return $this->redirectToRoute('item_list');
        }
        return $this->render('admin/item/new.html.twig');
    }

    /**
     * @Route("/edit/{id}", name="item_edit")
     */
    public function edit(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $item = $em->getRepository(Item::class)->find($id);
        if (!$item) {
            throw $this->createNotFoundException('Item not found');
        }

        if ($request->isMethod('POST')) {
            $item->setName($request->request->get('name'));
            $item->setRarity($request->request->get('rarity'));
            $item->setPrice((float)$request->request->get('price'));
            $em->flush();
            return $this->redirectToRoute('item_list');
        }
        return $this->render('admin/item/edit.html.twig', ['item' => $item]);
    }

    /**
     * @Route("/delete/{id}", name="item_delete")
     */
    public function delete(int $id, EntityManagerInterface $em): Response
    {
        $item = $em->getRepository(Item::class)->find($id);
        if ($item) {
            $em->remove($item);
            $em->flush();
        }
        return $this->redirectToRoute('item_list');
    }
}