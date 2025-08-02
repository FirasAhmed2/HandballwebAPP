<?php

namespace Modules\Competition\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Competition\Actions\RegisterPlayerToCompetitionAction;
use Modules\Player\Models\Player;

class CompetitionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('competition::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('competition::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('competition::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('competition::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}

    public function registerPlayer($competitionId, Request $request, RegisterPlayerToCompetitionAction $action)
{
    $validated = $request->validate([
        'player_id' => 'required|integer|exists:players,id',
    ]);

    $player = Player::findOrFail($validated['player_id']);

    try {
        $player = $action->execute($player);
        return response()->json($player, 201);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 422);
    }
}
}
