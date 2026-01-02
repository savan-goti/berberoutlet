<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Stripe\Charge;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Stripe\StripeClient;

class HomeController extends Controller
{
    use ResponseTrait;

    public function index(){
        $data['categoryList'] = Category::all()->take(6);
        $data['productList'] = Product::all()->take(5);
        return view('user.pages.index',$data);
    }

    public function collections($slug){
        $category = Category::where('slug','=',$slug)->first();
//        $productList = Product::where('category_id','=',$category->id)->get();

        $productList = Product::where('category_id','=',$category->id)->paginate(15);
//        dd($productList);
        $data = [
            'category' => $category,
            'productList' => $productList,
        ];
        return view('user.pages.collections', $data);
    }

    public function collection($slug,$color)
    {
        $rowData = Product::where('slug','=',$slug)->first();
        $variant = ProductVariant::findOrFail(base64_decode($color));

        if(!$rowData || !$variant){
            return redirect()->route('home');
        }

        $productList = Product::where('category_id','=',$rowData->category->id)->where('id','!=',$rowData->id)->take(6)->get();

        $data = [
            'rowData' => $rowData,
            'variantData' => $variant,
            'productList' => $productList,
        ];

        return view('user.pages.collection', $data);
    }

    public function cart(){
        return view('user.pages.cart');
    }

    public function cartModal()
    {
        return view('user.pages.cartModal');
    }

    public function addToCart(Request $request)
    {
        try {
            DB::beginTransaction();

            $id = $request->id;
            $productVariant = ProductVariant::where('id','=',$id)->first();
            $product = Product::where('id','=',$productVariant->product_id)->first();

            $cart = session()->get('cart', []);

            if(isset($cart[$id])) {
                $cart[$id]['quantity']++;
            } else {
                $cart[$id] = [
                    "name" => $product->name,
                    "categoryName" => $product->category->name,
                    "quantity" => 1,
                    "price" => $request->price,
                    "image" => $request->image,
                    "data" => [
                        'tassels' => $request->tassels,
                        'is_pile' => $request->is_pile,
                        'product' => $product,
                    ]
                ];
            }

            session()->put('cart', $cart);

            DB::commit();
            return $this->sendResponse('Product added to cart successfully!',['total_product'=>count(session('cart'))]);

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    public function updateCart(Request $request)
    {
        try {
            DB::beginTransaction();

            if(!$request->id && !$request->quantity) {
                return $this->sendError('Something went wrong.');
            }

            $cart = session()->get('cart');
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);

            DB::commit();
            return $this->sendSuccess('Cart updated successfully!');

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    public function removeFromCart(Request $request)
    {
        try {
            DB::beginTransaction();

            if(!$request->id) {
                return $this->sendError('Something went wrong.');
            }

            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            DB::commit();
            return $this->sendResponse('Product removed successfully!',['total_product'=>count(session('cart'))]);

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    public function about()
    {
        return view('user.pages.about');
    }

    public function checkout()
    {
        return view('user.pages.checkout');
    }

    public function checkoutAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'postcode' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'tc' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendValidationError($validator->errors());
        }

        $userData = User::find($request->user_id);
        if(!$userData){
            return $this->sendError('login is required.');
        }
        if(!$request->variantId){
            return $this->sendError('Product not found.');
        }

        try {
            $saveData = [
                'user_id'       => Auth::guard('web')->user()->id,
                'first_name'    => $request->first_name,
                'last_name'     => $request->last_name,
                'companyName'   => $request->companyName,
                'country'       => $request->country,
                'houseNo'       => $request->houseNo,
                'address'       => $request->address,
                'city'          => $request->city,
                'postcode'      => $request->postcode,
                'phone'         => $request->phone,
                'email'         => $request->email,
                'subscribe'     => $request->subscribe??0,
                'orderNotes'    => $request->orderNotes,
                'quantity'      => $request->quantity,
                'price'         => $request->price,
//                'discountCode'  => $request->discountCode,
                'tc'            => $request->tc,
                'date'          => date('Y-m-d H:i:s'),
            ];
            $productVariants = [];
            foreach ($request->variantId as $key => $var){
                $productVariants[] = [
                    'id' => $var,
                    'quantity' => $request->variantQuantity[$key],
                    'price' => $request->variantPrice[$key],
                    'tassels' => $request->tassels[$key],
                    'is_pile' => $request->is_pile[$key],
                ];
            }
            $saveData['productVariants'] = json_encode($productVariants);
            $order = Order::create($saveData);

            DB::commit();
            session()->forget('cart');
            $data = [
                'order_id'=>$order->id,
                'price'=>$request->price,
                'email'=>$request->email,
                'phone'=>$request->phone,
                'name' => $request->first_name.' '.$request->last_name,
                'address' => (isset($request->houseNo)?$request->houseNo.', ':'').$request->address,
            ];
            return $this->sendResponse('Order Received successfully!',$data);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    public function stripePayment(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        Stripe::setApiVersion('2024-10-28.acacia;custom_checkout_beta=v1');

        try {
            $order_id = $request->order_id;
            $price = $request->price;
            $email = $request->email;
            $phone = $request->phone;
            $name = $request->name;
            $address = $request->address;
            $payment_method = $request->payment_method;

            $paymentIntent = PaymentIntent::create([
                'amount' => $price * 100, // Convert to cents
                'currency' => 'usd',
                'payment_method' => $payment_method,
                'confirmation_method' => 'automatic', // Manual confirmation for full control
                'confirm' => true,
                'payment_method_types' => ['card'], // Allow only card payments
                'description' => 'Product purchase - Order #'.$order_id, // Add a relevant description
                'metadata' => [
                    'order_id' => 0,
                    'email' => $email,
                    'name' => $name,
                    'address' => $address
                ],
                'shipping' => [
                    'name' => $name,
                    'address' => [
                        'line1' => $address,
                        'country' => 'US'
                    ],
                    'phone' => $phone
                ]
            ]);
            $data = [
                'clientSecret' => $paymentIntent->client_secret,
                'paymentId' => $paymentIntent->id,
                'order_id' => $order_id,
            ];
            return $this->sendResponse('Order Received successfully!',$data);
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function paypalPayment(Request $request)
    {
        dd($request);
    }

    public function updateOrder(Request $request)
    {
        $order = Order::find($request->order_id);
        if ($order) {
            $order->update(['paymentStatus' => 'COMPLETED','payment_id'=>$request->payment_id]);
        }
        return $this->sendSuccess('Order updated successfully!');
    }

    public function orderTracking()
    {
        $user_id = Auth::guard('web')->user()->id;
        $orderData = Order::where('user_id','=',$user_id)->get();

        $data = [
          'orderData' => $orderData,
        ];

        return view('user.pages.order-tracking',$data);
    }

    public function contact()
    {
        return view('user.pages.contact');
    }

    public function product(){
        return view('user.pages.product');
    }

    public function profile(){
        return view('user.pages.profile');
    }
}
