<?php

namespace App\Http\Controllers;

use App\Models\Property;


class HomePageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $properties= Property::orderBy('created_at', 'desc')->limit(4)->get();

        return view('home', ['properties'  => $properties]);
    }

}