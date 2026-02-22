<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CreateController extends Controller
{

    function index(Request $request){

       //Log::info('this is info');
      //  Log::warning('this is warning');
      //  Log::error('this is error');
        return "hola";
    }

    function create(Request $request)
    {
     $x=20;
  // dd($x);
      $y=10;
   // dd($y);
    $sum= $x+$y;
   //dd($sum);
      return $sum;

    }

}
