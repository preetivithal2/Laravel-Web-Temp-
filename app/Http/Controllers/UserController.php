<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('user.index');
    }

    public function about()
    {
        return view('user.about');
    }   

    public function services()
    {
        return view('user.services');
    }

    public function work()
    {
        return view('user.work');
    }

     public function contact()
    {
        return view('user.contact');
    }
}
