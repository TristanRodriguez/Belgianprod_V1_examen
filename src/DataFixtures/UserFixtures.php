<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {

        $data = [
            [
                'email' => 'tristan@r.com',
                'password' => 'epfc',
                'roles' => ['ROLE_ADMIN']
            ],
            [
                'email' => 'jhon@d.com',
                'password' => 'epfc',
                'roles' => ['ROLE_USER']
            ],
            [
                'email' => 'francois@p.com',
                'password' => 'epfc',
                'roles' => ['ROLE_USER']
            ],
        ];

        foreach($data as $row) {
            $user = new User();
            $user->setEmail($row['email']);
            
            $hashedPassword = $this->passwordHasher->hashPassword($user, $row['password']);
            $user->setPassword($hashedPassword);
            $user->setRoles($row['roles']);

            $manager->persist($user);
        }

        $manager->flush();
    }
}
