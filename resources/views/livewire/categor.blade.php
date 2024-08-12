<div>

    <div class="product-section mt-150 mb-150">
        <div class="container">
            
            <div class="row">
                <div class="col-md-12">
                    <div class="product-filters">
                        <ul>
                           
                            @foreach ($categories as $item)
                            <li data-filter="._{{$item->id}}">{{$item->name}}</li>
                                
                            @endforeach
                            <li class="active" data-filter="*">الكل</li>
                        </ul>
                    </div>
                </div>
            </div>
    
            <div class="row product-lists">
                @foreach ($products as $item)
                <div class="col-lg-4 col-md-6 text-center _{{$item->category_id}}" {{--wire:key="product-{{ $item->id }}"--}}>
                       
                    <div class="single-product-item">
                        
                            <div class="product-image">
                                <a href="/productsn/{{ $item->id }}">
                                    <img style="max-height: 350px!important;min-height:350px!important" src="{{ asset($item->imagepath) }}" alt="">
                                </a>
                            </div>
                            <h3>{{ $item->name }}</h3>
                            <p class="product-price"><span>{{ $item->quantity }} </span>{{ $item->price }} $ </p>
                        
                            @if (array_key_exists($item->id, $cart))
                            <p class="cart-quantity">In Cart: {{ $con[$item->id] }}</p>
                            <button wire:click="incrementQuantity({{ $item->id }})"class="btn btn-primary">+</button>
                            <button wire:click="decrementQuantity({{ $item->id }})"class="btn btn-secondary">-</button>
                            <button wire:click="removeFromCart({{ $item->id }})"class="btn btn-danger">Remove from Cart</button>
                        @else
                            @if(!$cartProducts->contains('id', $item->id))
                                <button wire:click="addProductToCart({{ $item->id }})"class="btn btn-success">Add to Cart</button>
                            @endif
                        @endif

                            @if (Auth::user() && Auth::user()->role == 'admin')
                                <p class="mt-5">
                                    <a href="/removeproduct/{{ $item->id }}" class="btn btn-danger">
                                        <i class="fas fa-trash"></i>
                                        حذف المنتج
                                    </a>
                                    <a href="/editproduct/{{ $item->id }}" class="btn btn-success">
                                        <i class="fas fa-edit"></i>
                                        تعديل المنتج
                                    </a>
                                </p>
                            @endif
                        </div>
                    </div>
                    
           
                @endforeach
               
            </div>
        </div>
    </div>
    
    
    
    
    

</div>