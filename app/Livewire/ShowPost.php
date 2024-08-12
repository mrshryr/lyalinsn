<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;
use App\Models\Cart;
use Illuminate\Support\Facades\Session;
class ShowPost extends Component
{
   
   
    public $cartProductss;
    public $totalPrice;
    public $cart = [];
    public $con = [];

    public function mount()
    {
        $this->updateCart();

        $this->cart = Session::get('cart', []);

        foreach ($this->cart as $productid => $cartItem) {
            if (is_array($cartItem) && array_key_exists('quantity', $cartItem)) {
                $this->con[$productid] = $cartItem['quantity'];
            } elseif (is_object($cartItem) && isset($cartItem->quantity)) {
                $this->con[$productid] = $cartItem->quantity;
            } else {
                // Default value if quantity is not valid
                $this->con[$productid] = 0;
            }
        }

    }

    protected function updateCartSession()
    {
        Session::put('cart', $this->cart);
        
    }


    public function updateCart()
    {
        $user_id = auth()->user()->id;
        $this->cartProductss = Cart::with('product')->where('user_id', $user_id)->get();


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

   // public function delete($itemId)
    //{
    //    $user_id = auth()->user()->id;
     //   Cart::where('user_id', $user_id)
     //       ->where("prodcut_id", $itemId) // Corrected 'prodcut_id' to 'product_id'
       //     ->delete();
      //  unset($this->cart[$itemId]);
       // unset($this->con[$itemId]);
      //  $this->updateCartSession();
  //  }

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

    public function render()
    {
        return view('livewire.removeproduct');
    }
}
