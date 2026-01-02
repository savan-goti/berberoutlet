@if(session('cart'))
    @foreach(session('cart') as $id => $details)
        <div class="flex lg:gap-8 gap-4 mt-3 cart-modal-item">
            <img src="{{ $details['image'] }}" class="w-[120px] max-h-[240px] object-cover " alt="" />
            <div class="w-[100%]">
                <div class="mb-2.5 dm-serif-display-regular text-md text-[#1A1817]">
                    <a href="{{ route('collection',[$details['data']['product']['slug'], base64_encode($id)]) }}">{{ $details['name'] }}</a>
                </div>
                <div class="mb-2 w-fit dm-sans-6 text-[12px] leading-6 px-3 bg-[#EBEBEB] text-[#1A1817]">
                    {{ $details['categoryName'] }}
                </div>
                <div class="mb-2 dm-sans-8 text-base text-[#1A1817]">
                    ${{ $details['price'] }}
                </div>
                <div class="flex sm:gap-4 gap-2 cart-counter">
                    <div class="border h-7 border-[#1A1817]/15 flex divide-x divide-[#1A1817]/15">
                        <div class="p-[5px] quantity-btn" data-id="{{ $id }}" data-action="decrease">
                            <img src="{{asset('assets/user/images/minus.png')}}" class="w-6 h-4 cursor-pointer" alt="" />
                        </div>
                        <div id="" class="quantity text-[14px] leading-[14px] dm-sans-6 text-[#1A1817] flex justify-center items-center h-full lg:w-16 w-12">{{ $details['quantity'] }}</div>
                        <div class="p-[5px] quantity-btn" data-id="{{ $id }}" data-action="increase">
                            <img src="{{asset('assets/user/images/plus.png')}}" class="w-6 h-4 cursor-pointer" alt="" />
                        </div>
                    </div>
                    <input type="hidden" class="price" value="{{ $details['price'] }}">
                    <div class="dm-sans-9 text-[#1A1817] text-base cart-item-modal-price" style="display: none;">{{ $details['price']*$details['quantity'] }}</div>
                    <button class="remove-cart-item lg:px-4 px-2 py-1.5 flex justify-center items-center gap-[5px] border border-[#1A1817]/15 h-7" data-id="{{ $id }}">
                        <img src="{{asset('assets/user/images/trash.png')}}" class="w-[18px]" alt="" />
                        <span class="dm-sans-6 text-[#1A1817] text-[14px] leading-6 max-lg:hidden">Remove</span>
                    </button>
                </div>
            </div>
        </div>
    @endforeach
@else
    <h4>No Cart Data</h4>
@endif


{{--<script src="{{asset('assets/user/js/counter.js')}}"></script>--}}
