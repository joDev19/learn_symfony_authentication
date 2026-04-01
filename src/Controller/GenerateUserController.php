<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class GenerateUserController extends AbstractController
{
    #[Route('/generate/user', name: 'app_generate_user')]
    public function index(UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $em): Response
    {
        $user = new User();
        $plaintextPassword = "password";
        $hashedPassword = $passwordHasher->hashPassword(
            $user,
            $plaintextPassword
        );
        $user->setEmail("test@gmail.com")->setUsername('test test')->setPassword($hashedPassword);
        $em->persist($user);
        $em->flush();
        return new Response("Ok");
    }
}
