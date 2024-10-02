<?php

use App\Events\MessageSent;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FirstController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\cartController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\CarrtController;
use App\Http\Controllers\categorController;
use App\Http\Controllers\Prods;
use App\Http\Controllers\prod;
use App\Http\Controllers\Review;
use Illuminate\Http\Request;
use App\Http\Middleware\AdminMiddleware;
use App\Models\category;
use App\Models\product;
use App\Models\Cart;
use App\Http\Controllers\LocalizationController;
use App\Http\Middleware\Customauth;
use App\Http\Middleware\CheckRoleMiddleware;
use App\Http\Middleware\SetLocale;
use App\Livewire\Counter;
use App\Livewire\UserTable;
use App\Livewire\AddProductForm;
use App\Livewire\EditUserForm;
use App\Livewire\Massage;
use App\Livewire\Test;
use App\Livewire\CreatePost;
use App\Livewire\FeedbackForm;
use App\Livewire\ShowPost;
use App\Livewire\Poss;
use App\Livewire\Carte;
use App\Livewire\CreatePostTest;
use App\Livewire\Prodapp;
use App\Livewire\Categor;
use App\livewire\Showproduct;
use App\Livewire\Productn;
use App\Livewire\Productphots;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UquController;
use App\Http\Controllers\OpinionController;
use App\Livewire\CategoryProducts;
use App\Livewire\CategoriesList;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\FirebaseChatController;
use Kreait\Firebase\Factory;
use Illuminate\Support\Facades\Auth;
use App\Helpers\FirebaseHelper;


Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/', function () {
    return view('welcome');
});

//firebase
Route::get('/productse', [ProductController::class, 'index']);


Route::get('/dashboard', function () {
    return view('dashboard', [
        'users' => User::whereNot('id', auth()->id())->get()
    ]);
})->middleware(['auth'])->name('dashboard');

//Route::post('/messages/{friend}', [ChatController::class, 'store']);
//Route::get('/messages/{friend}', [ChatController::class, 'index']);
/////////////

// Chat view route
Route::get('/chat/{friend}', function (User $friend) {
    return view('chat', ['friend' => $friend]);
})->middleware(['auth'])->name('chat');

// Get messages between the authenticated user and a friend
//Route::get('/messages/{friend}', function (User $friend) {
   // $firebase = (new Factory)
      //  ->withServiceAccount(base_path('/messages-f341a-firebase-adminsdk-yzmuq-4f4b03f016.json'))
       // ->withDatabaseUri('https://messages-f341a-default-rtdb.asia-southeast1.firebasedatabase.app/')
       // ->createDatabase();

          // Determine a consistent chat path based on user IDs
         // $chatId = auth()->id() < $friend->id ? auth()->id() . '_' . $friend->id : $friend->id . '_' . auth()->id();
         // $messagesRef = $firebase->getReference('chat-messages/' . $chatId);
          
          // Retrieve messages ordered by timestamp
         // $messages = $messagesRef->orderByChild('message')->getValue();
      
        //  return response()->json($messages);
     // })->middleware(['auth']);

// Send a message to the specified friend
Route::post('/messages/{friend}', function (User $friend) {
    $firebase = (new Factory)
    ->withServiceAccount(base_path('/messages-f341a-firebase-adminsdk-yzmuq-4f4b03f016.json'))
    ->withDatabaseUri('https://messages-f341a-default-rtdb.asia-southeast1.firebasedatabase.app/')
        ->createDatabase();

        $currentUserId = auth()->id();
        $friendId = $friend->id;
        $chatId = $currentUserId < $friendId ? "{$currentUserId}_{$friendId}" : "{$friendId}_{$currentUserId}";
    
        // Define the Firebase database reference path
        $messagesRef = $firebase->getReference('chat-messages/' . $chatId);
    
        // Create a new message payload
        $newMessage = [
            'sender_id' => $currentUserId,
            'receiver_id' => $friendId,
            'message' => request('message'),
            'timestamp' => time()
        ];
    
        // Push the new message to Firebase
        $messagesRef->push($newMessage);
    
        // Return the new message in a JSON response
        return response()->json($newMessage);
    })->middleware(['auth']);
require __DIR__ . '/auth.php';


// Retrieve all chat messages between the current user and a friend from Firebase
Route::get('/messages/{friend}', [FirebaseChatController::class, 'getChatMessages'])
->middleware(['auth']);

// Store a new chat message in Firebase and broadcast it to other users
//Route::post('/messages/{friend}', [FirebaseChatController::class, 'storeChatMessage'])
//->middleware(['auth']);

// Include authentication routes
//Route::get('/messages/{friendId}', [ChatController::class, 'getMessages']);

//Route::post('/broadcasting/auth', function () {
  //  return Broadcast::auth(request());
//})->middleware('auth');

//Route::get('/chat/{friend}', function (User $friend) {
// return view('chat', [
//    'friend' => $friend
//]);
//})->middleware(['auth'])->name('chat');

//Route::get('/messages/{friend}', function (User $friend) {
//return ChatMessage::query()
// ->where(function ($query) use ($friend) {
//    $query->where('sender_id', auth()->id())
//      ->where('receiver_id', $friend->id);
//  })
//   ->orWhere(function ($query) use ($friend) {
//      $query->where('sender_id', $friend->id)
//          ->where('receiver_id', auth()->id());
//  })
// ->with(['sender', 'receiver'])
// ->orderBy('id', 'asc')
// ->get();
//})->middleware(['auth']);

//Route::post('/messages/{friend}', function (User $friend) {
//   $message = ChatMessage::create([
//      'sender_id' => auth()->id(),
//      'receiver_id' => $friend->id,
//      'text' => request()->input('message')
//  ]);

//  broadcast(new MessageSent($message));

//   return  $message;
//});

//Route::post('/messages/{friend}', [ChatController::class, 'store'])
//  ->middleware(['auth']);





Route::get('/uqu', [UquController::class, 'Uqu']);
////uqu
Route::get('/', [FirstController::class, 'MainPage']);

Route::get('/product/{catid?}', [FirstController::class, 'GetCategoryProducts']);
Route::get('/category', [FirstController::class, 'GetAllCategorywithProducts']);


Route::get('/addproduct', [ProductController::class, 'AddProduct'])->middleware(Customauth::class);
Route::get('/editproduct/{productid?}', [ProductController::class, 'EditProducts']);
//Route::get('/editproduct/{productid?}', [ProductController::class, 'EditProducts']);


Route::get('/removeproduct/{productid?}', [ProductController::class, 'RemoveProducts']);
Route::post('/storeproduct', [ProductController::class, 'StoreProduct']);

Route::get('/reviews', [Review::class, 'Reviews']);
Route::post('/storeReview', [Review::class, 'storeReview']);
Route::post('/search', [FirstController::class, 'Search']);


Route::get('/ProductsTable', [ProductController::class, 'ProductsTable'])->middleware('auth');
Route::get('/Products', [ProductController::class, 'Products']);
Route::get('/AddImages/{productid}', [ProductController::class, 'AddImages']);
Route::get('/removeproductimage/{imageid}', [ProductController::class, 'removeproductimage']);
Route::post('/storeproductimage', [ProductController::class, 'storeproductimage']);
Route::get('/productima/{productid}', [ProductController::class, 'productima']);



Route::get('/ordersa', [cartController::class, 'Ordersa'])->middleware('auth');
Route::post('/StoreOrder', [cartController::class, 'StoreOrder']);
Route::get('/cart', [cartController::class, 'cart'])->middleware('auth');
Route::get('/completeorder', [cartController::class, 'completeorder'])->middleware('auth');
Route::get('/Previouseorder', [cartController::class, 'Previouseorder'])->middleware('auth');

//Route::post('/addproducttocart', [CartController::class, 'Addproducttocart']);
Route::get('/addproducttocart/{productid}', function ($productid) {

    $user_id = auth()->user()->id;

    $result = Cart::where('user_id', $user_id)->where("prodcut_id", $productid)->first();

    if ($result) {
        $result->quantity += 1;
        $result->save();

    } else {

        $newcart = new Cart();
        $newcart->prodcut_id = $productid;
        $newcart->user_id = $user_id;
        $newcart->quantity = 1;
        $newcart->save();

    }
    return redirect('/product')->with('success', 'Item added to cart successfully.');



})->middleware('auth');

Route::get('/removecart/{cartid?}', [cartController::class, 'RemoveCart']);


Route::resource('photos', PhotoController::class);

// routes/web.php

Route::post('/lang', function (Request $request) {

    session()->put('locale', $request->locale);


    return redirect()->back();
})->name('setLocale');


Route::get('/ss', function () {


    return view('ss');
});


//Route::get('/admin', function () {

//return "admin panel";
//})->middleware(CheckRoleMiddleware::class);


//livewire
Route::get('/Prod', [prod::class, 'Prod']);
Route::get('/prods/{categoryId?}', [Prods::class, 'prods'])->name('category.products');
Route::get('/categor', [categorController::class, 'Categor']);
Route::get('/carrt', [CarrtController::class, 'Carrt'])->middleware('auth');
Route::get('/productsn/{productid}', [categorController::class, 'Productsn']);
//

Route::get('/counter', Counter::class);

Route::get('/productn/{productid}', Productn::class);
Route::get('/productphots/{productid}', productphots::class);


//Route::get('/users', UserTable::class);
Route::get('/users', UserTable::class);
Route::get('/Massage', Massage::class);
Route::get('/Carte', Carte::class)->middleware('auth');

Route::get('/AddProductForm', AddProductForm::class);


Route::get('/test', Test::class);
Route::get('/createPost', CreatePost::class);
Route::get('/poss', Poss::class);
Route::get('/categorr', Categor::class);


Route::get('/Prodapp', Prodapp::class);
Route::get('/showproduct/{categoryId}', Showproduct::class);

//test

Route::get('/categories', CategoriesList::class)->name('categories');
//Route::get('/category/{categoryId}', CategoryProducts::class)->name('category.products');
//


Route::get('/posts', ShowPost::class);

//Route::middleware('auth')->patch('/createPost/{post}', [CreatePost::class, 'update'])->name('posts.update');



Route::get('/createPostTest', CreatePostTest::class);
Route::get('/FeedbackForm', FeedbackForm::class);

Route::get('/users', [UserController::class, 'index'])->name('users.index');

Route::get('/edit-user/{userId}', EditUserForm::class)->name('edit-user');

//filament
Route::get('/create-product', function () {
    $newProduct = Product::create([
        'name' => 'New Product',
        'description' => 'Product Description',
        'price' => 99.99,
        'imagepath' => 'path/to/image.jpg', // Replace with the actual image path
    ]);

    echo 'Created Product: ' . $newProduct->name . PHP_EOL;
});

Route::get('/update-product/{id}', function ($id) {
    $existingProduct = Product::find($id);

    if ($existingProduct) {
        $existingProduct->update([
            'name' => 'Updated Product',
            'description' => 'Updated Description',
            'price' => 89.99,
            'imagepath' => 'path/to/updated_image.jpg', // Replace with the actual image path
        ]);

        echo 'Updated Product: ' . $existingProduct->name . PHP_EOL;
    } else {
        echo 'Product with ID ' . $id . ' not found.' . PHP_EOL;
    }
});


Route::get('/opinion/{category_id}', [OpinionController::class, 'show'])->name('opinion.route');


///


