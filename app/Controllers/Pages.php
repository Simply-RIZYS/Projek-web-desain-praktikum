<?php

namespace App\Controllers;

class Pages extends BaseController
{
    protected $helpers = ['url'];

    public function home()
    {
        return view('pages/home');
    }

    public function about()
    {
        return view('pages/about');
    }

    public function services()
    {
        return view('pages/services');
    }

    public function gallery()
    {
        return view('pages/gallery');
    }

    public function schedule()
    {
        return view('pages/schedule');
    }

    public function login()
    {
        return view('pages/login');
    }

    public function register()
    {
        return view('pages/register');
    }

    public function dashboard()
    {
        return view('pages/dashboard');
    }

    public function booking()
    {
        return view('pages/booking');
    }
}
