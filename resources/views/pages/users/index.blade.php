@extends('layouts.app')

@section('content')

@if(session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="color: red;">
        {{ session('error') }}
    </div>
@endif

<a href="{{ route('users.create') }}" class="btn btn-primary mb-2">Add User</a>

<table class="table">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    @foreach($users as $user)
    <tr>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->roles->pluck('name')->first() }}</td>
        <td>{{ $user->status ? 'Active' : 'Inactive' }}</td>
        <td>
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-info">Edit</a>

            <form action="{{ route('users.status', $user->id) }}" method="POST" style="display:inline;">
                @csrf
                <button class="btn btn-sm {{ $user->status ? 'btn-warning' : 'btn-success' }}">
                    {{ $user->status ? 'Make Inactive' : 'Make Active' }}
                </button>
            </form>

            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $users->links() }}

@endsection