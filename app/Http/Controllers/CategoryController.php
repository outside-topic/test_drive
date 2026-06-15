<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    
    public function store(Request $request){
        $attributes = $request->validate([
            "name" => ['required'],
            "status" => ['nullable']
        ]);

        $attributes['status'] = $request->has("status");

        Category::create($attributes);

        return back()->with('success', 'Category added successfully');

    }

    public function edit(Category $category){
        return view('pages.admin.edit-category', compact('category'));
    }

    public function update(Category $category, Request $request){

        $attributes = $request->validate([
            "name" => ['required'],
            "status" => ['nullable']
        ]);


        $attributes['status'] = $request->has('status');

        $category->update($attributes);

        return redirect("/admin/all-category")->with('success', 'Category updated successfully');

    }

    public function destroy(Category $category){
        $category->delete();
        return back()->with('success', 'Category deleted successfully');
    }

}
