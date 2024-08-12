<div>
    <div>
        <div class="row">
            @foreach ($categories as $category)
                <div class="col-lg-4 col-md-6 text-center">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="{{ route('category.products', $category->id) }}">
                                <img src="{{ asset($category->imagepath) }}" style="max-height: 250px !important; min-height: 250px !important" alt="">
                            </a>
                        </div>
                        <h3>{{ $category->name }}</h3>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    

</div>
