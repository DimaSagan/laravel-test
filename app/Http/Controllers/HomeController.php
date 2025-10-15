<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    //
    public function index()
    {
        Carbon::setLocale('ru');
setlocale(LC_TIME, 'ru_RU.UTF-8');

$calendar = [];

for ($i = 0; $i < 6; $i++) {
    $date = Carbon::now()->addDays($i);

    $calendar[] = [
        'date' => $date->format('Y-m-d'),
        'day'  => $i === 0 
                    ? 'Сегодня' 
                    : ($i === 1 
                        ? 'Завтра' 
                        : $date->translatedFormat('D j M')), 
    ];
}
        
        $movies = [
            [
            'title' => 'Мег 2: Бездна', 
            'poster'=>'/img/movies/meg.webp',
            'genres'=>['экшен', 'триллер'],
            'rating'=>'16+',
             'sessions' => [
                [
                    'time'=>'15:35',
                    'format'=>'2d',
                    'price'=>'4030 ₸',
                    'room' =>'Зал 6 VIP',
                ],
                [
                    'time'=>'17:40',
                    'format'=>'2d',
                    'price'=>'3080 ₸',
                    'room' =>'Зал 2 Auro',
                ],
                [
                    'time'=>'19:15',
                    'format'=>'2d',
                    'price'=>'1700 ₸',
                    'room' =>'Зал 4',
                ]
             ]
            ],

            [
            'title' => 'Заложники', 
            'poster'=>'/img/movies/hostages.svg',
            'genres'=>['экшен', 'триллер'],
            'rating'=>'16+',
             'sessions' => [
                [
                    'time'=>'16:10',
                    'format'=>'2d',
                    'price'=>'4030 ₸',
                    'room' =>'Зал 1',
                ],
                [
                    'time'=>'21:30',
                    'format'=>'2d',
                    'price'=>'3080 ₸',
                    'room' =>'Зал 1',
                ],
             ]
            ],

            [
            'title' => 'Леди Баг и Супер-Кот: Пробуждение силы', 
            'poster'=>'/img/movies/lady_bag.svg',
            'genres'=>['фентези', 'боевик','мелодрама', 'мультфильм', 'комедия'],
            'rating'=>'6+',
             'sessions' => [
                [
                    'time'=>'16:10',
                    'format'=>'2d',
                    'price'=>'4030 ₸',
                    'room' =>'Зал 3',
                ],
                [
                    'time'=>'21:30',
                    'format'=>'2d',
                    'price'=>'3080 ₸',
                    'room' =>'Зал 3',
                ],
             ]
            ],
            [
            'title' => 'Дедпул и Росомаха', 
            'poster'=>'/img/movies/Deadpool_&_Wolverine_poster.jpg',
            'genres'=>['фантастика', 'боевик','комиксы', 'марвел', 'комедия'],
            'rating'=>'18+',
             'sessions' => [
                [
                    'time'=>'16:10',
                    'format'=>'2d',
                    'price'=>'4030 ₸',
                    'room' =>'Зал 3',
                ],
                [
                    'time'=>'21:30',
                    'format'=>'2d',
                    'price'=>'3080 ₸',
                    'room' =>'Зал 3',
                ],
             ]
            ],
            [
            'title' => 'Дюна', 
            'poster'=>'/img/movies/Dune.jpg',
            'genres'=>['фантастика', 'боевик','комиксы',],
            'rating'=>'13+',
             'sessions' => [
                [
                    'time'=>'16:10',
                    'format'=>'2d',
                    'price'=>'4030 ₸',
                    'room' =>'Зал 3',
                ],
                [
                    'time'=>'21:30',
                    'format'=>'2d',
                    'price'=>'3080 ₸',
                    'room' =>'Зал 3',
                ],
             ]
            ],
            [
            'title' => 'постер не загрузился', 
            'poster'=>'',
            'genres'=>['фантастика', 'боевик','комиксы',],
            'rating'=>'13+',
             'sessions' => [
                [
                    'time'=>'16:10',
                    'format'=>'2d',
                    'price'=>'4030 ₸',
                    'room' =>'Зал 3',
                ],
                [
                    'time'=>'21:30',
                    'format'=>'2d',
                    'price'=>'3080 ₸',
                    'room' =>'Зал 3',
                ],
             ]
            ],
            
        ];

        return view('homePage', compact('calendar', 'movies'));
    }
}
