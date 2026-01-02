@extends('user.master')
@section('title','Home')

@section('main')

    <div class="wrapper">
        <div class="max-w-[1440px] w-full mx-auto">
            <div class="max-w-[640px] text-white lg:mx-[108px] mx-10 my-[60px] lg:my-[120px] ">
                <div class="lg:text-[40px] lg:leading-[48px] leading-[40px] text-[32px] dm-serif-display-regular mb-[15px]">
                    Handcrafted Heritage: <br /> Moroccan Rugs That Tell a Story</div>
                <div class="text-sm dm-sans-4 leading-6">Bring warmth, authenticity, and timeless artistry into your home with our collection of ethically sourced, handwoven rugs.</div>
                <a href="{{ route('product') }}" class="flex items-center justify-center text-center mt-[33px] bg-[#FFFFFF] hover:bg-gray-200 text-[#1A1817] w-[130px] h-[42px] dm-sans-8">Shop now</a>
            </div>
        </div>
    </div>

    <div class="max-w-[1440px] w-full mx-auto lg:p-6 p-4">
        <div class="flex max-lg:flex-col justify-center lg:gap-20 gap-10">
            <div class="lg:w-[60%] grid grid-cols-2 lg:gap-6 gap-4">
                <img src="{{asset('assets/user/images/3.png')}}" alt="">
                <img src="{{asset('assets/user/images/image.png')}}" alt="">
                <img src="{{asset('assets/user/images/1.png')}}" alt="">
                <img src="{{asset('assets/user/images/2.png')}}" alt="">
            </div>
            <div class="lg:w-[40%] lg:mt-[72px]">
                <div class="text-[32px] text-[#1A1817] dm-sans-4 mb-4">Authentic Beni Ouarain</div>

                <div class="text-sm dm-sans-4 max-w-[458px]">Crafted by the Berber tribes of the Atlas Mountains, each Beni Ouarain rug is a masterpiece of heritage and artistry. Made with 100% natural sheep’s wool, these rugs embody authenticity, warmth, and timeless elegance.</div>

                <div class="w-[248px] border border-[#33333333] lg:my-[75px] my-8"></div>

                <a href="{{ route('product') }}" class="w-[130px] h-[42px] bg-[#1A1817] text-white items-center justify-center flex dm-sans-4 text-sm">Shop now</a>
            </div>
        </div>
    </div>



    <div class="max-w-[1440px] w-full mx-auto lg:px-6 p-4">
        <div class="grid grid-cols-2 lg:gap-6 gap-4">

            <div class="hidden md:flex flex-col justify-center">
                <div class="lg:text-[32px] text-[24px] text-[#1A1817] dm-serif-display-regular">Custom Made</div>
                <div class="text-sm dm-sans-4 text-[#1A1817] mt-[14px]">You don't have to worry about fitting in when you're custom made</div>

                <a href="{{ route('product') }}" class="flex gap-2 items-center mt-[26px] text-[#1A1817] w-fit">
                    <span class="underline text-sm dm-sans-8">Shop now</span>
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                         fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" />
                    </svg>
                </a>
            </div>

            <div class="bg-[url('{{asset('assets/user/images/custom-made.png')}}')] hidden md:h-[800px] h-auto bg-cover md:flex flex-col lg:py-[70px] py-[20px] lg:px-[80px] px-[20px]">
            </div>

            <div class="bg-[url('{{asset('assets/user/images/4.png')}}')] md:h-[800px] h-auto bg-cover flex flex-col lg:py-[70px] py-[20px] lg:px-[80px] px-[20px]">
                <div class="text-white dm-serif-display-regular lg:text-[32px] text-[24px] mb-4">Modern Beni Ouarain
                </div>
                <div class="text-white dm-sans-4 text-sm mb-8">Beni Ouarain geometric wool rugs for minimalist luxury
                </div>
                <a href="{{ route('product') }}" class="lg:w-[130px] lg:h-[42px] w-[100px] h-[32px] text-xs lg:text-base text-[#1A1817] flex items-center justify-center bg-white dm-sans-8">
                    Shop now
                </a>
            </div>

            <div class="bg-[url('{{asset('assets/user/images/5.png')}}')] md:h-[800px] h-auto bg-cover flex flex-col lg:py-[70px] py-[20px] lg:px-[80px] px-[20px]">
                <div class="text-white dm-serif-display-regular lg:text-[32px] text-[24px] mb-4">Zanafi</div>
                <div class="text-white dm-sans-4 text-sm mb-8">Patterns of zigzags, triangles and diamond shapes
                </div>
                <a href="{{ route('product') }}" class="lg:w-[130px] lg:h-[42px] w-[100px] h-[32px] text-xs lg:text-base text-[#1A1817] flex items-center justify-center bg-white dm-sans-8">
                    Shop now
                </a>
            </div>

        </div>
    </div>

    <div class="w-full max-w-[1440px] mx-auto lg:p-6 p-4">
        <div class="lg:grid flex grid-cols-3  lg:gap-6 gap-4 overflow-x-auto scrollbar-hide">

            @if(isset($categoryList))
                @foreach($categoryList as $category)
                    <div class="bg-[url('{{ $category->getCategoryImgAttribute($category['image']) }}')] lg:h-[364px] h-auto min-w-[240px] bg-cover lg:py-[38px] py-5 lg:px-12 px-4">
                        <div class="text-white dm-serif-display-regular lg:text-[32px] text-[24px] mb-4">{{ $category['name'] }}</div>
{{--                        <div class="text-sm dm-sans-4 text-white mt-4">{{ $category['description'] }}</div>--}}
                        <a href="{{ route('collections',$category->slug) }}" class="lg:w-[130px] w-[100px]  lg:h-[42px] h-[32px] text-xs lg:text-base text-[#1A1817] flex items-center justify-center bg-white dm-sans-8 mt-[33px]">
                            Shop now
                        </a>
                    </div>
                @endforeach
            @endif

        </div>
    </div>

    <div class="container mx-auto text-center p-8">
        <h2 class="text-[24px] text-[#1A1817] dm-serif-display-regular">BENI OUARAIN OUTLET</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 dm-sans-5">
            <div class="flex flex-col items-center pt-6">
                <img src="{{ asset('assets/user/images/hand.png') }}" alt="Craftsmanship" class="mb-4 w-[106px] h-[106px]">
                <h3 class="text-lg font-medium text-gray-800">Heirloom Craftsmanship</h3>
                <p class="text-gray-600 text-sm">We Are Proud To Support Nepalese Artisans</p>
                <a href="{{ route('product') }}" class="flex gap-2 items-center mt-[8px] text-[#1A1817] w-fit">
                    <span class="underline text-sm dm-sans-8">View More</span>
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" />
                    </svg>
                </a>
            </div>
            <div class="flex flex-col items-center pt-6">
                <img src="{{ asset('assets/user/images/triangle.png') }}" alt="Sustainability" class="mb-4 w-[106px] h-[106px]">
                <h3 class="text-lg font-medium text-gray-800">A Commitment To Sustainability</h3>
                <p class="text-gray-600 text-sm">All Our Materials Are Sustainable</p>
                <a href="{{ route('product') }}" class="flex gap-2 items-center mt-[8px] text-[#1A1817] w-fit">
                    <span class="underline text-sm dm-sans-8">View More</span>
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                         fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 12H5m14 0-4 4m4-4-4-4" />
                    </svg>
                </a>
            </div>
            <div class="flex flex-col items-center pt-6">
                <img src="{{ asset('assets/user/images/hand.png') }}" alt="Personal Service" class="mb-4 w-[106px] h-[106px]">
                <h3 class="text-lg font-medium text-gray-800">A Truly Personal Service</h3>
                <p class="text-gray-600 text-sm">We Will Help You Find Your Dream Rug</p>
                <a href="{{ route('product') }}" class="flex gap-2 items-center mt-[8px] text-[#1A1817] w-fit">
                    <span class="underline text-sm dm-sans-8">View More</span>
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                         fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 12H5m14 0-4 4m4-4-4-4" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <div class="w-full max-w-[1440px] mx-auto px-6">
        <div class="flex justify-center dm-serif-display-regular text-[32px] pt-[69px] items-center">Our Bestsellers
        </div>
    </div>

    <div class="w-full max-w-[1440px] mx-auto lg:p-6 p-4">
        <div class="grid lg:grid-cols-5 md:grid-cols-4 sm:grid-cols-3 grid-cols-2 lg:gap-6 gap-4">

            @if(isset($productList))
                @foreach($productList as $key => $product)
                    <div class="cursor-pointer">
                        <a href="{{ route('collection',[$product->slug, base64_encode($product->variants[0]['id'])]) }}">
                            <img src="{{asset(PRODUCT_IMAGE_PATH.$product->images[0]['image_name'])}}" alt="Best-seller1" class="max-lg:aspect-square object-cover">
                            <div class="dm-serif-display-regular lg:text-xl text-base lg:pt-6 pt-4 lg:pb-3 pb-2 truncate">{{ $product->name }}</div>
                            <div class="flex gap-2">
                                <span class="lg:text-base text-xs dm-sans-6 text-[#1A1817]">${{ $price = (isset($product->variants[0]['price']))? $product->variants[0]['price']: $product->price }}</span>
                                <span class="line-through text-[#3333334D] lg:text-base text-xs dm-sans-6">{{ ($product->discount>0)? '$'.number_format(($price/$product->discount)+$price,2) :'' }}</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            @endif

        </div>
    </div>

    <div class="w-full max-w-[1440px] mx-auto lg:px-[82px] px-4 mt-[75px] mb-20">
        <div class="grid xl:grid-cols-5 lg:grid-cols-4 md:grid-cols-3 grid-cols-2 gap-6">
            <div class="flex flex-col items-center justify-between bg-[#FFFFFF] lg:pt-10 pt-5 lg:pb-[30px] pb-5">
                <div class="flex flex-col items-center ">
                    <span class="dm-serif-display-regular lg:text-[64px] text-[46px] lg:leading-[64px] leading-[46px] text-[#F37D5E]">14</span>
                    <span class="dm-sans-6 text-sm text-[#1A1817] opacity-50">Days</span>
                </div>
                <div class="dm-sans-5 text-center text-base text-[#1A1817] ">
                    Free Trial
                </div>
            </div>

            <div class="flex flex-col items-center justify-between bg-[#FFFFFF] gap-5 lg:pt-10 pt-5 lg:pb-[30px] pb-5">

                <img class="lg:w-20 w-14" src="{{ asset('assets/user/images/truck.png') }}" alt="camera">

                <div class="flex dm-sans-5 text-center lg:text-base text-sm text-[#1A1817] lg:px-[34px] px-5 ">
                    Free world wide shipping of all Beni Ouarain rugs
                </div>
            </div>

            <div class="flex flex-col items-center justify-between bg-[#FFFFFF] gap-5 lg:pt-10 pt-5 lg:pb-[30px] pb-5">
                <img class="lg:w-20 w-14" src="{{ asset('assets/user/images/camera.png') }}" alt="camera">
                <div class="flex dm-sans-5 text-center lg:text-base text-sm text-[#1A1817] lg:px-[34px] px-5 ">
                    Klarna, pay your rugs after delivery !
                </div>
            </div>

            <div class="flex flex-col items-center justify-between bg-[#FFFFFF] gap-5 lg:pt-10 pt-5 lg:pb-[30px] pb-5">
                <img class="lg:w-20 w-14" src="{{ asset('assets/user/images/tabler-icon-clock.png') }}" alt="camera">
                <div class="flex dm-sans-5 text-center lg:text-base text-sm text-[#1A1817] lg:px-[34px] px-5 ">
                    With two working days at home
                </div>
            </div>

            <div class="flex flex-col items-center justify-between bg-[#FFFFFF] gap-5 lg:pt-10 pt-5 lg:pb-[30px] pb-5">
                <img class="lg:w-20 w-14" src="{{ asset('assets/user/images/tabler-icon-brand-storytel.png') }}" alt="camera">
                <div class="flex dm-sans-5 text-center lg:text-base text-sm text-[#1A1817] lg:px-[34px] px-5 ">
                    Rugs with a story to tell
                </div>
            </div>
        </div>
    </div>

    <div class="w-full max-w-[1440px] mx-auto px-6">
        <div class="grid grid-cols-2 items-center">
            <img class="lg:h-[752px] object-cover" src="{{ asset('assets/user/images/Oriental-Rugs.png') }}" alt="Oriental-Rugs">
            <div class="flex flex-col justify-center lg:px-20 px-0">
                <div class="pl-6 lg:py-56 py-5 border-y border-y-[#33333333]">
                    <div class="dm-serif-display-regular lg:text-[32px] pb-4">Oriental Rugs</div>
                    <div class="dm-sans-4 lg:text-sm text-xs opacity-80 text-[#1A1817]">A unique variant of a “tree of life” design
                    </div>
                    <a href="{{ route('product') }}" class="flex lg:gap-2 items-center mt-[26px] text-[#1A1817]">
                        <span class="underline lg:text-sm text-[10px] dm-sans-8">Shop now</span>
                        <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                             height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 12H5m14 0-4 4m4-4-4-4" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>


    <div class="w-full max-w-[1440px] mx-auto px-6 pb-6">
        <div class="grid grid-cols-2 items-center">
            <div class="flex flex-col justify-center lg:px-20 px-0">
                <div class="pl-6 lg:py-56 py-5 border-y border-y-[#33333333]">
                    <div class="dm-serif-display-regular lg:text-[32px] pb-4">Vintage Rugs</div>
                    <div class="dm-sans-4 lg:text-sm text-xs opacity-80 text-[#1A1817]">Various collection of rare Moroccan Berber rugs</div>
                    <a href="{{ route('product') }}" class="flex lg:gap-2 items-center mt-[26px] text-[#1A1817]">
                        <span class="underline lg:text-sm text-[10px] dm-sans-8">Shop now</span>
                        <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                             height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 12H5m14 0-4 4m4-4-4-4" />
                        </svg>
                    </a>
                </div>
            </div>
            <img class="lg:h-[752px] object-cover" src="{{ asset('assets/user/images/6.png') }}" alt="Oriental-Rugs">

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
