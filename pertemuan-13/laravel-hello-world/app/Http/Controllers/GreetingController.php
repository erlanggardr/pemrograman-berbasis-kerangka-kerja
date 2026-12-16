<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class GreetingController extends Controller
{
    public function hello(): string
    {
        return 'Hello World';
    }

    public function reply(): View
    {
        return view('greeting', ['greeting' => 'Halo juga, bro']);
    }
}
