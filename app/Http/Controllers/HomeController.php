<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class HomeController extends Controller
{
    public function index() {
        $projects = Project::latest()->take(6)->get();
        return view('home', compact('projects'));
    }

    public function about() {
        return view('pages.about');
    }

    public function portfolio() {
        $projects = Project::all();
        return view('pages.portfolio', compact('projects'));
    }

    public function contact() {
        return view('pages.contact');
    }
}
