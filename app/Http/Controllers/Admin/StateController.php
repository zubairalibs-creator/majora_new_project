<?php

namespace App\Http\Controllers\Admin;

use App\Models\State;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $states = State::with('country')->latest()->paginate(20);
        return view('admin-panel.states.index', compact('states'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::orderBy('name')->get();
        return view('admin-panel.states.create', compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate(['country_id'=>'required|exists:countries,id','name'=>'required|string']);
        State::create($data);
        return redirect()->route('admin.states.index')->with('success','State created');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(State $state)
    {
        $countries = Country::orderBy('name')->get();
        return view('admin-panel.states.edit', compact('state','countries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, State $state)
    {
        $data = $request->validate(['country_id'=>'required|exists:countries,id','name'=>'required|string']);
        $state->update($data);
        return redirect()->route('admin.states.index')->with('success','State updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(State $state)
    {
        $state->delete();
        return back()->with('success','State deleted');
    }
}
