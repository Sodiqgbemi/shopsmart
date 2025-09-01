<?php

namespace App\Http\Controllers\shopsmart;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('shopsmart.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'nullable|string|max:20',
        ]);

        $user = Auth::user();
        $user->update($request->only('name', 'contact'));

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}