<?php

namespace App\Http\Controllers\Admin;

use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cities = City::with('state.country')->latest()->paginate(20);
        return view('admin-panel.cities.index', compact('cities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::orderBy('name')->get();
        // states will be loaded via AJAX in create form or you can load all
        return view('admin-panel.cities.create', compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate(['state_id' => 'required|exists:states,id', 'name' => 'required|string']);
        City::create($data);
        return redirect()->route('admin.cities.index')->with('success', 'City created');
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
    public function edit(City $city)
    {
        $countries = Country::orderBy('name')->get();

        // Load all states of the selected country (or all if not set)
        $states = $city->state
            ? State::where('country_id', $city->state->country_id)->orderBy('name')->get()
            : collect(); // empty collection if no state yet

        return view('admin-panel.cities.edit', compact('city', 'countries', 'states'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, City $city)
    {
        $data = $request->validate(['state_id' => 'required|exists:states,id', 'name' => 'required|string']);
        $city->update($data);
        return redirect()->route('admin.cities.index')->with('success', 'City updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city)
    {
        $city->delete();
        return back()->with('success', 'City deleted');
    }
}
