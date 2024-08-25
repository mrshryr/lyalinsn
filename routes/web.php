<?php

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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ActiveUserController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\NewPasswordController;
use App\Http\Controllers\PasswordResetTokenController;
use App\Http\Controllers\PasswordResetStoreController;
use App\Http\Controllers\PasswordResetCreateController;
use App\Http\Controllers\PasswordResetEmailController;






Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
////uqu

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

//filament
Route::get('/test-log', function () {
    Log::info('This is a test log message.');
    return 'Log message recorded.';
});

Route::get('/test-config', function () {
    $tableName = config('filament-user-activity.table.name');
    if ($tableName) {
        echo "Table Name: " . $tableName . "<br>";
        $data = DB::table($tableName)->get();
        echo "<pre>";
        print_r($data);
        echo "</pre>";
    } else {
        echo "Table name configuration not set.";
    }
});


Route::get('/active-users', [ActiveUserController::class, 'index']);




Route::get('/opinion/{category_id}', [OpinionController::class, 'show'])->name('opinion.route');


///
// Ensure no other route has the name 'password.request'
// Rename conflicting routes
// Define routes
// Check for duplicates or similar names
//Route::get('password/reset', [PasswordResetController::class, 'showResetForm'])->name('password.reset.form');
//Route::post('password/reset', [PasswordResetStoreController::class, 'reset'])->name('password.reset.update');

// Check for conflicting names here too

Route::get('password/reset', [
    'as' => 'password.request',
    'uses' => 'App\Http\Controllers\Auth\ForgotPasswordController@showLinkRequestForm'
]);

Route::post('password/reset', [
    'as' => 'password.reset.update',
    'uses' => 'App\Http\Controllers\Auth\ResetPasswordController@reset'
]);

Route::get('password/reset/{token}', [
    'as' => 'password.reset.form',
    'uses' => 'App\Http\Controllers\Auth\ResetPasswordController@showResetForm'
]);

// Forgot password email route
Route::post('password/email', [
    'as' => 'password.email',
    'uses' => 'App\Http\Controllers\Auth\PasswordResetEmailController@sendResetLinkEmail'
]);


// Password reset request form route


// Password reset with token route
Route::get('password/reset/{token}', [
    'as' => 'password.reset.token',
    'uses' => 'App\Http\Controllers\Auth\ResetPasswordController@showResetForm'
]);

// Password reset store route


Route::post('my-custom-password/email', [
    'as' => 'my-custom.password.email',
    'uses' => 'App\Http\Controllers\Auth\PasswordResetEmailController@sendResetLinkEmail'
]);

Route::get('my-custom-password/reset', [
    'as' => 'my-custom.password.request',
    'uses' => 'App\Http\Controllers\Auth\PasswordResetController@showResetForm'
]);

//Route::get('my-custom-password/reset', [PasswordResetController::class, 'showResetForm'])->name('my-custom.password.reset.form');
//Route::post('my-custom-password/reset', [PasswordResetStoreController::class, 'reset'])->name('my-custom.password.reset.update');



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});