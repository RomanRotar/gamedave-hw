<?php

namespace App\Controller;

use App\Entity\Player;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/admin/player")
 */
class PlayerController extends AbstractController
{
    /**
     * @Route("/", name="player_list")
     */
    public function list(EntityManagerInterface $em): Response
    {
        $players = $em->getRepository(Player::class)->findAll();
        return $this->render('admin/player/list.html.twig', ['players' => $players]);
    }

    /**
     * @Route("/new", name="player_new")
     */
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $nickname = $request->request->get('nickname');
            $level = (int)$request->request->get('level');

            $player = new Player();
            $player->setNickname($nickname);
            $player->setLevel($level);

            $em->persist($player);
            $em->flush();

            return $this->redirectToRoute('player_list');
        }
        return $this->render('admin/player/new.html.twig');
    }

    /**
     * @Route("/edit/{id}", name="player_edit")
     */
    public function edit(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $player = $em->getRepository(Player::class)->find($id);
        if (!$player) {
            throw $this->createNotFoundException('Player not found');
        }

        if ($request->isMethod('POST')) {
            $player->setNickname($request->request->get('nickname'));
            $player->setLevel((int)$request->request->get('level'));
            $em->flush();
            return $this->redirectToRoute('player_list');
        }
        return $this->render('admin/player/edit.html.twig', ['player' => $player]);
    }

    /**
     * @Route("/delete/{id}", name="player_delete")
     */
    public function delete(int $id, EntityManagerInterface $em): Response
    {
        $player = $em->getRepository(Player::class)->find($id);
        if ($player) {
            $em->remove($player);
            $em->flush();
        }
        return $this->redirectToRoute('player_list');
    }
}