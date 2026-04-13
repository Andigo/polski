<?php

namespace App\Http\Controllers\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Letters\Category;
use App\Models\Letter;

class AlfabetController extends Controller
{
    public function index()
    {
        $cats = Category::orderBy('order')->get();
        return view('course.alfabet.index', compact('cats'));
    }

    public function info(Letter $letter)
    {
        $cats = Category::orderBy('order')->get();
        return view('course.alfabet.index', compact('cats', 'letter'));
    }
}
