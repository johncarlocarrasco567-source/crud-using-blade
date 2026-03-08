<?php

namespace App\Http\Controllers;

use App\Models\Users;
use Illuminate\Http\Request;

class UsersController extends Controller
{
   public function index()
    {
        $users = Users::all();
        return view('users.user', compact('users'));
    }

    // Show form
    public function create()
    {
        return view('users.create');
    }

    // Handle form submission
    public function store(Request $request)
    {
        // Validate input (optional but recommended)
        $request->validate([
            'name' => 'required',
            'age' => 'required|integer',
        ]);

        // Save to database
        Users::create([
            'name' => $request->name,
            'age' => $request->age
        ]);

        // Redirect to products list with flash message
        return redirect()->route('users.user')->with('success', 'Users added!');
    }

    public function edit($id)
{
    $user = Users::findOrFail($id);
    return view('users.edit', compact('user'));
}

public function update(Request $request, $id)
{
    $users = Users::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'age' => 'required|integer',
    ]);

    $users->update($request->all());

    return redirect()->route('users.user')
                     ->with('success', 'Users updated!');
}

public function destroy($id)
{
    $users = Users::findOrFail($id);
    $users->delete();

    return redirect()->route('users.user')->with('success', 'Users Deleted!');
}
}
