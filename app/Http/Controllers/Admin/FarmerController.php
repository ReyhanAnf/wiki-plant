<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class FarmerController extends Controller
{
    public function index()
    {
        // For now, listing all users. In a real app with roles, we would filter where role='farmer'.
        $farmers = User::withCount('userPlants')->where('is_admin', false)->latest()->paginate(10);
        return view('admin.farmers.index', compact('farmers'));
    }

    public function create()
    {
        return view('admin.farmers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'avatar' => asset('images/avatar-1.jpg'),
        ]);

        return redirect()->route('admin.farmers.index')->with('success', 'Petani berhasil ditambahkan.');
    }

    public function edit(User $farmer)
    {
        return view('admin.farmers.edit', compact('farmer'));
    }

    public function update(Request $request, User $farmer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($farmer->id)],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $farmer->name = $validated['name'];
        $farmer->email = $validated['email'];

        if ($request->filled('password')) {
            $farmer->password = Hash::make($validated['password']);
        }

        $farmer->save();

        return redirect()->route('admin.farmers.index')->with('success', 'Data petani berhasil diperbarui.');
    }

    public function destroy(User $farmer)
    {
        if ($farmer->id === auth()->id()) {
            return back()->with('error', 'Cannot delete yourself!');
        }

        $farmer->delete();
        return back()->with('success', 'Farmer deleted successfully.');
    }
}
