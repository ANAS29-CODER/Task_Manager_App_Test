@extends('layouts.admin.app')

@section('content')
<div class="container py-5">
    <div class="card shadow-lg rounded-lg mx-auto" style="max-width: 700px;">
        <div class="card-header text-center bg-white border-0">
            <h2 class="h3 mb-0">My Profile</h2>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <table class="table table-borderless mb-0">
                    <tbody>
                       

                        <!-- Name -->
                        <tr>
                            <th scope="row" class="align-middle text-nowrap">Name</th>
                            <td>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                       class="form-control">
                                @error('name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </td>
                        </tr>

                        <!-- Email -->
                        <tr>
                            <th scope="row" class="align-middle text-nowrap">Email</th>
                            <td>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                       class="form-control">
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </td>
                        </tr>

                        <!-- Password -->
                        <tr>
                            <th scope="row" class="align-middle text-nowrap">New Password</th>
                            <td>
                                <input type="password" name="password" placeholder="Leave blank to keep current password"
                                       class="form-control">
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </td>
                        </tr>

                        <!-- Confirm Password -->
                        <tr>
                            <th scope="row" class="align-middle text-nowrap">Confirm Password</th>
                            <td>
                                <input type="password" name="password_confirmation" class="form-control">
                            </td>
                        </tr>

                        <!-- Submit Button -->
                        <tr>
                            <td colspan="2" class="text-center">
                                <button type="submit" class="btn btn-primary">
                                    Update Profile
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>
        </div>
    </div>
</div>
@endsection
