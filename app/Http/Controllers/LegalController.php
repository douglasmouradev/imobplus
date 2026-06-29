<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LegalController extends Controller
{
    public function termos(): View
    {
        return view('legal.termos');
    }

    public function privacidade(): View
    {
        return view('legal.privacidade');
    }

    public function cookies(): View
    {
        return view('legal.cookies');
    }

    public function titular(): View
    {
        return view('legal.titular');
    }
}
