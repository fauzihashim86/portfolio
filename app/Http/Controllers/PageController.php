<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Setting;

class PageController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        $settings = Setting::first();
        return view('home', compact('projects', 'settings'));
    }
}
