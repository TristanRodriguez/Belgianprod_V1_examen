<?php

namespace App\DataFixtures;

use App\Entity\Actor;
use App\Entity\Category;
use App\Entity\Movie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class MovieFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [
            ActorFixtures::class,
            CategoryFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $data = [
            [
                'title' => 'Top Gun',
                'description' => 'Top Gun (1986) suit le lieutenant Pete « Maverick » Mitchell (Tom Cruise), un pilote de chasse audacieux de l\'US Navy, et son navigateur Nick « Goose » Bradshaw (Anthony Edwards) envoyés à l\'école d\'élite de combat aérien de Miramar, à San Diego',
                'category' => 'Action',
                'actors' => ['Tom Cruise', 'Nicole Kidman']
            ],
            [
                'title' => 'Seven',
                'description' => 'Seven (Se7en), réalisé par David Fincher, suit deux inspecteurs de police dans une ville pluvieuse et oppressante qui traquent un tueur en série mettant en scène ses crimes selon les sept péchés capitaux.',
                'category' => 'Thriller',
                'actors' => ['Brad Pitt'],
            ],
            [
                'title' => 'GI Jane',
                'description' => 'À armes égales (G.I. Jane) (1997), réalisé par Ridley Scott, suit le lieutenant Jordan O\'Neil (Demi Moore), première femme sélectionnée à titre expérimental pour intégrer l\'entraînement des Navy SEALs sous la pression politique de la sénatrice Lillian DeHaven (Anne Bancroft)',
                'category' => 'Action',
                'actors' => ['Demi Moore'],
            ],
            [
                'title' => 'Sixième sens',
                'description' => 'Sixième Sens (The Sixth Sense), réalisé par M. Night Shyamalan (1 h 47, avec Bruce Willis, Haley Joel Osment et Toni Collette), suit un pédopsychiatre hanté par un échec passé qui tente d\'aider un jeune garçon persuadé de voir des morts.',
                'category' => 'Horreur',
                'actors' => ['Bruce Willis'],
            ],
            [
                'title' => 'Jour de tonnerre',
                'description' => 'Jours de tonnerre (Days of Thunder, 1990), réalisé par Tony Scott, suit l\'ascension fulgurante et chaotique de Cole Trickle (Tom Cruise), un jeune pilote tête brûlée qui débarque dans l\'univers de la NASCAR.',
                'category' => 'Aventure',
                'actors' => ['Tom Cruise', 'Nicole Kidman'],
            ],
        ];

        foreach($data as $row) {
            $movie = new Movie();
            $movie->setTitle($row['title']);
            $movie->setDescription($row['description']);
            $category = $manager->getRepository(Category::class)
                ->findOneBy(['name' => $row['category']]);

            if (!$category) {
                throw new \RuntimeException('Catégorie introuvable : '.$row['category']);
            }
            
            $movie->setCategory($category);

            foreach ($row['actors'] as $actorName) {

                [$firstname, $lastname] = explode(' ', $actorName, 2);

                $actor = $manager->getRepository(Actor::class)
                    ->findOneBy([
                        'firstname' => $firstname,
                        'lastname' => $lastname
                    ]);

                if ($actor) {
                    $movie->addActor($actor);
                }
            }
            
            $manager->persist($movie);
        }

        $manager->flush();
    }
}
