<?php

namespace App\DataFixtures;


use App\Entity\Book;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class BookFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $books =
        [
            [
                'title' => 'Le Petit Prince',
                'author' => 'Antoine de Saint-Exupéry',
                'publishedAt'=> new \DateTime('1943-04-06'),
            ],

            [
                'title' => '1984',
                'author' => 'George Orwell',
                'publishedAt' => new \DateTime('1949-06-08'),
            ],
            [
                'title' => 'L’Étranger',
                'author' => 'Albert Camus',
                'publishedAt' => new \DateTime('1942-05-19'),
            ],
            [
                'title' => 'Les Misérables',
                'author' => 'Victor Hugo',
                'publishedAt' => new \DateTime('1862-01-01'),
            ],
            [
                'title' => 'Madame Bovary',
                'author' => 'Gustave Flaubert',
                'publishedAt' => new \DateTime('1857-01-01'),
            ],
        ];

        foreach($books as $data)
        {
            $book = new Book();
            $book->setTitle($data['title']);
            $book->setAuthor($data['author']);
            $book->setPublishedAt($data['publishedAt']);

            $manager->persist($book);

        }

        $manager->flush();
    }
}
