<?php

namespace Modules\Player\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Player\Actions\CreatePlayerAction;

class PlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('player::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('player::create');
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(Request $request, CreatePlayerAction $action)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|in:male,female',
            'position' => 'required|string|max:255',
            'federation_id' => 'required|integer',
            'club_id' => 'required|integer',
        ]);

        $player = $action->execute($validated);

        return response()->json($player, 201);
    }


    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('player::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('player::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
