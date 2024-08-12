@extends('layouts.app')  <!-- Assuming you have a layout file -->

@section('content')
    <div>
        <h1>Users List</h1>
        <ul>
            @foreach ($users as $user)
                <li>{{ $user->name }}</li>
            @endforeach
        </ul>
    </div>
@endsection