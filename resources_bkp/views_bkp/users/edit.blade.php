@extends('backend.app')

@section('content')
<div class="container mt-4">
    <div class="border p-4 rounded bg-white shadow-sm">

        <!-- Page Title -->
        <h2><i class="bi bi-pencil-square"></i> Edit User</h2>
        <hr>

        <!-- Display Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- User Edit Form -->
        <form action="{{ route('users.update', Crypt::encryptString($user->id)) }}" method="POST">
            @csrf
            @method('POST')

            <!-- Name Field -->
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>

            <!-- Email Field -->
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>

            <!-- Password Field (Optional) -->
            <div class="mb-3">
                <label for="password" class="form-label">New Password (Leave blank to keep current)</label>
                <input type="password" name="password" id="password" class="form-control">
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
            </div>


            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update User</button>
        </form>
    </div>
</div>
@endsection
