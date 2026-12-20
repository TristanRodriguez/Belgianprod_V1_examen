<?php

namespace App\DataFixtures;

use App\Entity\Actor;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ActorFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $data = [
            [
                'firstname' => 'Tom',
                'lastname' => 'Cruise',
                'birthdate' => '03/07/1962',
                'gender' => 'M'
            ],
            [
                'firstname' => 'Nicole',
                'lastname' => 'Kidman',
                'birthdate' => '20/06/1967',
                'gender' => 'F'
            ],
            [
                'firstname' => 'Brad',
                'lastname' => 'Pitt',
                'birthdate' => '18/12/1963',
                'gender' => 'M'
            ],
            [
                'firstname' => 'Demi',
                'lastname' => 'Moore',
                'birthdate' => '11/11/1962',
                'gender' => 'F'
            ],
            [
                'firstname' => 'Bruce',
                'lastname' => 'Willis',
                'birthdate' => '19/03/1955',
                'gender' => 'M'
            ],
        ];

        foreach($data as $row) {
            $actor = new Actor();
            $actor->setFirstname($row['firstname']);
            $actor->setLastname($row['lastname']);
            $actor->setBirthdate(\DateTime::createFromFormat('d/m/Y', $row['birthdate']));
            $actor->setGender($row['gender']);

            $manager->persist($actor);
        }

        $manager->flush();
    }
}
