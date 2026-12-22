<?php

namespace App\DataFixtures;

use App\Entity\Movie;
use App\Entity\Screening;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class ScreeningFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [
            MovieFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $data = [
            [
                'date' => '27/12/2026',
                'startTime' => '12:00:00',
                'room' => 'Eldorado',
                'places' => 50,
                'movie' => 'Top Gun'
            ],
            [
                'date' => '27/12/2026',
                'startTime' => '15:00:00',
                'room' => 'Eldorado',
                'places' => 50,
                'movie' => 'Seven'
            ],
            [
                'date' => '27/12/2026',
                'startTime' => '12:00:00',
                'room' => 'Empire',
                'places' => 100,
                'movie' => 'GI Jane'
            ],
        ];
        
        foreach($data as $row) {
            $screening = new Screening();
            $screening->setDate(\DateTimeImmutable::createFromFormat('d/m/Y', $row['date']));
            $screening->setStartTime(\DateTimeImmutable::createFromFormat('H:i:s', $row['startTime']));
            $screening->setRoom($row['room']);
            $screening->setPlaces($row['places']);

            $movie = $manager->getRepository(Movie::class)
                ->findOneBy(['title' => $row['movie']]);

            if (!$movie) {
                throw new \RuntimeException(
                    'Film introuvable : ' . $row['movie']
                );
            }

            $screening->setMovie($movie);

            $manager->persist($screening);
        }
        

        $manager->flush();
    }
}
