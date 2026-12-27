<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('home', [
            'storeName' => 'متجر التقنية',
            'productsCount' => 6,
            'categoriesCount' => 3,
        ]);
    }

    public function about()
    {
        return view('about', [
            'storeName' => 'متجر التقنية',
            'foundedYear' => 2022,
            'productsCount' => 6,
        ]);
    }

    public function contact()
    {
        $email = 'info@techstore.ps';
        $phone = '0599-000000';
        $address = 'غزة - شارع الوحدة';

        return view('contact', compact('email', 'phone', 'address'));
    }
}
