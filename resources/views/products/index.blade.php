@extends('master')

@section('content')
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Our</span> Products</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet
                            beatae optio.</p>
                    </div>
                </div>
            </div>

           {{-- @livewire('add-product-form')--}}

            <div class="row">
                @if($products)
                    @foreach ($products as $key => $item)
                        <div class="col-lg-4 col-md-6 text-center">
                            <div class="single-product-item">
                                <div class="product-image">
                                    <a href="/productima/{{ $key }}">
                                        <img style="max-height: 350px! important;min-height:350px!important"
                                             src="{{ $item['imagepath'] ?? '' }}" alt="">
                                    </a>
                                </div>
                                <h3>{{ $item['name'] ?? 'Unknown' }}</h3>
                                <p class="product-price">
                                    <span>{{ $item['quantity'] ?? '0' }}</span>
                                    {{ $item['price'] ?? '0' }} $
                                </p>

                                <a href="/addproducttocart/{{ $key }}" class="cart-btn">
                                    <i class="fas fa-shopping-cart"></i>
                                    اضافة الى السلة
                                </a>

                                @if (Auth::user() && Auth::user()->role == 'admin')
                                    <p class="mt-5">
                                        <a href="/removeproduct/{{ $key }}" class="btn btn-danger">
                                            <i class="fas fa-trash"></i>
                                            حذف المنتج
                                        </a>

                                        <a href="/editproduct/{{ $key }}" class="btn btn-success">
                                            <i class="fas fa-edit"></i>
                                            تعديل المنتج
                                        </a>
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <p>No products available.</p>
                @endif
            </div>

            <style>
                svg {
                    height: 50px !important;
                }

                .center-content {
                    text-align: center;
                }

                .pagination {
                    display: flex;
                    justify-content: center;
                }

                .pagination .page-item {
                    margin: 0 2px;
                }

                .pagination .page-link {
                    padding: 0.5rem 1rem;
                }
            </style>

            {{-- Pagination can be handled here if needed --}}
        </div>
    </div>
@endsection
