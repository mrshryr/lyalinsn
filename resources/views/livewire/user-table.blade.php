<div>
    {{--<a href="/addproduct" class="btn btn-primary mt-2 mb-2 w-20">
        <i class="fas fa-plus"></i>
        اضافة المنتج
    </a>
    <p>--}}
    
    <div class="mb-3" style="width: 40%">
        <div>
            <input wire:model.live="search" class="form-control" type="search" placeholder="search" aria-label="search">
            
        </div>
    </div>
    
    
    
    <table style="width: 60%;" class="table table-bordered">
       
        <tbody>
            @foreach ($Products as $product)
                <tr>
                    <td class="product-name"><a href="/productsn/{{ $product->id }}">{{ $product->name }}</td>
                    <td>
                        <img src="{{ asset($product->imagepath) }}" style="width: 100px !important; height: 100px !important;">

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
</div>