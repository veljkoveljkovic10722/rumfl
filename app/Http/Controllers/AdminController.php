<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function admin(){
        return view('admin.dashboard');
    }
    public function products()
    {
        return view('admin.pages.products');
    }

    public function brands()
    {
        return view('admin.brands');
    }

    public function categories()
    {
        return view('admin.categories');
    }

    public function users()
    {
        return view('admin.pages.users');
    }

    public function prices()
    {
        return view('admin.prices');
    }

    public function reviews()
    {
        return view('admin.reviews');
    }

    public function pictures()
    {
        return view('admin.pictures');
    }
}
