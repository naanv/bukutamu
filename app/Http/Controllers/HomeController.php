<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class HomeController extends Controller
{
    public function index()
    {
        $messages = Message::with('user')->latest()->get();
        return view('home', compact('messages'));
    }

    public function about()
    {
        return view('about');
    }

    public function creator()
    {
        return view('creator');
    }
}