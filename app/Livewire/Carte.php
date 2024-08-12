<?php

namespace App\Livewire;

use App\Models\Cart;
use App\Models\Order;
use App\Models\product;
use App\Models\orderdetails;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

use Livewire\Component;

class Carte extends Component
{

    public $cartProducts;
    public $totalPrice;
    public $cart = [];
    public $con = [];

    public function mount()
    {
        $this->updateCart();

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

    public function render()
    {
        return view('livewire.carte');
    }

    public function updateCart()
    {
        $user_id = auth()->user()->id;
        $this->cartProducts = Cart::with('product')->where('user_id', $user_id)->get();


        $this->calculateTotal();
        $this->calculateTotal();
    }

    private function calculateTotal()
    {
       
        $this->totalPrice = 0;
        foreach ($this->cartProducts as $item) {
            $this->totalPrice += $item->quantity * $item->product->price;
            
        }

    }

    

    public function increaseQuantity(int $productid)
    {
        $cartItem = Cart::find($productid);
        $cartItem->quantity++;
        $cartItem->save();
        $this->con[$productid] = $cartItem->quantity;
        $this->updateCartSession();
        $this->updateCart(); // Update cart items after removal
        $this->calculateTotal(); // Recalculate total price
    }

    public function decreaseQuantity($productid)
    {
        $user_id = auth()->user()->id;
        $cartItem = Cart::find($productid);
        if ($cartItem) {
        if ($cartItem->quantity > 1) {
            $cartItem->quantity -= 1;
            $cartItem->save();
            $this->con[$productid] = $cartItem->quantity;
            $this->updateCartSession();
            $this->updateCart(); // Update cart items after removal
            $this->calculateTotal(); // Recalculate total price
        } //else {
           // $cartItem->delete();
            //unset($this->cart[$productid]);
           // unset($this->con[$productid]);
           // $this->updateCartSession();
           // $this->updateCart(); // Update cart items after removal
           // $this->calculateTotal(); // Recalculate total price
       // }
        
    }

}

    public function delete(int $productid)
    {
       $user_id = auth()->user()->id;
        Cart::where('user_id', $user_id)
           ->where("prodcut_id", $productid) // Corrected 'prodcut_id' to 'product_id'
            ->delete();
        unset($this->cart[$productid]);
        unset($this->con[$productid]);
        $this->updateCartSession();
        $this->updateCart(); // Update cart items after removal
        $this->calculateTotal(); // Recalculate total price
    }

    public function removeFromCart(int $productid)
    {
        // Implement logic to remove product from cart
        $user_id = auth()->user()->id;
        Cart::where('user_id', $user_id)
            ->where("prodcut_id", $productid)
            ->delete();
            

            unset($this->cart[$productid]);
            unset($this->con[$productid]); 
            $this->updateCartSession();
            $this->updateCart(); // Update cart items after removal
            $this->calculateTotal(); // Recalculate total price
    }

    public function removeFromCartFromAddProductForm($productid)
    {
        $this->removeFromCart($productid);
        $this->updateCartSession();
        $this->updateCart(); // Update cart items after removal
        $this->calculateTotal(); // Recalculate total price
    }



    ///test





}
