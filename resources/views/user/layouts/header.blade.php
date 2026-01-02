<div class="bg-[#8B4B31] w-full">
    <div class="flex justify-between text-center  px-8 py-2 max-w-[1440px] mx-auto">
        <div class="flex gap-2 items-center">
            <div class="dm-sans-6 text-white text-[11px]">EU</div>
            <div class="h-[14px] w-[24px]"><img src="{{asset('assets/user/images/EU.png')}}" alt="EU"></div>
        </div>

        <span class="text-white dm-sans-5 text-xs border-x-2 border-white px-4 max-lg:hidden">
            BAZAAR FRIDAY IS
            HERE!, SAVE Up to
            75 %
            DISCOUNT | COUPON: BENIFRIDAY | Don't miss your favorite Berber Rug | 20% EXTRA
        </span>

        <button class="flex gap-2 items-center">
            <svg class="w-[13px] h-[13px] text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                 width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 12 21Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
            @if(isset(Auth::guard('web')->user()->id))
                <div class="text-white dm-sans-5 text-[11px] "><a href="{{ route('logout') }}">Log Out</a></div>
            @else
                <div class="text-white dm-sans-5 text-[11px] "><a href="{{ route('login') }}">Log in</a> / <a href="{{ route('register') }}">Sign Up</a></div>
            @endif
        </button>
    </div>
</div>

<div class="w-full">
    <div id="mobile-menu"
         class="fixed hidden lg:hidden top-0 left-0 min-h-screen w-[300px] bg-[#ffffff]  p-5 shadow-lg z-50 gap-8">
        <div class="flex justify-between">
            <img src="{{asset('assets/user/images/B E N I O U A R A I N O U T L E T1 1.png')}}" alt="BENIOUARAINOUTLET11"
                 class="w-[200px] h-[12px] mt-1">

            <svg class="w-6 h-6 cursor-pointer" onclick="toggleMenu()" aria-hidden="true"
                 xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M6 18 17.94 6M18 18 6.06 6" />
            </svg>

        </div>

        <div class="flex flex-col gap-4 ">
            <span class="dm-sans-8 text-sm text-[#1A1718] cursor-pointer mt-6"><a href="{{ route('home') }}">Home</a></span>
            <span class="dm-sans-4 text-sm text-[#1A1718] cursor-pointer"><a href="javascript:void(0);">The Shop</a></span>
            <span class="dm-sans-4 text-sm text-[#1A1718] cursor-pointer"><a href="{{ route('about') }}">Our Story</a></span>
            <span class="dm-sans-4 text-sm text-[#1A1718] cursor-pointer"><a href="{{ route('product') }}">Projects</a></span>
            <span class="dm-sans-4 text-sm text-[#1A1718] cursor-pointer">Blog</span>
            <span class="dm-sans-4 text-sm text-[#1A1718] cursor-pointer"><a href="{{ route('contact') }}">Contact</a></span>
        </div>

        <div class="flex gap-4 mt-6">
            <!-- <img src="assets/user/images/tabler-icon-user.png" alt="user" class="w-5 h-5 cursor-pointer">
            <img src="assets/user/images/heart.png" alt="heart" class="w-7 h-7 cursor-pointer">
            <img src="assets/user/images/bag.png" alt="heart" class="w-7 h-7 cursor-pointer"> -->
        </div>
    </div>

    <div class="flex justify-between relative xl:px-[30px] px-5  py-5  items-center gap-4 max-w-[1440px] mx-auto">


        <div id="submenu" class="bg-white w-full absolute top-[92px] hidden left-0 right-0">
            <div class="w-full max-w-[1440px] mx-auto flex justify-between px-6 pt-[131px]">
                <div class="flex gap-[156px] pt-[17px]">
                    <div class="flex flex-col  gap-[23px] pb-[45px]">
                        @if(\App\Models\Category::all())
                            @foreach(\App\Models\Category::all() as $category)
                                <a href="{{ route('collections',$category->slug) }}" class="dm-sans-4 text-base text-[#1A1718] cursor-pointer">{{ $category['name'] }}</a>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="flex gap-6">
                    <div class="flex flex-col  gap-[11px]">
                        <span class="dm-serif-display-regular text-xl text-[#1A1718]">Latest Collection</span>
                        <div class="relative flex justify-end items-end  w-[288px] h-[264px]">
                            <img src="{{asset('assets/user/images/menu_img1.png')}}" class="w-full" alt="">
                            <div class="absolute bottom-[19px] right-5 z-10">
                                <div class="flex items-center cursor-pointer"><span
                                        class="dm-sans-8 text-sm underline text-white cursor-pointer ">Explore</span>
                                    <img src="{{asset('assets/user/images/right-arrow-white.png')}}" alt="" class="w-6 h-6 ml-2">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col  gap-[11px]">
                        <span class="dm-serif-display-regular text-xl text-[#1A1718]">Custom-made Rugs</span>
                        <div class="relative flex justify-end items-end  w-[288px] h-[264px]">
                            <img src="{{asset('assets/user/images/menu_img2.png')}}" class="w-full" alt="">
                            <div class="absolute bottom-[19px] right-5 z-10">
                                <div class="flex items-center cursor-pointer"><span
                                        class="dm-sans-8 text-sm underline text-white ">Explore</span>
                                    <img src="{{asset('assets/user/images/right-arrow-white.png')}}" alt="" class="w-6 h-6 ml-2">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <img src="{{asset('assets/user/images/B E N I O U A R A I N O U T L E T1 1.png')}}" alt="BENIOUARAINOUTLET11"
             class="xl:w-[260px] lg:w-[220px] w-48">

        <div class="relative max-lg:hidden">
            <input
                class="p-[14px] pe-10 border border-[#00000033] focus:outline-none text-sm dm-sans-5 2xl:w-[426px] lg:w-[210px]"
                type="text" placeholder="Faux Hide, lris Apfel, Blue...">
            <svg class="w-4 h-4  text-[#1A181780] absolute right-[14px] top-1/2 transform -translate-y-1/2 "
                 aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                 viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                      d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
            </svg>
        </div>

        <div class="flex xl:gap-[30px] gap-4 max-lg:hidden">

            @if(request()->is('/'))
                <span class="dm-sans-8 text-sm text-[#1A1718] cursor-pointer relative"><span><a href="{{ route('home') }}">Home</a></span><div class="absolute top-[50px] left-1/2 -translate-x-1/2 h-[5px] w-[55px] bg-[#8B4B31]"></div></span>
            @else
                <span class="dm-sans-4 text-sm text-[#1A1718] cursor-pointer"><a href="{{ route('home') }}">Home</a></span>
            @endif

            @if(request()->is('collections*'))
                <span id="home-menu" class="dm-sans-8 text-sm text-[#1A1718] cursor-pointer relative"><span><a href="javascript:void(0);">The Shop</a></span><div class="absolute top-[50px] left-1/2 -translate-x-1/2 h-[5px] w-[55px] bg-[#8B4B31]"></div></span>
            @else
                <span id="home-menu" class="dm-sans-4 text-sm text-[#1A1718] cursor-pointer"><a href="javascript:void(0);">The Shop</a></span>
            @endif

            @if(request()->is('about'))
                <span class="dm-sans-8 text-sm text-[#1A1718] cursor-pointer relative"><span><a href="{{ route('about') }}">Our Story</a></span><div class="absolute top-[50px] left-1/2 -translate-x-1/2 h-[5px] w-[55px] bg-[#8B4B31]"></div></span>
            @else
                <span class="dm-sans-4 text-sm text-[#1A1718] cursor-pointer"><a href="{{ route('about') }}">Our Story</a></span>
            @endif

            @if(request()->is('product'))
                <span class="dm-sans-8 text-sm text-[#1A1718] cursor-pointer relative"><span><a href="{{ route('product') }}">Projects</a></span><div class="absolute top-[50px] left-1/2 -translate-x-1/2 h-[5px] w-[55px] bg-[#8B4B31]"></div></span>
            @else
                <span class="dm-sans-4 text-sm text-[#1A1718] cursor-pointer"><a href="{{ route('product') }}">Projects</a></span>
            @endif

{{--            @if(request()->is('blog'))--}}
{{--                <span class="dm-sans-8 text-sm text-[#1A1718] cursor-pointer relative"><span><a href="{{ route('blog') }}">Blog</a></span><div class="absolute top-[50px] left-1/2 -translate-x-1/2 h-[5px] w-[55px] bg-[#8B4B31]"></div></span>--}}
{{--            @else--}}
                <span class="dm-sans-4 text-sm text-[#1A1718] cursor-pointer">Blog</span>
{{--            @endif--}}

            @if(request()->is('contact'))
                <span class="dm-sans-8 text-sm text-[#1A1718] cursor-pointer relative"><span><a href="{{ route('contact') }}">Contact</a></span><div class="absolute top-[50px] left-1/2 -translate-x-1/2 h-[5px] w-[55px] bg-[#8B4B31]"></div></span>
            @else
                <span class="dm-sans-4 text-sm text-[#1A1718] cursor-pointer"><a href="{{ route('contact') }}">Contact</a></span>
            @endif

        </div>

        <div class="flex gap-4 max-lg:hidden items-end">
            <div class="header-icon-container">
                @if(isset(Auth::guard('web')->user()->id))
                    <a href="{{ route('profile') }}" class="header-icon"><i class="bx bx-user"></i></a>
                @else
                    <a href="{{ route('login') }}" class="header-icon"><i class="bx bx-user"></i></a>
                @endif
                <div class="header-icon"><i class="bx bx-heart"></i><span class="header-badge badge-light">0</span></div>
                <div class="header-icon"><a href="javascript:void(0);" class="overlay cartModalBtn" id="offcanvas" data-bs-toggle="offcanvas" data-bs-target="#cartModal" aria-controls="cartModal"><i class="bx bx-shopping-bag"></i><span class="header-badge header-badge-dark total-cart-product">{{ (!session('cart'))?'0':count(session('cart')) }}</span></a></div>
            </div>
        </div>
        <svg class="w-6 h-6 text-black cursor-pointer lg:hidden" onclick="toggleMenu()" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h14" />
        </svg>

    </div>
</div>

<div class="border-t border-[#00000033] items-center ">
    <div class="mx-auto p-[18px] gap-4 overflow-x-auto hide-scrollbar flex lg:justify-between text-center w-full max-w-[928px] text-[#1A1817] text-xs dm-sans-6">
        <span class="cursor-pointer min-w-max">SIZE</span>
        <span class="cursor-pointer min-w-max">COLOUR</span>
        <span class="cursor-pointer min-w-max">STYLE</span>
        <span class="cursor-pointer min-w-max">FEATURED</span>
        <span class="cursor-pointer min-w-max">BEST SELLERS</span>
        <span class="cursor-pointer min-w-max">RUG TYPES</span>
        <span class="cursor-pointer min-w-max">ONE OF A KING RUGS</span>
        <span class="cursor-pointer min-w-max">SALE</span>
        @if(isset(Auth::guard('web')->user()->id))
            <a href="{{ route(('order.tracking')) }}" class="cursor-pointer min-w-max">Order Tracking</a>
        @endif
    </div>
</div>
