@extends('user.master')
@section('title','order-tracking')
@section('style')
    <style>
        .hidden { display: none; }
    </style>
@endsection
@section('main')


    <div class="w-full max-w-[1440px] mx-auto lg:mt-[104px] mt-10">
        <div class="flex flex-col items-center gap-[11px] w-fit mx-auto mb-[49px]">
            <img class="w-10" src="{{asset('assets/user/images//map.png')}}" alt />
            <div class="dm-serif-display-regular text-[#1A1817] lg:text-[32px] text-2xl leading-[44px]">
                Track your order
            </div>
        </div>
        <div class="w-full px-4 lg:mb-[60px] mb-10">
            <div class="relative mx-auto w-full max-w-[600px]">
                <input type="text" placeholder="Search" class="w-full px-[21px] py-2.5 h-[52px] border border-[#1A181726] focus:outline-none bg-[#F4F4F4] dm-sans-5 text-sm text-[#1A1817]" />
                <img src="{{asset('assets/user/images/search.png')}}" class="w-5 absolute right-[17px] top-1/2 -translate-y-1/2" alt />
            </div>
        </div>
        <div class="w-full px-4">

            @if(isset($orderData))
                @foreach($orderData as $rowData)
                    <div class="w-full max-w-[808px] md:px-6 px-4 md:py-[18px] py-4 bg-white mx-auto lg:mb-20 mb-10">
                        @if($rowData->paymentStatus == 'PENDING')
                            <div class="text-end mb-2">
                                <button type="button" id="openModal" data-order_id="{{ $rowData->id }}" data-price="{{ $rowData->price }}" data-email="{{ $rowData->email }}" data-phone="{{ $rowData->phone }}" data-name="{{ $rowData->first_name.' '.$rowData->last_name }}" data-address="{{ (isset($rowData->houseNo)?$rowData->houseNo.', ':'').$rowData->address }}" class="px-2 py-1 bg-blue-600 text-white rounded-lg paymentModalBtn">Complete Your Payment</button>
                            </div>
                        @endif
                        <div class="w-full flex justify-between max-md:flex-col md:items-center gap-4 mb-[19px]">
                            <div class="flex gap-[7px]">
                                <div class="dm-serif-display-regular text-[#1A181780] text-base">
                                    Order id:
                                </div>
                                <div class="dm-sans-7 text-[#1A1817] text-base">#{{ $rowData->id }}</div>
                            </div>
                            <div class="flex md:gap-[22px] gap-3 items-center flex-wrap">
                                <div class="flex gap-[7px]">
                                    <div class="dm-sans-5 text-[#1A181780] text-xs">
                                        Order Date:
                                    </div>
                                    <div class="dm-sans-8 text-[#1A1817] text-xs">
                                        {{ date('F d, Y',strtotime($rowData->date)) }}
                                    </div>
                                </div>
                                <div class="flex gap-[7px]">
                                    <div class="dm-sans-5 text-[#1A181780] text-xs">
                                        Estimated Delivery Date:
                                    </div>
                                    <div class="dm-sans-8 text-[#1A1817] text-xs">
                                        {{ (isset($rowData->deliveryDate))? date('F d, Y',strtotime($rowData->deliveryDate)):date('F d, Y') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex max-sm:flex-col justify-between sm:items-end gap-6">
                            <div>
                                @if(count(json_decode($rowData->productVariants)) > 0)
                                    @foreach(json_decode($rowData->productVariants) as $variant)
                                        @php
                                            $varData = $rowData->variant(['id'=>$variant->id]);
                                        @endphp
                                        <div class="flex gap-4 mb-[19px]">
                                            <img src="{{asset(PRODUCT_IMAGE_PATH.$varData->image_name)}}" class="h-24 w-[72px] object-cover" alt />
                                            <div class="flex flex-col gap-2">
                                                <div class="dm-serif-display-regular text-[#1A1817]">
                                                    <a href="{{ route('collection',[$varData->slug, base64_encode($variant->id)]) }}">
                                                        {{ $varData->name }}
                                                    </a>
                                                </div>
                                                <div class="dm-sans-6 text-xs text-[#1A1817]/40">
                                                    SKU: {{ $varData->sku }}
                                                </div>
                                                <div class="text-xs text-[#1A1817]/80">
                                                    <span class="dm-sans-5">Quantity:</span>
                                                    <span class="dm-sans-8">{{ $variant->quantity }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif

                                <div class="flex flex-col gap-[5px]">
                                    <div class="dm-sans-7 text-[#1A1817] text-[12px] leading-5">
                                        Shipping Address
                                    </div>
                                    <div>
                                        <div class="text-[12px] leading-5 dm-sans-6 text-[#1A1817]">
                                            Street Address:
                                            <span class="dm-sans-5 text-[#1A181780]">{{ isset($rowData->houseNo)?$rowData->houseNo.', ':'' }}{{ isset($rowData->address)?$rowData->address:'' }}</span>
                                        </div>
                                        <div class="text-[12px] leading-5 dm-sans-6 text-[#1A1817]">
                                            Postal Code:
                                            <span class="dm-sans-5 text-[#1A181780]">{{ $rowData->postcode }}</span>
                                        </div>
                                        <div class="text-[12px] leading-5 dm-sans-6 text-[#1A1817]">
                                            City:
                                            <span class="dm-sans-5 text-[#1A181780]">{{ $rowData->city }}</span>
                                        </div>
                                        <div class="text-[12px] leading-5 dm-sans-6 text-[#1A1817]">
                                            Country:
                                            <span class="dm-sans-5 text-[#1A181780]">{{ $rowData->country }}</span>
                                        </div>
                                        <div class="text-[12px] leading-5 dm-sans-6 text-[#1A1817]">
                                            Phone Number:
                                            <span class="dm-sans-5 text-[#1A181780]">{{ $rowData->phone }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-[7px] sm:items-end w-fit">
                                <div class="text-[12px] leading-5 dm-sans-5 text-[#1A181780]">
                                    Order Status
                                </div>
                                <div class="dm-sans-8 text-[#D38F2F] text-sm text-right">
                                    {{ $rowData->status }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif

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
                    <a href="javascript:void(0);" class="block px-6 py-2 bg-yellow-500 text-white rounded-lg text-center PayPalPayment">Pay with PayPal</a>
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

            $('#payment-form .order_id').val($(this).data('order_id'));
            $('#payment-form .price').val($(this).data('price'));
            $('#payment-form .email').val($(this).data('email'));
            $('#payment-form .phone').val($(this).data('phone'));
            $('#payment-form .name').val($(this).data('name'));
            $('#payment-form .address').val($(this).data('address'));

            $("#paymentModal").removeClass("hidden");
        });

        // Close modal
        $("#closeModal").click(function() {
            $("#paymentModal").addClass("hidden");
        });
        $(document).ready(function (){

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
                        $('.paymentModalBtn').remove();
                        $("#closeModal").click();
                    }
                } else {
                    sendError("Payment failed: " + result.message);
                }
            });

            $(document).delegate('.PayPalPayment','click', function (e){

                let order_id = $('#payment-form .order_id').val();
                let price = $('#payment-form .price').val();
                let email = $('#payment-form .email').val();
                let phone = $('#payment-form .phone').val();
                let name = $('#payment-form .name').val();
                let address = $('#payment-form .address').val();

                $.ajax({
                    url: "{{route('checkout.paypal.payment')}}",
                    method: "POST",
                    data: {
                        order_id:order_id,
                        price:price,
                        email:email,
                        phone:phone,
                        name:name,
                        address:address,
                    },
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    dataType: "json",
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
            });
        });
    </script>
@endsection
