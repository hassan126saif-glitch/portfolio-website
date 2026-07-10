<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = json_decode(file_get_contents(resource_path('data/profile.json')), true);
        $skills = json_decode(file_get_contents(resource_path('data/skills.json')), true);
        $experience = json_decode(file_get_contents(resource_path('data/experience.json')), true);
        $education = json_decode(file_get_contents(resource_path('data/education.json')), true);
        $projects = json_decode(file_get_contents(resource_path('data/projects.json')), true);

        return view('home', compact('profile', 'skills', 'experience', 'education', 'projects'));
    }
}
