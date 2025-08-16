<?php

namespace Modules\Club\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Club\Entities\Club;


class ClubController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Club::with('federation')->get();
    }

    /**
     * Show the form for creating a new resource.
     */
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $club = Club::create($request->validate([
            'name' => 'required|string',
            'location' => 'required|string',
            'federation_id' => 'required|exists:federations,id'
        ]));

        return response()->json($club, 201);
    }

    /**
     * Show the specified resource.
     */
    
}