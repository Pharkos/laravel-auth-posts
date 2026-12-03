<?php

namespace App\Http\Controllers;

use App\Models\Post;

// Controller a singola azione: gestisce solo la pagina Home
class HomeController extends Controller
{
    public function __invoke()
    {
        // Ultimi 6 post con il loro autore (with('user') evita il problema N+1):
        // due righe complete da 3 card su desktop
        $latestPosts = Post::with('user')->latest()->take(6)->get();

        return view('home', [
            'pageTitle' => 'Home',
            'metaDescription' => 'Laravel Auth & Posts: pagina iniziale',
            'latestPosts' => $latestPosts,
        ]);
    }
}