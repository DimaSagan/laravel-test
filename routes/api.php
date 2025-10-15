<?php

use Illuminate\Support\Facades\Route;

Route::get('/mock-data', function () {
    return response()->json([
        ['id' => 1, 'title' => 'Первый элемент', 'body' => 'Описание первого элемента'],
        ['id' => 2, 'title' => 'Второй элемент', 'body' => 'Описание второго элемента'],
        ['id' => 3, 'title' => 'Третий элемент', 'body' => 'Описание третьего элемента'],
    ]);
});
