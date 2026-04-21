@extends('layouts.app')

@section('content')

<form method="POST" action="{{ route('users.store') }}">
    @csrf

    <input type="text" name="name" placeholder="Name" class="form-control mb-2">
    @error('name') <small>{{ $message }}</small> @enderror

    <input type="email" name="email" placeholder="Email" class="form-control mb-2">
    @error('email') <small>{{ $message }}</small> @enderror

    <select name="role" class="form-control mb-2">
        @foreach($roles as $role)
            <option value="{{ $role }}">{{ $role }}</option>
        @endforeach
    </select>

    <button class="btn btn-success">Save</button>
</form>

@endsection