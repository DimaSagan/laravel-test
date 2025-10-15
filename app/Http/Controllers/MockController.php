<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MockController extends Controller
{
    //
    public function index()
    {
        // Мок-данные (можно потом заменить на запрос к API или БД)
        $data = [
            ['id' => 1, 'title' => 'Первый элемент', 'body' => 'Описание первого элемента'],
            ['id' => 2, 'title' => 'Второй элемент', 'body' => 'Описание второго элемента'],
            ['id' => 3, 'title' => 'Третий элемент', 'body' => 'Описание третьего элемента'],
        ];

        // Передаём данные в Blade
        return view('mock', ['items' => $data]);
    }
}
