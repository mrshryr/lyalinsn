<!-- resources/views/users/edit.blade.php -->

@extends('layouts.app') {{-- Assuming you have a layout file --}}

@section('content')
    <div>
        <h1>Edit User</h1>

        <!-- Link to Edit User Form -->
        <a href="{{ route('edit-user', ['userId' => $userId]) }}">Edit User</a>
    </div>
@endsection
