<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Cart;
use App\Models\Category;
use Livewire\WithFileUploads;
use Livewire\Component;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class AddProductForm extends Component
{
    public $name, $price, $imagepath, $description,
    $quantity, $category_id, $count, $productCount, $categories, $user_id, $result, $productid;
    public $addedToCart = [];
    public $products;
    public $purchasedProducts = [];
    public $cart = []; // Array to hold cart items
    public $con = [];
    use WithFileUploads;
    public function mount()
    {
        $this->categories = Category::all();
        $this->products = Product::all();

       //$this->cart = Session::get('cart', []);

        $this->products = Product::all();
        $user_id = Auth::id();
        $cartItems = Cart::where('user_id', $user_id)->get();
        foreach ($cartItems as $item) {
            $this->cart[$item->prodcut_id] = $item;
            $this->con[$item->prodcut_id] = $item->quantity;
        }
    }

    protected function updateCartSession()
    {
        session(['cart' => $this->cart]);
        session(['con' => $this->con]);
    }

   
    public function rules()
    {
        return [
            'name' => 'required|max:255',
            'price' => 'required',
            'imagepath' => 'required|image|max:1024', // Ensure 'imagepath' is validated
            'description' => 'required',
            'quantity' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
        ];
    }
    public function submit()
    {
        $data = $this->validate();
        $imagename = time() . '_' . $this->imagepath->getClientOriginalName();
        //dd(public_path('images', $imagename));
        $this->imagepath->storePubliclyAs('images', $imagename, 'public');
        $data['imagepath'] = '/images/' . $imagename;
        $data['price'] = $this->price;
        $data['description'] = $this->description;
        $data['quantity'] = $this->quantity;
        $data['category_id'] = $this->category_id;
        $slider = Product::create($data);

        $this->reset(['name', 'price', 'imagepath', 'description', 'quantity', 'category_id']);
    }

    public function delete($id)
    {
        $products = Product::where('id', $id)->first();
        $products->delete();
    }



   



    public function decrementQuantity(int $productid)
{
    $user_id = auth()->user()->id;
    $cartItem = Cart::where('user_id', $user_id)->where('prodcut_id', $productid)->first();

   
    if ($cartItem) {
        if ($cartItem->quantity > 1) {
            $cartItem->quantity -= 1;
            $cartItem->save();
            $this->con[$productid] = $cartItem->quantity; // Update displayed quantity
        } else {
            // Remove item from cart if quantity drops to zero
            $cartItem->delete();
            unset($this->cart[$productid]);
            unset($this->con[$productid]); // Remove quantity from displayed array
        }
    }

    // Update cart in session
    $this->updateCartSession();
}
public function addProductToCart  (int $productid)
    {

        $user_id = auth()->user()->id;

        $cartItem = Cart::where('user_id', $user_id)->where("prodcut_id", $productid)->first();


        if ($cartItem) {
            $cartItem->quantity++;
            $cartItem->save();
            $this->con[$productid] = $cartItem->quantity;
        } else {
            $cartItem = new Cart();
            $cartItem->prodcut_id = $productid;
            $cartItem->user_id = $user_id;
            $cartItem->quantity = 1;
            $cartItem->save();
            $this->cart[$productid] = $cartItem; // Update cart array
            $this->con[$productid] = 1; 
        }
        //$this->cart[$productid] = true;

        // Save $cart in session
        $this->updateCartSession();
       
   
   
   }

    public function incrementQuantity(int $productid)
    {
        $user_id = auth()->user()->id;
        $cartItem = Cart::where('user_id', $user_id)->where('prodcut_id', $productid)->first();
    
        if ($cartItem) {
            $cartItem->quantity += 0;
            $cartItem->quantity ++;
            $cartItem->save();
            $this->con[$productid] = $cartItem->quantity; // Update displayed quantity
            $this->updateCartSession();
        }
    
        // Update cart in session
       
        
    }

  

 
    public function removeFromCart(int $productid)
    {
        // Implement logic to remove product from cart
        $user_id = auth()->user()->id;
        Cart::where('user_id', $user_id)
            ->where("prodcut_id", $productid)
            ->delete();

            unset($this->cart[$productid]);

            // Save $cart in session
            Session::put('cart', $this->cart);
    }


    


    public function render()
    {
        $products = product::all();
        //$user_id = auth()->user()->id;
       // $this->cartProducts = Cart::with('product')->where('user_id', $user_id)->get();
        return view('livewire.add-product-form', [
            'cartProducts' => Cart::where('user_id', Auth::id())->get(),
        ]);
    }

   

    public function updateProductCount()
    {
        $this->productCount = Product::count();
    }
}