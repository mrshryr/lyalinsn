<div>

    <div>
        <div class="product-section mt-150 mb-150">
            <div class="container">
               @if($similarProducts->isNotEmpty())
           
          
                <div class="row">
                    @foreach ($similarProducts as $similarProduct)
                        <div class="col-lg-4 col-md-6 text-center">
                            <div class="single-product-item">
                                <div class="product-image">
                                    <a href="/productsn/{{ $similarProduct->id }}"><img
                                            style="max-height: 350px! important;min-height:350px!important"
                                            src="{{ asset($similarProduct->imagepath) }}" alt=""></a>
                                </div>
                                <h3>{{ $similarProduct->name }}</h3>
                               {{-- <p class="product-price"><span>{{ $similarProduct->quantity }} </span>{{ $similarProduct->price }} $ </p>--}}

                            </div>
                        </div>
                
           
                @endforeach
          
            </div>
            <style>
                svg {
                    height: 50px !important;
                }

                .center-content {
                    text-align: center;
                }
            </style>
             </div>
            </div>
        
            </style>
            
          
        @else
            <p>No similar products found.</p>
        @endif
    </div>
    


   
    


</div>
