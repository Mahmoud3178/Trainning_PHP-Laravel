<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class homeControler extends Controller
{
    public function helo(){
        return view('index');
    }
    public function pritname($name='defult'){
        dd("helooo $name ");

    }
}
