<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; 

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $header = [
            'logo' => '/img/logo.svg',
            'poster' => '/img/poster.svg',
            'contacts' => [
                'city'=>'Казахстан',
                'street'=>'ул. Тестовая 1',
                'phone'=>'+7 (775) 000 00 01',
                'ticket'=>'Касса'
            ],
            'socials' => [
                ['icon' => '/img/icon/fb.svg', 'link' => 'https://facebook.com'],
                ['icon' => '/img/icon/insta.svg', 'link' => 'https://instagram.com'],
                ['icon' => '/img/icon/yt.svg', 'link' => 'https://youtube.com'],
            ],
            'nav' => [
                ['title' => 'афиша', 'link' => '/'],
                ['title' => 'сеансы', 'link' => '/seances'],
                ['title' => 'кинотеатр', 'link' => '/cinema'],
                ['title' => 'контакты', 'link' => '/contacts'],
            ],
            'nav-action'=>[
                ['content'=>'войти'],
                ['content'=>'написать отзыв']
            ],
            'button' => 'мне пришел билет'
        ];

        $footer = [
            'menu'=> [
                'title' => 'меню',
                'items'=>[
                    'афиша', 'сеансы', 'Карта', 'Кинотеатр', 'Контакты',
                ]
            ],
            'info'=>[
                'title'=>'способы оплаты',
                'description'=>'Все сеансы начинаются с рекламно-информационного блока. Точную продолжительность сеансов можно уточнить в кинотеатре.'
            ],
            'copyright'=>'© 2025 Все права защищены'
        ];
        View::share('header', $header);
        View::share('footer', $footer);
    }
}
