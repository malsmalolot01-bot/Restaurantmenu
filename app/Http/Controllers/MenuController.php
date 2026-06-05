<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Show all menu records
    public function index()
    {
        $menus = Menu::all();
        return view('menus.index', compact('menus'));
    }

    // Show form to create new menu
    public function create()
    {
        return view('menus.create');
    }

    // Store menu in database
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'menu_code' => 'required|unique:menus|max:255',
            'food_name' => 'required|max:255',
            'category' => 'required|max:255',
            'price' => 'required|numeric|min:0',
            'food_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle file upload
        if ($request->hasFile('food_image')) {
            $file = $request->file('food_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/menu_images'), $filename);
            $validated['food_image'] = $filename;
        }

        Menu::create($validated);

        return redirect()->route('menus.index')->with('success', 'Record Added Successfully');
    }

    // Show edit form
    public function edit(Menu $menu)
    {
        return view('menus.edit', compact('menu'));
    }

    // Update menu record
    public function update(Request $request, Menu $menu)
    {
        // Validate input
        $validated = $request->validate([
            'menu_code' => 'required|unique:menus,menu_code,' . $menu->id . '|max:255',
            'food_name' => 'required|max:255',
            'category' => 'required|max:255',
            'price' => 'required|numeric|min:0',
            'food_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle file upload
        if ($request->hasFile('food_image')) {
            // Delete old image if exists
            if ($menu->food_image && file_exists(public_path('uploads/menu_images/' . $menu->food_image))) {
                unlink(public_path('uploads/menu_images/' . $menu->food_image));
            }

            $file = $request->file('food_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/menu_images'), $filename);
            $validated['food_image'] = $filename;
        }

        // Update menu record
        $menu->update($validated);

        return redirect()->route('menus.index')->with('success', 'Record Updated Successfully');
    }

    // Delete menu record
    public function destroy(Menu $menu)
    {
        // Delete image if exists
        if ($menu->food_image && file_exists(public_path('uploads/menu_images/' . $menu->food_image))) {
            unlink(public_path('uploads/menu_images/' . $menu->food_image));
        }

        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Record Deleted Successfully');
    }
}
