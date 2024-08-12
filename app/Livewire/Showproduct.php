<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Livewire\WithPagination;
use App\Models\Cart;
use App\Models\Category;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class Showproduct extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $name, $price, $imagepath, $description,
    $quantity, $category_id, $count, $productCount, $categories, $user_id, $result, $productid;
    public $addedToCart = [];
    //public $products;
    public $purchasedProducts = [];
    public $cart = []; // Array to hold cart items
    public $con = [];
    public $categoryId;
    

    public function mount($categoryId)
    {
        $this->categoryId = $categoryId;
        $this->loadCart();
    }

 
 
    public function loadCart()
    {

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

    public function removeProduct($productid = null)
    {
        if ($productid) {
            $currentproduct = product::find($productid);
            $currentproduct->delete();
          
        } else {
            abort(403);


        }
    }

   

 

    public function render()
    {
        \Log::info('Category ID in render: ' . $this->categoryId);

        $products = $this->categoryId 
            ? Product::where('category_id', $this->categoryId)->paginate(6)
            : Product::paginate(2);

        \Log::info('Products in render: ', $products->toArray());

        return view('livewire.showproduct', [
            'products' => $products,
            'cartProducts' => Cart::where('user_id', Auth::id())->get(),
        ]);
    }
    
    
}
