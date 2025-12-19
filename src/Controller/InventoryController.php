<?php

namespace App\Controller;

use App\Entity\Inventory;
use App\Entity\Player;
use App\Entity\Item;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/admin/inventory")
 */
class InventoryController extends AbstractController
{
    /**
     * @Route("/", name="inventory_list")
     */
    public function list(EntityManagerInterface $em): Response
    {
        $inventories = $em->getRepository(Inventory::class)->findAll();
        return $this->render('admin/inventory/list.html.twig', [
            'inventories' => $inventories
        ]);
    }

    /**
     * @Route("/add", name="inventory_add")
     */
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $playerId = (int)$request->request->get('player_id');
            $itemId = (int)$request->request->get('item_id');
            $quantity = (int)$request->request->get('quantity');

            $player = $em->getRepository(Player::class)->find($playerId);
            $item = $em->getRepository(Item::class)->find($itemId);

            if ($player && $item && $quantity > 0) {
             
                $existing = $em->getRepository(Inventory::class)->findOneBy([
                    'player' => $player,
                    'item' => $item,
                ]);
                if ($existing) {
              
                    $existing->setQuantity($existing->getQuantity() + $quantity);
                } else {
                    $inventory = new Inventory();
                    $inventory->setPlayer($player);
                    $inventory->setItem($item);
                    $inventory->setQuantity($quantity);
                    $em->persist($inventory);
                }
                $em->flush();
                return $this->redirectToRoute('inventory_list');
            }
        }


        $players = $em->getRepository(Player::class)->findAll();
        $items = $em->getRepository(Item::class)->findAll();

        return $this->render('admin/inventory/add.html.twig', [
            'players' => $players,
            'items' => $items,
        ]);
    }

    /**
     * @Route("/remove/{playerId}/{itemId}", name="inventory_remove")
     */
    public function remove(int $playerId, int $itemId, EntityManagerInterface $em): Response
    {
        $player = $em->getRepository(Player::class)->find($playerId);
        $item = $em->getRepository(Item::class)->find($itemId);

        if ($player && $item) {
            $record = $em->getRepository(Inventory::class)->findOneBy([
                'player' => $player,
                'item' => $item,
            ]);
            if ($record) {
                $em->remove($record);
                $em->flush();
            }
        }
        return $this->redirectToRoute('inventory_list');
    }
}