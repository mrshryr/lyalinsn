<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@extends('master')

@section('content')

{{Session('username')}}

<br>
<div class="product-section mt-150 mb-150">
	<div class="container">
		@livewire('user-table')
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">	
					<h3><span class="orange-text">اقسام</span> الموقع</h3>
					<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p>
				</div>
			</div>
		</div>
		
		
		
		

		

		{{--<div>
			@livewire('massage')		
		</div>--}}
		
		@livewireScripts


		@livewire('categories-list')

		{{--<div class="row">
			@foreach ($categories as $item)
				
			<div class="col-lg-4 col-md-6 text-center">
				<div class="single-product-item">
					<div class="product-image">
						<a href="{{ route('category.products', $item->id) }}">
							<img src="{{ asset($item->imagepath) }}"
							style="max-height: 250px! important;min-height:250px!important"
							 alt=""></a>
					</div>
					<h3>{{$item ->name}}</h3>

				</div>
			</div>
			@endforeach
		</div>--}}
	</div>
	@livewire('review')
</div>
@endsection