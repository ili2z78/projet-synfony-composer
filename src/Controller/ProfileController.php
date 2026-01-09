<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[Route('/profile')]
#[IsGranted('ROLE_USER')]
class ProfileController extends AbstractController
{
    #[Route('', name: 'profile_show')]

    public function show(): Response
    {
        $user = $this->getUser();
        return $this->render('profile/show.html.twig', ['user' => $user]);
    }

    #[Route('/edit', name: 'profile_edit')]
    public function edit(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $user = $this->getUser();

        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $password = $request->request->get('password');

            if ($email) $user->setEmail($email);
            if ($password) $user->setPassword($hasher->hashPassword($user, $password));

            $em->flush();
            return $this->redirectToRoute('profile_show');
        }

        return $this->render('profile/edit.html.twig', ['user' => $user]);
    }

    #[Route('/delete', name: 'profile_delete')]
    public function delete(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $em->remove($user);
        $em->flush();

        return $this->redirectToRoute('app_home');
    }
}
