@extends('user.master')
@section('title','checkout')
@section('style')
    <style>
        .hidden { display: none; }
    </style>
@endsection
@section('main')

    <div class="w-full border-t border-t-[#00000033]">
        <div class="max-w-[1440px] w-full mx-auto">
            <div class="px-8 py-[18px] flex gap-1.5">
                <a href="{{ route('home') }}"><img src="{{asset('assets/user/images/home.png')}}" class="w-4 h-4 cursor-pointer" alt /></a>
                <div class="dm-sans-8 text-xs text-[#1A1817] w-fit mt-[1px]">
                    <span class="">/ <a href="{{ route('cart') }}"> &nbsp;Cart &nbsp; </a></span><span> / Checkout</span>
                </div>
            </div>
            <div class="mt-3 md:mb-[51px] mb-8 text-center dm-serif-display-regular text-[#1A1817] lg:text-[40px] text-3xl">
                Checkout
            </div>
            <form method="post" id="checkoutForm">
                @csrf
                <div class="flex flex-col xl:flex-row gap-6 lg:px-[108px] px-4 xl:mb-20 mb-8">
                    <div class="w-full">
                        <div class="flex sm:flex-row flex-col justify-between gap-4 sm:items-center">
                            <div class="dm-sans-8 text-[#1A1817] text-[24px] leading-6">
                                Billing details
                            </div>
                            <div class="text-sm">
                                @if(!isset(Auth::guard('web')->user()->id))
                                    <span class="dm-sans-5 text-[#1A1817]/60">Already have an account? </span><a href="{{ route('login') }}" class="dm-sans-6 text-[#1A1817] cursor-pointer">Sign in</a>
                                @endif
                            </div>
                        </div>
                        <div class="mt-8 grid md:grid-cols-2 grid-cols-1 gap-x-6 gap-y-5">
                            <div class="flex flex-col gap-3">
                                <label for="firstName" class="dm-sans-6 text-sm text-[#1A1817]">First name *</label>
                                <input type="hidden" name="user_id" value="{{ (isset(Auth::guard('web')->user()->id))?Auth::guard('web')->user()->id:'' }}" />
                                <input type="text" name="first_name" id="first_name" placeholder="First name" value="{{ (isset(Auth::guard('web')->user()->first_name))?Auth::guard('web')->user()->first_name:'' }}" class="px-6 py-4 border border-[#1A18171A] bg-[#F0F0F0] dm-sans-6 text-sm text-[#1A1817] focus:outline-none" />
                                <label id="first_name-error" class="text-[red] error" for="first_name" style="display: none"></label>
                            </div>
                            <div class="flex flex-col gap-3">
                                <label for="lastName" class="dm-sans-6 text-sm text-[#1A1817]">Last name *</label>
                                <input type="text" name="last_name" id="last_name" placeholder="Last name" value="{{ (isset(Auth::guard('web')->user()->last_name))?Auth::guard('web')->user()->last_name:'' }}" class="px-6 py-4 border border-[#1A18171A] bg-[#F0F0F0] dm-sans-6 text-sm text-[#1A1817] focus:outline-none" />
                                <label id="last_name-error" class="text-[red] error" for="last_name" style="display: none"></label>
                            </div>
                            <div class="flex flex-col gap-3">
                                <label for="companyName" class="dm-sans-6 text-sm text-[#1A1817]">Company name (optional)</label>
                                <input type="text" name="companyName" id="companyName" placeholder="Company name" class="px-6 py-4 border border-[#1A18171A] bg-[#F0F0F0] dm-sans-6 text-sm text-[#1A1817] focus:outline-none" />
                                <label id="companyName-error" class="text-[red] error" for="companyName" style="display: none"></label>
                            </div>
                            <div class="flex flex-col gap-3 ">
                                <label for="country" class="dm-sans-6 text-sm text-[#1A1817]">Country / Region *</label>
                                <div class="border border-[#1A18171A] h-full">
                                    <select name="country" id="country" class="pl-3 pr-2 py-2.5 h-[54px] border-r-[10px] border-r-transparent focus:outline-none text-sm dm-sans-6 bg-[#F0F0F0] text-[#1A1817] w-full">
                                        <option value="India">India</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Canada">Canada</option>
                                        <option value="United States">United States</option>
                                        <option value="United Kingdom">United Kingdom</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex flex-col gap-3 md:col-span-2">
                                <label for="address" class="dm-sans-6 text-sm text-[#1A1817]">Street address *</label>
                                <div class="flex flex-col md:flex-row w-full sm:gap-6 gap-4">
                                    <input type="text" name="houseNo" placeholder="House No and Street name" class="w-full px-6 py-4 border border-[#1A18171A] bg-[#F0F0F0] dm-sans-6 text-sm text-[#1A1817] focus:outline-none" />
                                    <input type="text" name="address" id="address" placeholder="Apartment, suite, unit, etc . (Optional)" class="w-full px-6 py-4 border border-[#1A18171A] bg-[#F0F0F0] dm-sans-6 text-sm text-[#1A1817] focus:outline-none" />
                                </div>
                                <label id="address-error" class="text-[red] error" for="address" style="display: none"></label>
                            </div>
                            <div class="flex flex-col gap-3">
                                <label for="city" class="dm-sans-6 text-sm text-[#1A1817]">Town / City *</label>
                                <input type="text" name="city" placeholder="Town / City" class="px-6 py-4 border border-[#1A18171A] bg-[#F0F0F0] dm-sans-6 text-sm text-[#1A1817] focus:outline-none" />
                                <label id="city-error" class="text-[red] error" for="city" style="display: none"></label>
                            </div>
                            <div class="flex flex-col gap-3">
                                <label for="postcode" class="dm-sans-6 text-sm text-[#1A1817]">Postcode / ZIP *</label>
                                <input type="number" name="postcode" placeholder="Postcode / ZIP" class="px-6 py-4 border border-[#1A18171A] bg-[#F0F0F0] dm-sans-6 text-sm text-[#1A1817] focus:outline-none" />
                                <label id="postcode-error" class="text-[red] error" for="postcode" style="display: none"></label>
                            </div>
                            <div class="flex flex-col gap-3">
                                <label for="phone" class="dm-sans-6 text-sm text-[#1A1817]">Phone *</label>
                                <input type="number" name="phone" placeholder="Phone" value="{{ (isset(Auth::guard('web')->user()->phone))?Auth::guard('web')->user()->phone:'' }}" class="px-6 py-4 border border-[#1A18171A] bg-[#F0F0F0] dm-sans-6 text-sm text-[#1A1817] focus:outline-none" />
                                <label id="phone-error" class="text-[red] error" for="phone" style="display: none"></label>
                            </div>
                            <div class="flex flex-col gap-3">
                                <label for="email" class="dm-sans-6 text-sm text-[#1A1817]">Email address *</label>
                                <input type="email" name="email" placeholder="Email address" value="{{ (isset(Auth::guard('web')->user()->email))?Auth::guard('web')->user()->email:'' }}" class="px-6 py-4 border border-[#1A18171A] bg-[#F0F0F0] dm-sans-6 text-sm text-[#1A1817] focus:outline-none" />
                                <label id="email-error" class="text-[red] error" for="email" style="display: none"></label>
                            </div>
                            <div class="flex gap-[15px] items-center md:col-span-2">
                                <input type="checkbox" name="subscribe" value="1" id="subscribe" class="max-w-6 max-h-6 min-w-6 max-h-6" />
                                <label for="subscribe" class="dm-sans-6 text-sm text-[#1A1817]">Ship to a different address?</label>
                            </div>
                            <div class="flex flex-col gap-3 md:col-span-2">
                                <label for="notes" class="dm-sans-6 text-sm text-[#1A1817]">
                                    Order Notes (Optional)
                                </label>
                                <textarea name="orderNotes" id="orderNotes" placeholder="Notes about your order, e.g. special note for delivery." class="px-6 py-4 border border-[#1A18171A] bg-[#F0F0F0] dm-sans-6 text-sm text-[#1A1817] focus:outline-none min-h-[120px] resize-none"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white h-fit xl:min-w-[392px] xl:max-w-[392px] h-fit w-full">
                        @php
                            $total_item =  0;
                            $total_price =  '0.00';
                        @endphp
                        @if(!session('cart'))
                            <div class="p-6 flex justify-between gap-4 items-center">
                                <div class="flex gap-4">
                                    <h4>No Cart Data</h4>
                                </div>
                            </div>
                        @else
                            @foreach(session('cart') as $id => $details)
                                @php
                                    $total_item +=  $details['quantity'];
                                    $price = $details['price']*$details['quantity'];
                                    $total_price += $price;
                                @endphp
                                <div class="p-6 flex justify-between gap-4 items-center">
                                    <div class="flex gap-4">
                                        <input type="hidden" name="variantId[]" value="{{ $id }}">
                                        <input type="hidden" name="variantQuantity[]" value="{{ $details['quantity'] }}">
                                        <input type="hidden" name="variantPrice[]" value="{{ $price }}">
                                        <input type="hidden" name="tassels[]" value="{{ $details['data']['tassels'] }}">
                                        <input type="hidden" name="is_pile[]" value="{{ $details['data']['is_pile'] }}">
                                        <img src="{{ $details['image'] }}" class="h-24 w-[72px] object-cover" alt />
                                        <div class="flex flex-col gap-2">
                                            <div class="dm-serif-display-regular text-[#1A1817]">
                                                <a href="{{ route('collection',[$details['data']['product']['slug'], base64_encode($id)]) }}">{{ $details['name'] }}</a>
                                            </div>
                                            <div class="dm-sans-6 text-xs text-[#1A1817]/40">
                                                SKU: {{ $details['data']['product']['sku'] }}
                                            </div>
                                            <div class="text-xs text-[#1A1817]/80">
                                                <span class="dm-sans-5">Quantity:</span>
                                                <span class="dm-sans-8">{{ $details['quantity'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dm-sans-6 text-sm text-[#1A1817]">${{ $price }}</div>
                                </div>
                            @endforeach
                        @endif

                        <div class="w-full h-[1px] bg-[#1A18171A]"></div>
                        <div class="px-6 pb-6 pt-5">
                            <div class="flex mb-[13px] justify-between items-center">
                                <div class="dm-sans-6 text-sm text-[#1A1817]">
                                    Subtotal • {{ $total_item }} item
                                </div>
                                <div class="dm-sans-6 text-sm text-[#1A1817]">${{ $total_price }}</div>
                            </div>
{{--                            <label for="discountCode" class="dm-sans-6 text-[14px] leading-6 text-[#1A1817] divide-y-[1px] divide-[#1A18171A]">Add a discount code</label>--}}
{{--                            <div class="flex gap-4 mt-[9px]">--}}
{{--                                <input type="text" name="discountCode" id="discountCode" class="px-4 py-2.5 w-full border border-[#1A18171A] bg-white dm-sans-6 text-sm text-[#1A1817] focus:outline-none" />--}}
{{--                                <button class="bg-[#1A1817] text-white dm-sans-8 text-[14px] min-w-[72px] leading-6 py-[9px]">--}}
{{--                                    Add--}}
{{--                                </button>--}}
{{--                            </div>--}}
                        </div>
                        <div class="w-full h-[1px] bg-[#1A18171A]"></div>
                        <div class="py-5 px-6">
                            <div class="flex justify-between items-center">
                                <div class="dm-sans-7 text-sm text-[#1A1817]">Total</div>
                                <div class="dm-sans-9 text-sm text-[#1A1817]">${{ $total_price }}</div>
                                <input type="hidden" name="quantity" value="{{ $total_item }}">
                                <input type="hidden" name="price" value="{{ $total_price }}">
                            </div>
                        </div>
                        <div class="w-full h-[1px] bg-[#1A18171A]"></div>
                        <div class="px-6 pb-6 pt-[17px]">
                            <!--<div class="mb-[9px] dm-sans-6 text-[14px] leading-6 text-[#1A1817]/50">
                                Payment method:
                            </div>
                            <div class="border border-[#1A18171A] h-full relative h-[52px] mb-[19px]">
                                <select name="paymentMethod" id="paymentMethod" class="pl-3 pr-2 py-4 border-r-[10px] border-r-transparent focus:outline-none text-sm dm-sans-6 bg-white text-[#1A1817] w-full h-full">
                                    <option value="Belfius Pay Button">Belfius Pay Button</option>
                                    <option value="Mastercard">Mastercard</option>
                                    <option value="Visa">Visa</option>
                                    <option value="American Express">American Express</option>
                                </select>
                                <img src="{{asset('assets/user/images/belfius.png')}}" class="w-8 h-auto absolute right-11 top-1/2 -translate-y-1/2" alt />
                            </div>-->
{{--                            <div class="mb-6">--}}
{{--                                <div id="card-element"></div>--}}
{{--                            </div>--}}
                            <div class="dm-sans-4 text-[12px] leading-5 text-[#1A1817]/80 mb-[11px]">
                                Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our
                                <span class="cursor-pointer dm-sans-7 text-[#1A1817] underline underline-offset-4">privacy policy</span>.
                            </div>
                            <div class="mb-6">
                                <div class="flex gap-[15px] items-center">
                                    <input type="checkbox" name="tc" id="tc" value="1" class="max-w-6 max-h-6 min-w-6 max-h-6" />
                                    <label for="tc" class="dm-sans-4 text-[12px] leading-[18px] text-[#1A1817]/80">I have read and agree to the website
                                        <span class="cursor-pointer dm-sans-7 text-[#1A1817] underline underline-offset-4">Terms and Conditions</span>
                                    </label>
                                </div>
                                <label id="tc-error" class="text-[red] error text-[12px]" for="tc" style="display: none"></label>
                            </div>
                            <button type="submit" name="submit" value="submit" class=" justify-center w-full dm-sans-8 text-white bg-[#1A1817] sm:text-base text-sm sm:pt-[15px] sm:pb-[13px] pt-[11px] pb-[9px] border border-[#1A1817]" id="checkoutButton"><i class="bx bx-loader spinner me-2" style="display: none" id="checkoutBtnSpinner"></i>Checkout</button>
{{--                            <button type="button" id="openModal" class="px-6 py-2 bg-blue-600 text-white rounded-lg">Open Modal</button>--}}
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center hidden">
        <!-- Modal Content -->
        <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
            <h2 class="text-xl font-semibold mb-4">Complete Your Payment</h2>

            <!-- Payment Form -->
            <form id="payment-form">
                <div class="mb-4">
                    <label class="block text-gray-700">Card Details</label>
                    <div id="card-element" class="p-3 border border-gray-300 rounded-lg"></div>
                    <label id="cardDetails-error" class="text-[red] error" for="tc" style="display: none"></label>
                </div>

                <!-- Buttons -->
                <div class="flex justify-between">
                    <input type="hidden" class="order_id" name="order_id">
                    <input type="hidden" class="price" name="price">
                    <input type="hidden" class="email" name="email">
                    <input type="hidden" class="phone" name="phone">
                    <input type="hidden" class="name" name="name">
                    <input type="hidden" class="address" name="address">
                    <button type="button" id="closeModal" class="px-4 py-2 bg-gray-400 text-white rounded-lg">Cancel</button>
                    <button type="button" id="payWithStripe" class="px-6 py-2 bg-blue-600 text-white rounded-lg">Pay with Stripe</button>
                </div>
                <div class="mt-3">
                    <a href="#" class="block px-6 py-2 bg-yellow-500 text-white rounded-lg text-center">Pay with PayPal</a>
                </div>
            </form>
        </div>
    </div>



@endsection
@section('script')
    <script src="{{asset('assets/user/js/script.js')}}" defer></script>
    <script src="https://js.stripe.com/v3/"></script>
    <script !src="">

        // Open modal
        $("#openModal").click(function() {
            $("#paymentModal").removeClass("hidden");
        });

        // Close modal
        $("#closeModal").click(function() {
            $("#paymentModal").addClass("hidden");
            setTimeout(function () {
                window.location.href = "{{route('order.tracking')}}";
            }, 1000);
        });

        $(document).ready(function (){

            $("#checkoutForm").validate({
                rules: {
                    first_name: {
                        required: true,
                    },
                    last_name: {
                        required: true,
                    },
                    address: {
                        required: true,
                    },
                    city: {
                        required: true,
                    },
                    postcode: {
                        required: true,
                    },
                    phone: {
                        required: true,
                    },
                    email: {
                        required: true,
                        email: true,
                    },
                    tc: {
                        required: true,
                    },
                },
                messages: {
                    first_name: {
                        required: "The First Name field is required.",
                    },
                    last_name: {
                        required: "The Last Name field is required.",
                    },
                    address: {
                        required: "The address field is required.",
                    },
                    city: {
                        required: "The city field is required.",
                    },
                    postcode: {
                        required: "The postcode field is required.",
                    },
                    phone: {
                        required: "The phone field is required.",
                    },
                    email: {
                        required: "The email field is required.",
                        email: "The email must be a valid email address.",
                    },
                    tc: {
                        required: "The Terms and Conditions field is required.",
                    },
                },
                errorPlacement: function (error, element) {
                    element.after(error);
                },
                // errorClass: "text-[red]",
                submitHandler: function (form, e) {
                    e.preventDefault();
                    $.ajax({
                        url: "{{route('checkout.action')}}",
                        method: "post",
                        dataType: "json",
                        data: new FormData(form),
                        processData: false,
                        contentType: false,
                        cache: false,
                        beforeSend: function () {
                            // $('#checkoutButton').attr('disabled', true);
                            // $('#checkoutButton').addClass(['border-[#DBDBDB]','bg-[#DBDBDB]']);
                            $("#checkoutBtnSpinner").show();
                        },
                        success: function (result) {
                            sendSuccess(result.message);
                            var order_id = result.data.order_id;
                            $('#payment-form .order_id').val(result.data.order_id);
                            $('#payment-form .price').val(result.data.price);
                            $('#payment-form .email').val(result.data.email);
                            $('#payment-form .phone').val(result.data.phone);
                            $('#payment-form .name').val(result.data.name);
                            $('#payment-form .address').val(result.data.address);
                            $("#paymentModal").removeClass("hidden");
                        },
                        error: function (xhr) {
                            let data = xhr.responseJSON;
                            if (data.hasOwnProperty('error')) {
                                if (data.error.hasOwnProperty('first_name')) {
                                    $("#first_name-error").html(data.error.first_name).show();
                                }
                                if (data.error.hasOwnProperty('last_name')) {
                                    $("#last_name-error").html(data.error.last_name).show();
                                }
                                if (data.error.hasOwnProperty('address')) {
                                    $("#address-error").html(data.error.address).show();
                                }
                                if (data.error.hasOwnProperty('city')) {
                                    $("#city-error").html(data.error.city).show();
                                }
                                if (data.error.hasOwnProperty('postcode')) {
                                    $("#postcode-error").html(data.error.postcode).show();
                                }
                                if (data.error.hasOwnProperty('phone')) {
                                    $("#phone-error").html(data.error.phone).show();
                                }
                                if (data.error.hasOwnProperty('email')) {
                                    $("#email-error").html(data.error.email).show();
                                }
                                if (data.error.hasOwnProperty('tc')) {
                                    $("#tc-error").html(data.error.tc).show();
                                }
                            } else if (data.hasOwnProperty('message')) {
                                actionError(xhr, data.message)
                            } else {
                                actionError(xhr);
                            }
                        },
                        complete: function () {
                            $('#checkoutButton').attr('disabled', false);
                            $('#checkoutButton').removeClass(['border-[#DBDBDB]','bg-[#DBDBDB]']);
                            $("#checkoutBtnSpinner").hide();
                        },
                    });
                }
            });

            let stripe = Stripe("{{ config('services.stripe.key') }}");
            let elements = stripe.elements();
            let card = elements.create('card');
            card.mount('#card-element');

            document.getElementById('payWithStripe').addEventListener('click', async function(event) {
                event.preventDefault();

                let { paymentMethod, error } = await stripe.createPaymentMethod({
                    type: 'card',
                    card: card,
                });

                if (error) {
                    $('#cardDetails-error').html(error.message).show();
                    return;
                }

                let order_id = $('#payment-form .order_id').val();
                let price = $('#payment-form .price').val();
                let email = $('#payment-form .email').val();
                let phone = $('#payment-form .phone').val();
                let name = $('#payment-form .name').val();
                let address = $('#payment-form .address').val();

                let response = await fetch("{{ route('checkout.stripe.payment') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        payment_method: paymentMethod.id,
                        order_id:order_id,
                        price:price,
                        email:email,
                        phone:phone,
                        name:name,
                        address:address,
                    })
                });

                let result = await response.json();

                if (result.status == true) {
                    let check_result = await stripe.confirmCardPayment(result.data.clientSecret, {
                        payment_method: { card: card }
                    });
                    if (check_result.error) {
                        sendError(check_result.error.message);
                    } else {
                        await fetch('{{ route('update.order') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ order_id: result.data.order_id,payment_id: result.data.paymentId, })
                        });
                        sendSuccess("Payment Received successfully!");
                        setTimeout(function () {
                            window.location.href = "{{route('order.tracking')}}";
                        }, 1000);
                    }
                } else {
                    sendError("Payment failed: " + result.message);
                }
            });
        });
    </script>
@endsection
