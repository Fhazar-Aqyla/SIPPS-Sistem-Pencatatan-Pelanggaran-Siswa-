<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    /**
     * Display the public landing page for SIPPS.
     */
    public function __invoke(Request $request): View
    {
        return view('pages.landing');
    }
}

