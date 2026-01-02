@extends('user.master')
@section('title','product')

@section('main')

    <div class="w-full border-t border-t-[#00000033]">
        <div class="max-w-[1440px] w-full mx-auto">
            <div class="px-8 py-[18px] flex gap-2 items-center">
                <img src="{{asset('assets/user/images/home.png')}}" class="w-4 cursor-pointer" alt />
                <div class="dm-sans-8 text-xs text-[#1A1817] w-fit mt-[1px]">
                    <span class="opacity-30"> / &nbsp;Azilal &nbsp;</span> / &nbsp;Vintage Azilal Rug 141 x 83
                </div>
            </div>
            <div class="grid md:grid-cols-2 grid-cols-1 gap-6 lg:px-8 px-4 lg:mb-20 mb-10">
                <div class="md:grid grid-cols-2 lg:gap-6 gap-4 hidden h-fit">
                    <img src="{{asset('assets/user/images/product1.png')}}" class="col-span-2" alt />
                    <img src="{{asset('assets/user/images/product2.png')}}" alt />
                    <img src="{{asset('assets/user/images/product3.png')}}" alt />
                    <img src="{{asset('assets/user/images/product4.png')}}" alt />
                    <img src="{{asset('assets/user/images/product5.png')}}" alt />
                </div>
                <div class="md:hidden flex gap-4 overflow-x-auto">
                    <img src="{{asset('assets/user/images/product1.png')}}" class="w-72 aspect-square object-cover" alt />
                    <img src="{{asset('assets/user/images/product2.png')}}" class="w-72 aspect-square object-cover" alt />
                    <img src="{{asset('assets/user/images/product3.png')}}" class="w-72 aspect-square object-cover" alt />
                    <img src="{{asset('assets/user/images/product4.png')}}" class="w-72 aspect-square object-cover" alt />
                    <img src="{{asset('assets/user/images/product5.png')}}" class="w-72 aspect-square object-cover" alt />
                </div>
                <div class="bg-white lg:px-10 lg:py-9 px-4 py-6">
                    <div class="mb-[10px] text-[#1A1817]/40 text-sm dm-sans-6">
                        SKU: AZ14183
                    </div>
                    <div class="mb-[14px] text-[#1A1817] lg:text-[32px] text-[24px] dm-serif-display-regular">
                        Vintage Azilal Rug 141 x 83
                    </div>
                    <div class="flex gap-4 items-end mb-6">
                        <span class="text-[#1A1817] dm-sans-8 lg:text-2xl text-lg">€200.00</span><span class="text-[#1A1817]/30 dm-sans-6 text-xs lg:text-base mb-0.5">€450.00</span>
                    </div>
                    <div class="flex items-center gap-5 mb-4">
                        <button type="button" class="w-full bg-[#1A1817] text-white dm-sans-8 text-base py-3 ">
                            Add to cart</button><img src="{{asset('assets/user/images/favourite.png')}}" class="md:min-w-8 min-w-6 md:max-w-8 max-w-6 cursor-pointer" alt />
                    </div>
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <span class="text-xs dm-sans-6 text-[#34B04F]">In stock</span>
                        <div class="flex items-center gap-1.5">
                            <img src="{{asset('assets/user/images/ellipse.png')}}" class="w-1 h-1" alt />
                            <span class="text-xs dm-sans-6 text-[#1A1817]">
                  Buy More - Save More!</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <img src="{{asset('assets/user/images/ellipse.png')}}" class="w-1 h-1" alt />
                            <img src="{{asset('assets/user/images//truck-black.png')}}" class="w-6" alt />
                            <span class="text-xs dm-sans-6 text-[#1A1817]">
                  Free International Shipping on All Beni Ouarain Rugs</span>
                        </div>
                    </div>
                    <div class="w-full h-[1px] bg-[#1A18171A] my-6"></div>

                    <div class="mb-5 lg:text-2xl text-lg dm-serif-display-regular text-[#8B4B31]">
                        Customize Rug
                    </div>
                    <div class="flex flex-col gap-3 mb-7">
                        <div class="dm-sans-7 text-[#1A1817]/80 text-xs">Size</div>
                        <div class="flex gap-4 flex-wrap">
                            <div class="border border-[#1A18171A]">
                                <select name="size" id="size" class="pl-3 pr-2 py-2.5 border-r-[10px] border-r-transparent focus:outline-none text-sm dm-sans-6 bg-white text-[#1A1817] h-[42px]">
                                    <option value="35">3’ X 5’</option>
                                    <option value="39">3’ X 9’</option>
                                    <option value="312">3’ X 12’</option>
                                    <option value="46">4’ X 6’</option>
                                    <option value="57">5’ X 7’</option>
                                    <option value="69">6’ X 9’</option>
                                    <option value="88">8’ X 8’</option>
                                    <option value="810">8’ X 10’</option>
                                    <option value="812">8’ X 12’</option>
                                </select>
                            </div>
                            <button id="customButtom" onclick="toggleCustomSize()" class="px-4 py-2.5 text-[14px] leading-6 dm-sans-6 border border-[#1A18171A] text-[#1A1817] transition duration-300 ease-in-out">
                                Custom size
                            </button>
                            <div class="flex gap-4 flex-wrap hidden" id="customSize">
                                <div class="flex gap-2 items-center">
                                    <input type="tel" class="w-20 px-4 focus:outline-none border sm border-[#1A18171A] text-[14px] leading-6 dm-sans-6 text-[#1A1817] h-11" placeholder="Length" />
                                    <div class="w-2 bg-[#1A1817] h-[1px] rounded-full"></div>
                                    <input type="tel" class="w-20 px-4 focus:outline-none border sm border-[#1A18171A] text-[14px] leading-6 dm-sans-6 text-[#1A1817] h-11" placeholder="Width" />
                                </div>
                                <div class="border border-[#1A18171A]">
                                    <select name="size" id="size" class="pl-3 pr-2 py-2.5 border-r-[10px] border-r-transparent focus:outline-none text-sm dm-sans-6 bg-white text-[#1A1817] h-[42px]">
                                        <option value="cm">cm</option>
                                        <option value="in">in</option>
                                        <option value="m">m</option>
                                        <option value="ft">ft</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 mb-7">
                        <div class="dm-sans-7 text-[#1A1817]/80 text-xs">Color</div>
                        <div class="max-w-[512px] flex flex-wrap gap-4">
                            <img src="{{asset('assets/user/images/color1.png')}}" class="p-1.5 w-[50px] h-[50px] object-cover border border-[#1A181726]" alt />
                            <img src="{{asset('assets/user/images/color2.png')}}" class="p-1.5 w-[50px] h-[50px] object-cover border border-[#1A181726]" alt />
                            <img src="{{asset('assets/user/images/color3.png')}}" class="p-1.5 w-[50px] h-[50px] object-cover border border-[#1A181726]" alt />
                            <img src="{{asset('assets/user/images/color4.png')}}" class="p-1.5 w-[50px] h-[50px] object-cover border border-[#1A181726]" alt />
                            <img src="{{asset('assets/user/images/color5.png')}}" class="p-1.5 w-[50px] h-[50px] object-cover border border-[#1A181726]" alt />
                            <img src="{{asset('assets/user/images/color6.png')}}" class="p-1.5 w-[50px] h-[50px] object-cover border border-[#1A181726]" alt />
                            <img src="{{asset('assets/user/images/color7.png')}}" class="p-1.5 w-[50px] h-[50px] object-cover border border-[#1A181726]" alt />
                            <img src="{{asset('assets/user/images/color8.png')}}" class="p-1.5 w-[50px] h-[50px] object-cover border border-[#1A181726]" alt />
                            <img src="{{asset('assets/user/images/color9.png')}}" class="p-1.5 w-[50px] h-[50px] object-cover border border-[#1A181726]" alt />
                            <img src="{{asset('assets/user/images/color10.png')}}" class="p-1.5 w-[50px] h-[50px] object-cover border border-[#1A181726]" alt />
                        </div>
                    </div>
                    <div class="flex flex-col gap-[22px]">
                        <div class="text-xs dm-sans-7 text-[#1A1817]/80">Tassels</div>
                        <div class="flex gap-6 flex-wrap">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="radio" name="tassels" value="tassels" checked />

                                <span class="text-sm text-[#1A1817] dm-sans-5">Tassels</span>
                            </label>

                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="radio" name="tassels" value="notassels" />

                                <span class="text-sm text-[#1A1817]/60 dm-sans-5">No
                    Tassels</span>
                            </label>
                        </div>
                    </div>
                    <div class="mt-7 flex flex-col gap-[22px]">
                        <div class="text-xs dm-sans-7 text-[#1A1817]/80">Pile</div>
                        <div class="flex gap-6 flex-wrap">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="radio" name="pile" value="standard" checked />

                                <span class="text-sm text-[#1A1817] dm-sans-5">Standard
                    Pile</span>
                            </label>

                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="radio" name="pile" value="low" />

                                <span class="text-sm text-[#1A1817]/60 dm-sans-5">Low
                    Pile</span>
                            </label>

                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="radio" name="pile" value="flatweave" />

                                <span
                                    class="text-sm text-[#1A1817]/60 dm-sans-5">Flatweave</span>
                            </label>
                        </div>
                    </div>
                    <div class="w-full h-[1px] bg-[#1A18171A] mt-8 mb-[29px]"></div>
                    <div class="flex flex-col gap-3">
                        <div class="dm-sans-7 text-xs text-[#1A1817]/80 scroll">
                            Weave
                        </div>
                        <div class="text-xs text-[#1A1817]">
                            <span class="dm-sans-9 text-sm">Knotted: </span>
                            <span class="dm-sans-4 opacity-60">Knotted rugs are luxurious,
                  cozy, and delightfully soft to
                  the touch.</span>
                        </div>
                    </div>
                    <div class="w-full h-[1px] bg-[#1A18171A] mt-[25px] mb-[29px]"></div>
                    <div class="flex gap-[30px]">
                        <div class="flex flex-col gap-4">
                            <div class="text-xs dm-sans-7 text-[#1A1817]/80">Weight</div>
                            <div class="text-sm dm-sans-4 text-[#1A1817]/60">8kg</div>
                        </div>
                        <div class="flex flex-col gap-4">
                            <div class="text-xs dm-sans-7 text-[#1A1817]/80">Material</div>
                            <div class="text-sm dm-sans-4 text-[#1A1817]/60">
                                100% wool and hand knotted
                            </div>
                        </div>
                    </div>
                    <div class="w-full h-[1px] bg-[#1A18171A] my-7"></div>
                    <div class="mb-3 text-xs dm-sans-7 text-[#1A1817]/80">
                        Lead Time
                    </div>
                    <div class="mb-3.5 text-[14px] leading-6 dm-sans-4 text-[#1A1817]/60">
                        Each and every Beni rug is woven entirely by hand and then washed and dried in the mountain air. Current lead times are:
                    </div>
                    <ul class="list-disc list-inside space-y-2 pl-2">
                        <li class="text-[14px] leading-[18px] dm-sans-4 text-[#1A1817]/60">
                            9' x 12' and smaller: 12-16 weeks
                        </li>
                        <li class="text-[14px] leading-[18px] dm-sans-4 text-[#1A1817]/60">
                            Larger than 9' x 12’: 16 - 20 weeks
                        </li>
                    </ul>
                    <div class="w-full h-[1px] bg-[#1A18171A] mt-7 mb-[25px]"></div>
                    <div class="flex justify-between cursor-pointer">
                        <div class="dm-sans-7 text-sm text-[#1A1817]">
                            Returns + Shipping
                        </div>
                        <img src="{{asset('assets/user/images/plus.png')}}" class="w-6" alt />
                    </div>
                    <div class="w-full h-[1px] bg-[#1A18171A] my-[25px]"></div>
                    <div class="flex justify-between cursor-pointer">
                        <div class="dm-sans-7 text-sm text-[#1A1817]">
                            Shipping outside of the US?
                        </div>
                        <img src="{{asset('assets/user/images/plus.png')}}" class="w-6" alt />
                    </div>
                    <div class="w-full h-[1px] bg-[#1A18171A] my-[25px]"></div>
                    <div class="flex justify-between cursor-pointer">
                        <div class="dm-sans-7 text-sm text-[#1A1817]">
                            Convert Feet to Centimetres?
                        </div>
                        <img src="{{asset('assets/user/images/plus.png')}}" class="w-6" alt />
                    </div>
                    <div class="w-full h-[1px] bg-[#1A18171A] mt-[25px] mb-8"></div>
                    <div class="flex flex-col gap-6">
                        <div class="dm-serif-display-regular text-[#1A1817] text-lg md:text-2xl">
                            The Details
                        </div>
                        <div class="flex md:gap-6 gap-4 items-center">
                            <img src="{{asset('assets/user/images/productdetail1.png')}}" class="lg:w-[188px] lg:h-[188px] w-36 h-36 object-cover" alt />
                            <div class="flex flex-col gap-[11px]">
                                <div class="dm-serif-display-regular text-[#1A1817] text-sm md:text-xl">
                                    Authentic Azilal Rug
                                </div>
                                <div class="lg:text-[14px] text-[12px] lg:leading-6 leading-5 dm-sans-4 text-[#1A1817]/50 md:line-clamp-6 line-clamp-5">
                                    Of all the Moroccan rugs available today, whether vintage rugs or newly made, none are more of a mystery than Azilal. It is unclear how long they have been around, who were the original makers, or where the inspiration for these complex, intricate designs
                                    may have been. What is clear, is that these rugs are masterpieces that offer something very different, and yet somehow similar to our other rug ranges.
                                </div>
                            </div>
                        </div>
                        <div class="flex md:gap-6 gap-4 items-center">
                            <img src="{{asset('assets/user/images/productdetail2.png')}}" class="lg:w-[188px] lg:h-[188px] w-36 h-36 object-cover" alt />
                            <div class="flex flex-col gap-[11px]">
                                <div class="dm-serif-display-regular text-[#1A1817] text-sm md:text-xl">
                                    Luxurious
                                </div>
                                <div class="lg:text-[14px] text-[12px] lg:leading-6 leading-5 dm-sans-4 text-[#1A1817]/50 md:line-clamp-6 line-clamp-5">
                                    Each rug has the same luxurious feel you can only find with genuine, 100% natural wool, and all are hand knotted on vertical looms by craftswomen following the traditional Berber methods for quality and superb durability. Genuine construction from genuine
                                    artisans in Azilal, whatever rug you choose, a piece of Moroccan history comes with it and into your home. Beautiful to look at and a joy to own, they have a tactile quality that is unique to the Berber craft, giving
                                    you a wonderful, unique object of astounding beauty for your home.
                                </div>
                            </div>
                        </div>
                        <div class="flex md:gap-6 gap-4 items-center">
                            <img src="{{asset('assets/user/images/productdetail3.png')}}" class="lg:w-[188px] lg:h-[188px] w-36 h-36 object-cover" alt />
                            <div class="flex flex-col gap-[11px]">
                                <div class="dm-serif-display-regular text-[#1A1817] text-sm md:text-xl">
                                    Ancient Culture
                                </div>
                                <div class="lg:text-[14px] text-[12px] lg:leading-6 leading-5 dm-sans-4 text-[#1A1817]/50 md:line-clamp-6 line-clamp-5">
                                    Named after the region of the same name, which reaches from the foothills of Middle Atlas to the Northern slopes of High Atlas, they are some of the most heavily decorated of Moroccan carpets, featuring beautiful color and designs that range from the
                                    geometrical or tribal through to images and symbols that can be traced back to the Berber’s unique written language. This gives a unique appearance that blends bold, bright color and ancient imagery that seems to come
                                    from another time, as much art as it is a practical rug.
                                </div>
                            </div>
                        </div>
                        <div class="flex md:gap-6 gap-4 items-center">
                            <img src="{{asset('assets/user/images/productdetail4.png')}}" class="lg:w-[188px] lg:h-[188px] w-36 h-36 object-cover" alt />
                            <div class="flex flex-col gap-[11px]">
                                <div class="dm-serif-display-regular text-[#1A1817] text-sm md:text-xl">
                                    Unique
                                </div>
                                <div class="lg:text-[14px] text-[12px] lg:leading-6 leading-5 dm-sans-4 text-[#1A1817]/50 md:line-clamp-6 line-clamp-5">
                                    Each rug is unique, the image you see is the image of the rug you can purchase, with the hand-crafted construction ensuring no two will be the same. Whether you prefer the minimalist geometric designs or the complex, glyph style rugs, you can unlock the
                                    mystery of Azilal today and enjoy a truly one of a kind rug that will enhance any room or interior space.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid md:grid-cols-2 grid-cols-1 lg:gap-16 gap-6 lg:px-8 px-4 md:mb-[72px] mb-10 items-center">
                <img src="{{asset('assets/user/images/product1.png')}}" class="md:max-h-[600px] max-h-[400px] max-md:aspect-square md:w-full object-cover mx-auto" alt />
                <div>
                    <div class="mb-[11px] text-[#1A1817]/40 text-sm dm-sans-4 tracking-[0.24em]">
                        THE STORY
                    </div>
                    <div class="mb-6 dm-serif-display-regular text-[#1A1817] lg:text-[32px] lg:leading-10 text-[24px] leading-8">
                        Authentic, natural and a piece of the Moroccan Soul
                    </div>
                    <div class="flex flex-col gap-[18px] dm-sans-4 text-[#1A1817]/50 lg:text-[14px] lg:leading-6 text-[12px] leading-4">
                        <span>Each rug has the same luxurious feel you can only find with
                genuine, 100% natural wool, and all are hand knotted on vertical
                looms by craftswomen following the traditional Berber methods
                for quality and superb durability. Genuine construction from
                genuine artisans in Azilal, whatever rug you choose, a piece of
                Moroccan history comes with it and into your home. Beautiful to
                look at and a joy to own, they have a tactile quality that is
                unique to the Berber craft, giving you a wonderful, unique
                object of astounding beauty for your home.</span>
                        <span>Each rug is unique, the image you see is the image of the
                rug
                you can purchase, with the hand-crafted construction ensuring no
                two will be the same. Whether you prefer the minimalist
                geometric designs or the complex, glyph style rugs, you can
                unlock the mystery of Azilal today and enjoy a truly one of a
                kind rug that will enhance any room or interior space.</span>
                        <span>The real essence of the composition of our tribal rugs which
                are produced for the weavers’ own lifelong use is the social and
                cultural circumstances, the expression of a particular
                philosophy which encompasses customs, traditions and religious
                and magical believes. In commercial rugs this marvellous
                expression has almost completely disappeared.</span>
                    </div>
                </div>
            </div>
            <div class="md:mb-[75px] mb-10">
                <div class="md:px-8 px-4 dm-serif-display-regular text-[#1A1817] text-2xl">
                    More Azilal Rugs
                </div>
                <div class="md:px-8 px-4 mt-4 md:mb-6 mb-4">
                    <div class="w-full h-[1px] bg-[#1A18171A]"></div>
                </div>
                <div class="flex md:gap-6 gap-4 overflow-x-auto md:px-8 px-4">
                    <div class="flex flex-col">
                        <img src="{{asset('assets/user/images/moreproduct1.png')}}" class="lg:min-w-80 lg:max-w-80 lg:min-h-[504px] lg:max-h-[504px] w-64 h-64 object-cover" alt />
                        <div class="dm-serif-display-regular text-[#1A1817] text-xl mt-[17px] truncate">
                            Vintage Azilal Rug 141 x 83
                        </div>
                        <div class="mt-3.5 text-[#1A1817] text-base">
                            <span class="dm-sans-6">€200.00</span><span class="ml-1 dm-sans-5 opacity-40 line-through">€250.00</span>
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <img src="{{asset('assets/user/images/moreproduct2.png')}}" class="lg:min-w-80 lg:max-w-80 lg:min-h-[504px] lg:max-h-[504px] w-64 h-64 object-cover" alt />
                        <div class="dm-serif-display-regular text-[#1A1817] text-xl mt-[17px] truncate">
                            Vintage Azilal Rug 141 x 83
                        </div>
                        <div class="mt-3.5 text-[#1A1817] text-base">
                            <span class="dm-sans-6">€200.00</span><span class="ml-1 dm-sans-5 opacity-40 line-through">€250.00</span>
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <img src="{{asset('assets/user/images/moreproduct3.png')}}" class="lg:min-w-80 lg:max-w-80 lg:min-h-[504px] lg:max-h-[504px] w-64 h-64 object-cover" alt />
                        <div class="dm-serif-display-regular text-[#1A1817] text-xl mt-[17px] truncate">
                            Vintage Azilal Rug 141 x 83
                        </div>
                        <div class="mt-3.5 text-[#1A1817] text-base">
                            <span class="dm-sans-6">€200.00</span><span class="ml-1 dm-sans-5 opacity-40 line-through">€250.00</span>
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <img src="{{asset('assets/user/images/moreproduct4.png')}}" class="lg:min-w-80 lg:max-w-80 lg:min-h-[504px] lg:max-h-[504px] w-64 h-64 object-cover" alt />
                        <div class="dm-serif-display-regular text-[#1A1817] text-xl mt-[17px] truncate">
                            Vintage Azilal Rug 141 x 83
                        </div>
                        <div class="mt-3.5 text-[#1A1817] text-base">
                            <span class="dm-sans-6">€200.00</span><span class="ml-1 dm-sans-5 opacity-40 line-through">€250.00</span>
                        </div>
                    </div>
                    <div class="flex flex-col pr-">
                        <img src="{{asset('assets/user/images/moreproduct5.png')}}" class="lg:min-w-80 lg:max-w-80 lg:min-h-[504px] lg:max-h-[504px] w-64 h-64 object-cover" alt />
                        <div class="dm-serif-display-regular text-[#1A1817] text-xl mt-[17px] truncate">
                            Vintage Azilal Rug 141 x 83
                        </div>
                        <div class="mt-3.5 text-[#1A1817] text-base">
                            <span class="dm-sans-6">€200.00</span><span class="ml-1 dm-sans-5 opacity-40 line-through">€250.00</span>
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

