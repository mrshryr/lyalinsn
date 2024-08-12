@extends('master')

@section('content')

@php
$categoryId = $categoryId ?? request()->query('category_id');
@endphp

<livewire:showproduct :categoryId="$categoryId" />

@endsection