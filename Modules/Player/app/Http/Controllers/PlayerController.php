<?php

namespace Modules\Player\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Player\Actions\CreatePlayerAction;
use Modules\Player\Entities\Player;
use Modules\Player\Actions\UpdatePlayerAction;
use Modules\Player\Actions\DeletePlayerAction;
class PlayerController extends Controller //TODO udpate and destroy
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
        $player = $action->execute($request->all());
        return response()->json($player, 201);
    }

    // Add update() and destroy() later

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
    public function update(Request $request, Player $player, UpdatePlayerAction $action)
{
    $updatedPlayer = $action->execute($player, $request->all());
    return response()->json($updatedPlayer);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Player $player, DeletePlayerAction $action)
{
    $action->execute($player);
    return response()->noContent(); // HTTP 204
}
}
