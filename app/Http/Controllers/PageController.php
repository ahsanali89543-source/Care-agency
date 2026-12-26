<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function sectors()
    {
        return view('sectors', ['sectors' => config('sectors')]);
    }

    public function sector(string $slug)
    {
        $sectors = config('sectors');
        abort_unless(isset($sectors[$slug]), 404);

        return view('sector', [
            'slug' => $slug,
            's' => $sectors[$slug],
            'others' => collect($sectors)->except($slug)->all(),
        ]);
    }
}
