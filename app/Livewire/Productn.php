<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\product;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;



class Productn extends Component
{
    public $product;
    public $relatedImages;
    public $productid;
    
    public $cart = []; // Array to hold cart items
    public $con = [];

    public function mount($productid)
    {
        $this->productid = $productid;

        $this->product = Product::with('Category', 'ProductPhoto')->find($productid);

        if ($this->product) {
            $this->relatedImages = Product::where('category_id', $this->product->category_id)
                ->where('id', '!=', $productid)
                ->inRandomOrder()
                ->limit(3)
                ->get();
        } else {
            $this->relatedImages = collect(); // Empty collection if no product found
        }
       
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
    
            if (!auth()->check()) {
                // Redirect to login page if not authenticated
                return redirect()->route('login')->with('error', 'You need to be logged in to add items to your cart.');
            }
        
            // Retrieve the authenticated user's ID
            $user_id = auth()->user()->id;
        
            // Find the cart item for the given product and user
            $cartItem = Cart::where('user_id', $user_id)
                            ->where('prodcut_id', $productid)
                            ->first();
    
    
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
        return view('livewire.productn', [
            'product' => $this->product,
            'relatedImages' => $this->relatedImages,'cartProducts' => Cart::where('user_id', Auth::id())->get()
        ]);
    }
}
