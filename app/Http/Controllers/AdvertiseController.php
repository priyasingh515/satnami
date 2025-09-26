<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdvertiseController extends Controller
{
    //
    public function index(){
        return view('admin.advertise.index');
    }

    public function create(){
        return view('admin.advertise.create');
    }
}
