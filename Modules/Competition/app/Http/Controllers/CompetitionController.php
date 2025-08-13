<?php

namespace Modules\Competition\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Competition\Entities\Competition;
use Modules\Competition\Actions\RegisterPlayerToCompetitionAction;
use Modules\Competition\Actions\BulkApprovePlayersAction;
use Modules\player\Entities\Player;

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

    public function registerPlayer(
        Competition $competition,
        Player $player,
        RegisterPlayerToCompetitionAction $action
    ) {
        $action->execute($competition, $player);
        return response()->noContent();
    }

     public function bulkApprove(
        Request $request,
        Competition $competition,
        BulkApprovePlayersAction $action
    ) {
        $action->execute($competition, $request->input('player_ids'));
        return response()->noContent();
    }
}
