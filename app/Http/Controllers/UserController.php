<?php
namespace App\Http\Controllers;


use App\Models\User;
use App\Http\Requests\UserRequest;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'permission:manage user']);
    // }

    public function index()
    {
        $users = User::with('roles')->latest()->paginate(10);
        return view('pages.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::pluck('name', 'name');
        return view('pages.users.create', compact('roles'));
    }

    public function store(UserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('12345678'),
            'status' => 1
        ]);

        // Only one role
        $user->syncRoles([$request->role]);

        return redirect()->route('users.index')->with('success', 'User created');
    }

    public function edit(User $user)
    {
        $roles = Role::pluck('name', 'name');
        $userRole = $user->roles->pluck('name')->first();

        return view('pages.users.edit', compact('user', 'roles', 'userRole'));
    }

    public function update(UserRequest $request, User $user)
    {
        if($user->email == "admin@gmail.com"){
             return redirect()->back()->with('error', 'admin cannot be updated');
        }
        $user->update([
            'name' => $request->name,
            'email' => $request->email
        ]);

        $user->syncRoles([$request->role]);

        return redirect()->route('users.index')->with('success', 'User updated');
    }

    public function status(User $user)
    {
        if($user->email == "admin@gmail.com"){
             return redirect()->back()->with('error', 'admin status cannot be change status updated');
        }
        $user->update(['status' => !$user->status]);
        return redirect()->back()->with('success', 'User status updated');
    }

    public function destroy(User $user)
    {
        if($user->email == "admin@gmail.com"){
             return redirect()->back()->with('error', 'admin cannot be deleted');
        }
        $user->delete(); // soft delete

        return redirect()->back()->with('success', 'User deleted');
    }
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }
}