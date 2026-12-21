<?php

use Illuminate\Support\Facades\Route;

// The welcome page that ships with Laravel.
Route::get('/', function () {
    return view('welcome');
});

// Our first route: /tasks returns the task list.
Route::get('/tasks', function () {
    return [
        ['id' => 1, 'title' => 'Review the episode code', 'done' => true],
        ['id' => 2, 'title' => 'Write the tasks for this week', 'done' => false],
        ['id' => 3, 'title' => 'Tidy up the desk', 'done' => false],
    ];
});

// A route that takes a value from the path.
Route::get('/tasks/{id}', function (int $id) {
    return ['id' => $id, 'title' => "Task {$id}"];
})->whereNumber('id');
