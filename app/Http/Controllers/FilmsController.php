<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film;

class FilmsController extends Controller
{
    function films() {
        $films = Film::paginate(10);
        return view('films', ['films' => $films]);
    }
}
