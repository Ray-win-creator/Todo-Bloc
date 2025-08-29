<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Models\Category;
use Illuminate\Http\Request;

class Todocontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::with('category')->get();
        return view('todos.index', compact('todos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('todos.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Selesai,Dikerjakan',
            'category_id' => 'required|exists:categories,id'
        ]);

        Todo::create($request->all());
        return redirect()->route('todo.index')->with('success', 'Todo telah ditambahkan.');
    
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
    public function edit(Todo $todo)
    {
        $categories = category::all();
        return view('todos.edit', compact('todo', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Selesai,Dikerjakan',
            'category_id' => 'required|exists:categories,id'
        ]);

        $todo->update($request->all());

        return redirect()->route('todo.index')->with('success', 'Todo berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
         $todo->delete();
        return redirect()->route('todo.index')->with('success', 'Todo berhasil dihapus!');
    }

    public function toggleStatus(Todo $todo)
{
    // Jika statusnya "Dikerjakan" ubah jadi "Selesai", sebaliknya ubah jadi "Dikerjakan"
    $todo->status = $todo->status === 'Dikerjakan' ? 'Selesai' : 'Dikerjakan';
    $todo->save();

    // return JSON biar bisa dibaca di fetch() Javascript
    return response()->json(['status' => $todo->status]);
}

}
