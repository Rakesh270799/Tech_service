<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class routeController extends Controller
{
    public function index(){
        return view('index');
    }
    public function about(){
        return view('about');
    }
    public function service(){
        return view('service');
    }
    public function pricingPlans(){
        return view('price');
    }
    public function career(){
        return view('career');
    }
    public function contact(){
        return view('contact');
    }
    public function quote(){
        return view('quote');
    }
}
