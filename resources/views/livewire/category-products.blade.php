<div>
    <div>
        <div>
            <div class="row">
                @foreach ($products as $product)
                    <div class="col-lg-4 col-md-6 text-center">
                        <div class="single-product-item">
                            <div class="product-image">
                                <a href="#">
                                    <img src="{{ asset($product->imagepath) }}" style="max-height: 250px !important; min-height: 250px !important" alt="">
                                </a>
                            </div>
                            <h3>{{ $product->name }}</h3>
                            <p>{{ $product->description }}</p>
                            <span>${{ $product->price }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
            {{ $products->links() }}
        </div>
    </div>
    
    
</div>
