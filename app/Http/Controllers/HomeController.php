<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $users = [
            ["id"=>1, "name" => "Ahmed", "job"=>"High school student"],
            ["id"=>2, "name" => "Mohammed", "job"=>"IT"],
            ["id"=>3, "name" => "Omar", "job"=>"full stack dev"],
            ["id"=>4, "name" => "Amine", "job"=>"Manager"],
        ];
        return view('home', compact("users"));
    }
}
