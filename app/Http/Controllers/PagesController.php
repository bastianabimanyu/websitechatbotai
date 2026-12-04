<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PagesController extends Controller
{
    public function home():View {
        return view('pages.home');
    }

    public function menu():View {
        return view('pages.menu');
    }

    public function about():View {
        return view('pages.about');
    }

    public function chatbot():View {
        return view('pages.chatbot');
    }
};
