<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        return view('admin.properties.index', [
            'properties' => Property::orderBy('created_at', 'desc')->paginate(5)
        ]);
    }




    public function create()
    {
        $property = new Property();



        return view('admin.properties.form', compact('property'));
    }

  public function store(Request $request)
{
    $validated = $request->validate([
        'title' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z\s]+$/'],
        'surface' => 'required|numeric|min:1',
        'description' => 'nullable|string',
        'rooms' => 'nullable|numeric|min:0',
        'bedrooms' => 'nullable|numeric|min:0',
        'floor' => 'nullable|numeric|min:0',
        'price' => 'nullable|numeric|min:0',
        'city' => 'nullable|string|max:255',
        'address' => 'nullable|string|max:255',
        'postal_code' => 'nullable|string|max:20',
        'sold' => 'nullable|boolean',
    ]);

    // إنشاء property
    Property::create([
        'title' => $validated['title'],
        'surface' => $validated['surface'],
        'description' => $validated['description'],
        'rooms' => $validated['rooms'],
        'bedrooms' => $validated['bedrooms'],
        'floor' => $validated['floor'],
        'price' => $validated['price'],
        'city' => $validated['city'],
        'address' => $validated['address'],
        'postal_code' => $validated['postal_code'],
        'sold' => $validated['sold'],
    ]);

    return to_route('admin.properties.index')->with('success','Le bien a bien été créé');
}


    public function edit(Property $property)
    {
        return view('admin.properties.form', compact('property'));
    }

    public function update(Request $request, Property $property)
{
    $validated = $request->validate([
        'title' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z\s]+$/'],
        'surface' => 'required|numeric|min:1',
        'description' => 'nullable|string',
        'rooms' => 'nullable|numeric|min:0',
        'bedrooms' => 'nullable|numeric|min:0',
        'floor' => 'nullable|numeric|min:0',
        'price' => 'nullable|numeric|min:0',
        'city' => 'nullable|string|max:255',
        'address' => 'nullable|string|max:255',
        'postal_code' => 'nullable|string|max:20',
        'sold' => 'nullable|boolean',
    ]);     

    $property->update($validated);

    return to_route('admin.properties.index')->with('success','Le bien a bien été modifié');
}


    public function destroy(Property $property)
    {
        $property->delete();
        return redirect()->route('admin.properties.index');
    }
}
