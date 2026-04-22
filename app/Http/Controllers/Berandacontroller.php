<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\news;

class Berandacontroller extends Controller
{
   public function index(){
      $item = news::where('id', 1)->first();
      return view ('Beranda.index', compact('item'));
   }
}
