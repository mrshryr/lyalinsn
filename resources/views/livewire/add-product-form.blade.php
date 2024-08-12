<div>
    <div>
        <div>




            <div class="product-section mt-150 mb-150">
                @if (Auth::user() && Auth::user()->role == 'admin')
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 offset-lg-2 text-center">
                            <div class="section-title">
                                <h3><span class="orange-text">اضافة</span> المنتج</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12 mb-5 mb-lg-0">
                        <div class="form-title">
                        </div>
                        <div id="form_status"></div>
                        <div class="contact-form">
                            <div wire:poll.15000ms>
                                <h2>Number of Products: <span wire:poll="updateProductCount">{{ $productCount }}</span>
                                </h2>
                            </div>

                            <form wire:submit.prevent="submit" style="text-align: right">
                                <div>
                                    <input type="text" id="name" wire:model="name" style="width: 100%"
                                        placeholder="Enter product name">
                                    @error('name') <span class="error">{{ $message }}</span> @enderror
                                </div>





                                <p style="display:flex">
                                <div>
                                    <input type="number" id="quantity" style="width: 49%" wire:model="quantity"
                                        placeholder="Enter quantity">
                                    @error('quantity') <span class="error">{{ $message }}</span> @enderror



                                    <input type="number" id="price" style="width: 49%" wire:model="price" step="0.01"
                                        placeholder="Enter price">
                                    @error('price') <span class="error">{{ $message }}</span> @enderror
                                </div>
                                </p>
                                <div>
                                    <input type="file" id="imagepath" style="width:100%" wire:model="imagepath"
                                        placeholder="Enter image path">
                                    @error('imagepath') <span class="error">{{ $message }}</span> @enderror
                                </div>
                                <p>
                                <div>
                                    <textarea id="description" wire:model="description" style="width: 100%"
                                        placeholder="Enter product description"></textarea>
                                    @error('description') <span class="error">{{ $message }}</span> @enderror
                                </div>

                                </p>
                                <p>
                                <div>
                                    <select id="category_id" style="width: 100%" wire:model="category_id">
                                        <option value="">Select category</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <span class="error">{{ $message }}</span> @enderror
                                </div>

                                </p>
                                <button type="submit" style="width: 25%">Add Product</button>
                            </form>


                            @if (session()->has('message'))
                            <div>{{ session('message') }}</div>
                            @endif

                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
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

            {{--@livewire('add-product-form')--}}

              <div class="row product-lists">
                @if(isset($products) && $products->isNotEmpty())
                    @foreach ($products as $item)
                        <div class="col-lg-4 col-md-6 text-center _{{ $item->category_id }}">
                            <div class="single-product-item">
                                <div class="product-image">
                                    <a href="/productsn/{{ $item->id }}">
                                        <img style="max-height: 250px !important; min-height: 250px !important"
                                             src="{{ asset($item->imagepath) }}" alt="">
                                    </a>
                                </div>
                                <h3>{{ $item->name }}</h3>
                                <p class="product-price"><span>price</span> {{ $item->price }} </p>
                                <p class="product-price"><span>quantity</span> {{ $item->quantity }} </p>
    
                                @if (array_key_exists($item->id, $cart))
                                    <p class="cart-quantity">In Cart: {{ $con[$item->id] }}</p>
                                    <button wire:click="incrementQuantity({{ $item->id }})">+</button>
                                    <button wire:click="decrementQuantity({{ $item->id }})">-</button>
                                    <button wire:click="removeFromCart({{ $item->id }})">Remove from Cart</button>
                                @else
                                    @if(!$cartProducts->contains('id', $item->id))
                                        <button wire:click="addProductToCart({{ $item->id }})">Add to Cart</button>
                                    @endif
                                @endif
    
                                @if (Auth::user() && Auth::user()->role == 'admin')
                                    <p class="mt-5">
                                        <a href="/removeproduct/{{ $item->id }}" class="btn btn-danger">
                                            <i class="fas fa-trash"></i> حذف المنتج
                                        </a>
                                        <a href="/editproduct/{{ $item->id }}" class="btn btn-success">
                                            <i class="fas fa-edit"></i> تعديل المنتج
                                        </a>
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <p>No products available</p>
                @endif




            </div>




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
</div>