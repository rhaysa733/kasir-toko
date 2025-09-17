<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserControler extends Controller
{
    public function index(Request $request)
    {
        $query = User::orderBy('nama');

        // Filter pencarian (nama atau username)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('username', 'like', '%' . $search . '%')
                  ->orWhere('role', 'like', '%' . $search . '%');
            });
        }

        $users = $query->paginate(10)->appends(['search' => $request->search]);

        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required|min:1',
            'role' => 'required'
        ]);

        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('user.index')->with('store', 'success');
    }

    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:users,username,' . $user->id,
            'role' => 'required'
        ]);

        $user->update([
            'nama' => $request->nama,
            'username' => $request->username,
            'role' => $request->role,
        ]);

        if ($request->password) {
            $user->update([
                'password' => bcrypt($request->password)
            ]);
        }

        return redirect()->route('user.index')->with('update', 'success');
    }

    public function destroy(Request $request, User $user)
    {
        // Cegah menghapus user yang sedang login
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'Tidak bisa menghapus pengguna yang sedang dipakai.');
        }

        $user->delete();

        return back()->with('destroy', 'success');
    }
}