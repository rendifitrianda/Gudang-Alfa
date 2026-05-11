<?php

namespace App\Http\Controllers\user;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
       $users = User::query()->latest()->get();
        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }
    public function store(Request $request)
    {
        // 1. Validasi
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,manager,staff_gudang',
        ]);

        // 2. Hash password
        $validated['password'] = Hash::make($validated['password']);

        // 3. Simpan
        User::create($validated);

        // 4. Redirect
        return redirect('user')->with('success', 'User created successfully');
    }

   public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }
    public function destroy(int $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }

   public function update(Request $request, int $id)
    {
    $user = User::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'password' => 'nullable|min:6',
        'role' => 'required|in:admin,manager,staff_gudang',
    ]);

    if ($request->filled('password')) {

        $validated['password'] = Hash::make($request->password);

    } else {

        unset($validated['password']);
    }

    $user->update($validated);

    return redirect()->route('user')
        ->with('success', 'User updated successfully');
    }
}