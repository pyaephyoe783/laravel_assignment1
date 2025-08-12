<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $datas = [
            ['name' => 'John Doe', 'age' => 23],
            ['name' => 'Su Su', 'age' => 20],
        ];
        return view('articles.index',['items'=>$datas]);
    }
}
