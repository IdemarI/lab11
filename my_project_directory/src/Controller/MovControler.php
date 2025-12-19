<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MovController extends AbstractController
{
    private $movies = [
        [
            'id' => 1,
            'title' => 'Зелёная миля',
            'year' => 1999,
            'description' => 'Фильм о хронике жизни блока суровой тюрьмы, где томятся приговорённые к смерти заключённые.',
        ],

        [
            'id' => 2,
            'title' => 'Один дома',
            'year' => 1990,
            'description' => 'Рождественская комедия, в которой главным героем является маленький мальчик по имени Кевин. На рождественские каникулы он остаётся один дома и сталкивается с ворами, пытающимися ограбить его дом.',
        ],

        [
            'id' => 3,
            'title' => 'Адвокат дьявола',
            'year' => 1997,
            'description' => 'Психологический триллер, затрагивающий темы морали, амбиций и выбора. Молодой адвокат Кевин Ломакс получает предложение своей мечты — работу в крупной и влиятельной юридической фирме в Нью-Йорке. Вскоре Кевин понимает, что его новый босс, Джон Милтон, скрывает мрачные тайны.',
        ],

        [
            'id' => 4,
            'title' => 'Солярис',
            'year' => 1972,
            'description' => 'Фантастическая драма, основанная на одноимённом романе Станислава Лема. События разворачиваются в далёком будущем, на орбитальной станции у планеты Солярис. Планета целиком покрыта живым океаном, который постоянно меняет форму и создаёт сложные структуры.',
        ]
    ];
    #[Route('/movies', name: 'menu')]
    public function index(): Response
    {
        $movs = $this->movies;
        return $this->render('movie/index.html.twig', [
            'movies' => $movs,
        ]);
    }
    #[Route('/movies/{id}', name: 'movie', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $movie = null;
        foreach ($this->movies as $m) {
            if ($m['id'] === $id) {
                $movie = $m;
                break;
            }
        }
        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }
    #[Route('/movies/random', name: 'random')]
    public function random(): Response
    {
        $movie = $this->movies[array_rand($this->movies)];
        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }
}