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
    

    /**
     * Update the specified resource in storage.
     */
    
    /**
     * Remove the specified resource from storage.
     */
    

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
