<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentsController extends Controller
{
    public function index(){
        return inertia('Students/index');
    }

    public function withData(){
        return inertia('Students/index',[
            'abc' => 'def',
            'bb' => 'cc'
        ]);
    }
}
