<?php

namespace App\DataFixtures;

use App\Entity\Avis;
use App\Entity\Category;
use App\Entity\Level;
use App\Entity\Player;
use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherFactoryInterface;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
       $admin = new User();
       $admin->setRoles(['ROLE_ADMIN']);
       $admin->setEmail('admin@.com');
       //$admin->setPassword($this->passwordHasherFactory->getPasswordHasher(User::class)->hash('admin'));

        $manager->flush();
    }
}
