<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->get();

        $projects = Project::latest()->take(6)->get();

        $posts = Post::latest()->take(3)->get();

        $testimonials = Testimonial::all();

        return view('pages.home', compact(
            'services',
            'projects',
            'posts',
            'testimonials'
        ));
    }
}