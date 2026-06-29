<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plano;
use Illuminate\View\View;

class PlanoController extends Controller
{
    public function index(): View
    {
        $planos = Plano::query()
            ->withCount('imobiliarias')
            ->orderBy('ordem')
            ->get();

        return view('admin.planos.index', compact('planos'));
    }
}
