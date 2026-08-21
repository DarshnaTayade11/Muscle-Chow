<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Color;
class ColorController extends Controller
{

    // 🔹 List colors
  public function index()
{
    $colors = Color::orderBy('name')->get();
    return view('admin.color.index', compact('colors'));
}
public function create()
{
    return view('admin.color.create');
}


    // 🔹 Store
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:colors,name',
            'hex_code' => 'nullable|string',
            'status' => 'required|boolean'
        ]);
        
        return Color::create($data);
    }
public function store1(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|unique:colors,name',
        'hex_code' => 'nullable|string',
        'status' => 'required|boolean'
    ]);

    Color::create($data);

    return redirect()->route('colors.index')
                     ->with('success', 'Color added successfully');
}

    // 🔹 Show single
    public function show($id)
    {
        return Color::findOrFail($id);
    }

    // 🔹 Update
    public function update(Request $request, $id)
    {
        $color = Color::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|unique:colors,name,' . $id,
            'hex_code' => 'nullable|string',
            'status' => 'required|boolean'
        ]);

        $color->update($data);
       return redirect()->back()->with('status', 'Updated successfully');

    }
    public function edit($id)
{
    $color = Color::findOrFail($id);
    return view('admin.color.edit', compact('color'));
}

public function toggleStatus($id)
{
    $color = Color::findOrFail($id);

    $color->status = ($color->status == 1) ? 0 : 1;
    $color->save();

    return response()->json([
        'status' => $color->status
    ]);
}





}
