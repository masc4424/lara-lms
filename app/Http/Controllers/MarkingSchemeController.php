<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MarkingSchemeController extends Controller
{
    public function index(Request $request){
        return view(theme_admin.'.marking-scheme.index');
    }

    public function create(Request $request){
        return view(theme_admin.'.marking-scheme.create');
    }
}
