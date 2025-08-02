<?php

namespace Modules\Federation\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Federation\Actions\SubmitPlayersForApprovalAction;
use Modules\Competition\Models\Competition;

class FederationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('federation::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('federation::create');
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
        return view('federation::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('federation::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}

    public function submitPlayers(Request $request, Competition $competition, SubmitPlayersForApprovalAction $action)
{
    $federationId = $request->user()->federation_id; // or however you're storing this

    try {
        $count = $action->execute($competition, $federationId);
        return response()->json([
            'message' => "$count players submitted for approval."
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage()
        ], 422);
    }
}
}
