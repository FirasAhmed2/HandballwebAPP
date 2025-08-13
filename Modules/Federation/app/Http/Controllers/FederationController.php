<?php

namespace Modules\Federation\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Federation\Entities\Federation;

class FederationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        return Federation::withCount('clubs')->get();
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
   public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'country_code' => 'required|size:3',
            'founded_date' => 'required|date'
        ]);

        return Federation::create($validated);
    }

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
}
