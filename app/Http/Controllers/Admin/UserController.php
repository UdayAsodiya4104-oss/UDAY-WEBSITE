<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status'); // 'active' or 'expired'
        
        $users = User::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
        })->when($status, function ($query, $status) {
            if ($status === 'active') {
                return $query->whereDate('plan_expires_at', '>=', now())
                             ->orWhereNull('plan_expires_at'); // Assuming null means indefinite or not started? Or maybe restrict. Let's say active means valid date.
                             // Actually, for simplicity, if plan_id is set but expiry is null, maybe it's lifetime or auto-renew? 
                             // Let's assume active if plan_id is present and (expiry is null OR expiry >= today).
                // Refined logic:
                // return $query->whereNotNull('plan_id')->where(function($q) {
                //    $q->whereNull('plan_expires_at')->orWhere('plan_expires_at', '>=', now());
                // });
                // But simplified for the request:
                 return $query->where('plan_expires_at', '>=', now());
            } elseif ($status === 'expired') {
                return $query->where('plan_expires_at', '<', now());
            }
        })->with('plan')->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $plans = Plan::all();
        return view('admin.users.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,customer',
            'plan_id' => 'nullable|exists:plans,id',
            'plan_expires_at' => 'nullable|date',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'plan_id' => $request->plan_id,
            'plan_expires_at' => $request->plan_expires_at,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $plans = Plan::all();
        return view('admin.users.edit', compact('user', 'plans'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,customer',
            'plan_id' => 'nullable|exists:plans,id',
            'plan_expires_at' => 'nullable|date',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'plan_id' => $request->plan_id,
            'plan_expires_at' => $request->plan_expires_at,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete yourself.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
