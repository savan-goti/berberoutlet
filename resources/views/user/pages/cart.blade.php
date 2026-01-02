@extends('user.master')
@section('title','Cart')

@section('main')


    <div class="w-full border-t border-t-[#00000033]">
        <div class="max-w-[1440px] w-full mx-auto">
            <div class="px-8 py-[18px] flex gap-1.5">
                <a href="{{ route('home') }}"><img src="{{asset('assets/user/images/home.png')}}" class="w-4 h-4 cursor-pointer" alt="" /></a>
                <div class="dm-sans-8 text-xs text-[#1A1817] w-fit mt-[1px]">
                    / &nbsp;Cart
                </div>
            </div>
            <div class="mt-3 mb-6 text-center dm-serif-display-regular text-[#1A1817] lg:text-[40px] text-3xl">
                Shopping Cart
            </div>
            <div class="dm-sans-6 text-center text-sm text-[#1A1817]/80">
                <span class="total-cart-product">{{ (!session('cart'))?'0':count(session('cart')) }}</span> Product
            </div>
            <div class="lg:px-[108px] px-4 lg:pt-[52px] pt-8 lg:pb-16 pb-8 flex flex-col md:flex-row gap-6">
                <div class="w-full pt-4">

                    @if(!session('cart'))
                        <h4>No Cart Data</h4>
                    @else
                        @foreach(session('cart') as $id => $details)
                            <div class="flex lg:gap-8 gap-4 mt-3 cart-list-item">
                                <img src="{{ $details['image'] }}" class="md:w-[184px] w-[120px]  max-h-[240px] md:h-[240px] object-cover " alt="" />
                                <div>
                                    <div class="mb-2.5 dm-serif-display-regular text-xl text-[#1A1817]">
                                        <a href="{{ route('collection',[$details['data']['product']['slug'], base64_encode($id)]) }}">{{ $details['name'] }}</a>
                                    </div>
                                    <div class="mb-5 w-fit dm-sans-6 text-[12px] leading-6 px-3 bg-[#EBEBEB] text-[#1A1817]">
                                        {{ $details['categoryName'] }}
                                    </div>
                                    <div class="mb-5 dm-sans-8 text-base text-[#1A1817]">
                                        ${{ $details['price'] }}
                                    </div>
                                    <div class="flex sm:gap-4 gap-2 cart-counter">
                                        <div class="border h-9 border-[#1A1817]/15 flex divide-x divide-[#1A1817]/15">
                                            <div class="p-[5px] cart-quantity-btn" data-id="{{ $id }}" data-action="decrease">
                                                <img src="{{asset('assets/user/images/minus.png')}}" class="w-6 h-6 cursor-pointer" alt="" />
                                            </div>
                                            <div id="" class="quantity text-[14px] leading-[14px] dm-sans-6 text-[#1A1817] flex justify-center items-center h-full lg:w-16 w-12">{{ $details['quantity'] }}</div>
                                            <div class="p-[5px] cart-quantity-btn" data-id="{{ $id }}" data-action="increase">
                                                <img src="{{asset('assets/user/images/plus.png')}}" class="w-6 h-6 cursor-pointer" alt="" />
                                            </div>
                                        </div>
                                        <input type="hidden" class="price" value="{{ $details['price'] }}">
                                        <div class="dm-sans-9 text-[#1A1817] text-base cart-item-price" style="display: none;">{{ $details['price']*$details['quantity'] }}</div>
                                        <button class="remove-cart-item lg:px-4 px-2 py-1.5 flex items-center gap-[5px] border border-[#1A1817]/15" data-id="{{ $id }}">
                                            <img src="{{asset('assets/user/images/trash.png')}}" class="w-[18px]" alt="" />
                                            <span class="dm-sans-6 text-[#1A1817] text-[14px] leading-6 max-lg:hidden">Remove</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif

                    <div class="w-full h-[1px] bg-[#1A18171A] lg:my-10 my-4"></div>
{{--                    <div class="w-full flex justify-end">--}}
{{--                        <button class="w-[150px] ml-auto dm-sans-8 text-center text-[#1A1817] sm:text-base text-sm py-2.5 border border-[#1A1817]" onclick="updateCartSubtotal();">--}}
{{--                            Update Cart--}}
{{--                        </button>--}}
{{--                    </div>--}}
                </div>
                <div class=" min-[1130px]:max-w-[392px]  md:max-w-[330px]  lg:max-w-[300px]  min-[1080px]:max-w-[350px]  w-full bg-white h-fit">
                    <div class="px-10 pt-[30px]">
                        <div class="mb-6 dm-serif-display-regular text-[#1A1817] xl:text-[32px] text-[26px]">
                            Order Summary
                        </div>
                        <div class="flex mb-[31px] justify-between items-center">
                            <div class="dm-sans-4 text-[#1A1817] text-base">Sub Total</div>
                            <div class="dm-sans-9 text-[#1A1817] text-base sub-total-cart-item-price">0.00</div>
                        </div>
                        <div class="flex justify-between items-center">
                            <div class="dm-sans-4 text-[#1A1817] text-base">Shipping</div>
                            <div class="dm-sans-9 text-[#1A1817] text-sm underline cursor-pointer underline-offset-4">
                                Calculate Shipping
                            </div>
                        </div>
                    </div>
                    <div class="w-full h-[1px] bg-[#1A18171A] my-10"></div>
                    <div class="px-10 pb-[33px]">
                        <div class="flex mb-[35px] justify-between items-center">
                            <div class="dm-sans-4 text-[#1A1817] text-base">Sub Total</div>
                            <div class="dm-sans-9 text-[#1A1817] text-base sub-total-cart-item-price">0.00</div>
                        </div>
                        <a href="{{ route('checkout') }}" class="flex justify-center w-full mb-[33px] dm-sans-8 text-white bg-[#1A1817] sm:text-base text-sm sm:pt-[15px] sm:pb-[13px] pt-[11px] pb-[9px] border border-[#1A1817]">
                            Checkout
                        </a>
                        <div class="flex justify-between items-center cursor-pointer">
                            <div class="dm-sans-8 text-[#1A1817] text-[14px] leading-6">
                                Add a discount code
                            </div>
                            <img src="{{asset('assets/user/images/chevron-down.png')}}" class="w-4 h-4" alt="" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script src="{{asset('assets/user/js/script.js')}}" defer></script>
    <script !src="">
        $(document).ready(function (){

        });
    </script>
@endsection
