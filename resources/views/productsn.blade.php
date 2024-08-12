@extends('master')
@section('content')


<div>
    @livewire('productn', ['productid' => $productid])

   
</div>



@endsection