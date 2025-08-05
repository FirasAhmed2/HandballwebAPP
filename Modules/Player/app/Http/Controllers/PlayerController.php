<?php

namespace Modules\Player\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Player\Actions\CreatePlayerAction;
use Illuminate\Support\Facades\DB;
use Modules\Player\Models\Player;

class PlayerController extends Controller
{

    public function index()
{
    return Player::all(); // paginate later
}
    /**
     * Display a listing of the resource.
     */
    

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
    public function update(Request $request, Player $player)
{
    // Only allow update if not submitted to federation or competition
    if (!in_array($player->status, ['draft', 'pending_confirmation'])) {
        return response()->json(['error' => 'Cannot edit player after submission.'], 403);
    }

    $validated = $request->validate([
        'full_name' => 'sometimes|string|max:255',
        'dob' => 'sometimes|date',
        'gender' => 'sometimes|in:male,female',
        'position' => 'sometimes|string|max:255',
        'club_id' => 'sometimes|integer',
    ]);

    DB::transaction(function () use ($player, $validated) {
        if (isset($validated['club_id']) && $validated['club_id'] != $player->club_id) {
            // Log club history
            $player->clubHistory()->update(['is_current' => false]); // close current
            $player->clubHistory()->create([
                'club_id' => $validated['club_id'],
                'start_date' => now(),
                'is_current' => true,
            ]);
        }

        $player->update($validated);
    });

    return response()->json($player);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Player $player)
{
    if ($player->status !== 'pending_confirmation') {
        return response()->json(['error' => 'Only pending_confirmation players can be deleted.'], 403);
    }

    $player->delete();
    return response()->json(['message' => 'Player deleted']);
}
}
