<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello-world', function () {
    return '<p>Hello, World!</p>';
});

Route::get('/search', function (Request $request) {
    $term = $request->input('search-term');
    $pageSize = 3;

    if ($term) {
        $results = User::where('name', 'like', "%{$term}%")->paginate($pageSize);
    }
    if (!$term) {
        $results = User::paginate($pageSize);
    }

    return view('search-results', ['results' => $results]);
});
