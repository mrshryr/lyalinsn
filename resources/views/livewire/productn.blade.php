<div>


                
<div class="single-product mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <div class="single-product-img">
                    <img src="{{ asset($product->imagepath) }}"  alt="">
                </div>
            </div>
            <div class="col-md-7">
                <div class="single-product-content">
                    <h3>{{ ($product->name  ) }}</h3>
                    <p>القسم: {{$product->Category->name}}</p>
                    <p class="single-product-pricing"><span>الكمية {{ ($product->quantity) }}</span> ${{ ($product->price) }}</p>
                    <p>{{ ($product->description) }}</p>
                    <div class="single-product-form">
                       
                        @if (array_key_exists($product->id, $cart))
                        <p class="cart-quantity">In Cart: {{ $con[$product->id] }}</p>
                        <button wire:click="incrementQuantity({{ $product->id }})"class="btn btn-primary">+</button>
                        <button wire:click="decrementQuantity({{ $product->id }})"class="btn btn-secondary">-</button>
                        <button wire:click="removeFromCart({{ $product->id }})"class="btn btn-danger">Remove from Cart</button>
                    @else
                        @if(!$cartProducts->contains('id', $product->id))
                            <button wire:click="addProductToCart({{ $product->id }})"class="btn btn-success">Add to Cart</button>
                        @endif
                    @endif
                        <div class="testimonail-section mt-80 mb-150">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-10 offset-lg-1 text-center">
                                        
                                            @livewire('productphots', ['productid' => $productid])
            
                                            {{--@foreach ($product ->productphoto as $item)
                                                <div class="single-testimonial-slider">
                                                    <div class="client-avater">
                                                        <img style="width: 25%; height:250%;max-width:none !important;border-radius:20px !important" src="{{asset($item->imagepath)}}" alt="">
                                                    </div>
                                                    <div class="client-meta">
                                                        <p class="testimonial-body">
                                                        <div class="last-icon">
                                                            <i class="fas fa-quote-right"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach--}}
            
                    
                                       
                    
                        </div>
                     
                        </div>
                    </div>
                </div>
            </div>
          
                   
                </div>
            </div>
        </div>
    </div>



<!-- end single product -->
<div class="more-products mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">	
                    <h3><span class="orange-text">منتجات</span> مماثلة</h3>
                   
                </div>
            </div>
        </div>
        <div class="row">

            <div>
              
                <livewire:prodapp :productId="$product->id" />
            </div>
            
            
        
        
           
        
            </div>
        
            </div>
         
            </div>
        </div>
    </div>
</div>


</div>
</div>
