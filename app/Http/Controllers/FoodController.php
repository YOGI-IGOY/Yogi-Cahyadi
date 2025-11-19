<?php

namespace App\Http\Controllers;

use App\Models\Food; // <--- Import Model Food
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index()
    {
        $foods = Food::all();
        return view('foods.index', ['foods' => $foods]);
    }

    public function create()
    {
        return view('foods.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'price' => 'required|numeric']);
        Food::create($request->all());
        return redirect('/foods');
    }

    public function edit($id)
    {
        $food = Food::findOrFail($id);
        return view('foods.edit', ['food' => $food]);
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required', 'price' => 'required|numeric']);
        $food = Food::findOrFail($id);
        $food->update($request->all());
        return redirect('/foods');
    }

    public function destroy($id)
    {
        $food = Food::findOrFail($id);
        $food->delete();
        return redirect('/foods');
    }
}