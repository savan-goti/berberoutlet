@extends('user.master')
@section('title','collections')

@section('main')

    <div class="colection-wrapper">
        <div class="max-w-[1440px] w-full mx-auto">
            <div class="max-w-[808px] text-white lg:mx-[108px] mx-10 my-[60px] lg:my-[57px] ">
                <div
                    class="lg:text-[40px] lg:leading-[48px] leading-[40px] text-[32px] dm-serif-display-regular mb-[15px]">{{ $category->name }}</div>
                <div class="text-[14px] dm-sans-4 leading-6">{{ $category->description }}</div>
            </div>
        </div>
    </div>

    <div class="w-full bg-[#E6E6E6] mt-10 ">
        <div class="w-full overflow-x-auto xl:min-w-[1140px] max-w-fit gap-4 mx-auto flex justify-between p-[10px]">

            <div class="flex gap-1.5 ">
                <div class="border border-[#0000004D] h-fit">
                    <select name="size" id="size"
                            class="pl-3 bg-white py-2.5 border-r-[10px] border-r-transparent focus:outline-none text-[13px] dm-sans-4 text-[#1A1817] h-[41px]">
                        <option value="Size">Size</option>
                        <option value="S">S</option>
                        <option value="M">M</option>
                        <option value="L">L</option>
                    </select>
                </div>

                <div class="border border-[#0000004D] h-fit">
                    <select name="size" id="size"
                            class="pl-3 bg-white  py-2.5 border-r-[10px] border-r-transparent focus:outline-none text-[13px] dm-sans-4 text-[#1A1817] h-[41px]">
                        <option value="Colour">Colour</option>
                        <option value="White">White</option>
                        <option value="Black">Black</option>
                        <option value="Red">Red</option>
                        <option value="Yellow">Yellow</option>
                    </select>
                </div>

                <div class="border border-[#0000004D] h-fit">
                    <select name="size" id="size"
                            class="pl-3 bg-white  py-2.5 border-r-[10px] border-r-transparent focus:outline-none text-[13px] dm-sans-4 text-[#1A1817] h-[41px]">
                        <option value="Style">Style</option>
                        <option value="Style1">Sty1</option>
                        <option value="Style2">Sty2</option>
                        <option value="Style3">Sty3</option>
                        <option value="Style4">Sty4</option>
                    </select>
                </div>

                <div class="border border-[#0000004D] h-fit">
                    <select name="size" id="size"
                            class="pl-3 bg-white  py-2.5 border-r-[10px] border-r-transparent focus:outline-none text-[13px] dm-sans-4 text-[#1A1817] h-[41px]">
                        <option value="Texture">Texture</option>
                        <option value="Texture1">Text1</option>
                        <option value="Texture2">Text2</option>
                        <option value="Texture3">Text3</option>
                        <option value="Texture4">Text4</option>
                    </select>
                </div>

                <div class="border border-[#0000004D] h-fit">
                    <select name="size" id="size"
                            class="pl-3 bg-white  py-2.5 border-r-[10px] border-r-transparent focus:outline-none text-[13px] dm-sans-4 text-[#1A1817] h-[41px]">
                        <option value="Pile">Pile</option>
                        <option value="Pile1">Pi1</option>
                        <option value="Pile2">Pi2</option>
                        <option value="Pile3">Pi3</option>
                        <option value="Pile4">Pi4</option>
                    </select>
                </div>

                <div class="border border-[#0000004D] h-fit">
                    <select name="size" id="size"
                            class="pl-3 bg-white  py-2.5 border-r-[10px] border-r-transparent focus:outline-none text-[13px] dm-sans-4 text-[#1A1817] h-[41px]">
                        <option value="Product">Product</option>
                        <option value="Product1">Prod1</option>
                        <option value="Product2">Prod2</option>
                        <option value="Product3">Prod3</option>
                        <option value="Product4">Prod4</option>
                    </select>
                </div>

                <div class="border border-[#0000004D] h-fit">
                    <select name="size" id="size"
                            class="pl-3 bg-white  py-2.5 border-r-[10px] border-r-transparent focus:outline-none text-[13px] dm-sans-4 text-[#1A1817] h-[41px]">
                        <option value="System">System</option>
                        <option value="System1">Sys1</option>
                        <option value="System2">Sys2</option>
                        <option value="System3">Sys3</option>
                        <option value="System4">Sys4</option>
                    </select>
                </div>

                <div class="border border-[#0000004D] h-fit">
                    <select name="size" id="size"
                            class="pl-3 bg-white  py-2.5 border-r-[10px] border-r-transparent focus:outline-none text-[13px] dm-sans-4 text-[#1A1817] h-[41px]">
                        <option value="Collaboration">Collaboration</option>
                        <option value="Collaboration1">Collaboration</option>
                        <option value="Collaboration2">Collaboration</option>
                        <option value="Collaboration3">Collaboration</option>
                        <option value="Collaboration4">Collaboration</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-[6px] ">
                <div class="dm-sans-5 text-sm text-[#1A1817] flex items-center opacity-40 min-w-max">{{ $productList->total() }} products</div>
                <div class="border border-[#0000004D] h-fit">
                    <select name="size" id="size"
                            class="pl-3 bg-white  py-2.5 border-r-[10px] border-r-transparent focus:outline-none text-[13px] dm-sans-6 text-[#1A1817] h-[41px]">
                        <option value="Size">Sort: Recommended</option>
                        <option value="ascending">A - Z</option>
                        <option value="descending">Z - A</option>
                        <option value="Latest">Latest</option>
                        <option value="Oldest">Oldest</option>
                    </select>
                </div>
            </div>

        </div>
    </div>

    <div class="w-full max-w-[1440px] mx-auto lg:px-40 lg:py-[30px] px-4 py-4">
        <div class="grid min-[1400px]:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-6">

            @if(isset($productList))
                @foreach($productList as $key => $product)
                    <div class="flex flex-col gap-5">
                        <a href="{{ route('collection',[$product->slug, base64_encode($product->variants[0]['id'])]) }}">
                            <div class="flex bg-[#F7F7F7] px-[22px] py-[42px] relative">
                                <img src="{{asset(PRODUCT_IMAGE_PATH.$product->images[0]['image_name'])}}" alt="collection1" class="relative lg:min-h-full max-h-[250px] lg:max-h-[309px] w-full object-contain">
                                <div class="absolute bottom-[11px] right-[9px] px-[11px] pt-3 pb-[13px] border border-[##B3B3B3] bg-white rounded-full">
                                    <img src="{{asset('assets/user/images/like.png')}}" class="w-[18px]"  alt="Like">
                                </div>
                            </div>
                        </a>
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center gap-2 truncate">

                                @php $extra_varians = 0; @endphp
                                @foreach($product->variants as $vk => $variant)
                                    @if($vk < 3)
                                        <a href="{{ route('collection',[$product->slug, base64_encode($variant->id)]) }}">
                                            <div class="border border-[#0000004D] rounded-full w-10 h-10 p-1.5 ">
                                                <div class="h-full w-full rounded-full" style="background-color: {{ $variant->color }};"></div>
                                            </div>
                                        </a>
                                    @else
                                        @php $extra_varians++; @endphp
                                    @endif
                                @endforeach

                                @if($extra_varians > 0)
                                    <a href="javascript:void(0);" class="text-sm text-black font-medium">+{{ $extra_varians }} More</a>
                                @endif

                            </div>

                            <div class="flex flex-col gap-[10px]">
                                <div class="dm-serif-display-regular text-base truncate">{{ $product->name }}</div>
                                <div class="flex gap-3">
                                    <span class="lg:text-base text-xs dm-sans-6 text-[#1A1817]">${{ $price = (isset($product->variants[0]['price']))? $product->variants[0]['price']: $product->price }}</span>
                                    <span class="line-through text-[#3333334D] lg:text-base text-xs dm-sans-6">{{ ($product->discount>0)? '$'.number_format(($price/$product->discount)+$price,2) :'' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif

        </div>
    </div>

    <div class="w-full max-w-[1440px] mx-auto lg:p-6 p-4 ">
        <div class="flex flex-col items-center justify-center gap-[23px] pb-20">
            <div class="dm-sans-6 text-base ">You have seen {{ isset($productList)? count($productList) : 0 }} of {{ $productList->perPage() }} products</div>
            <div class=" text-[#1A1817] flex text-center cursor-pointer gap-2 dm-sans-8 text-sm py-[9px]">

                @if($productList->currentPage() == 1)
                    <div class="flex border border-[#00000033] lg:px-[46px] px-[12px] lg:py-[18px] py-[8px] items-center justify-center">
                        <img src="{{asset('assets/user/images/Left.png')}}" alt="Left-arrow" class="w-4">
                    </div>
                @else
                    <a href="{{ route('collections',$category->slug) }}?page={{ $productList->currentPage()-1 }}" class="flex border border-[#00000033] lg:px-[46px] px-[12px] lg:py-[18px] py-[8px] items-center justify-center">
                        <img src="{{asset('assets/user/images/Left.png')}}" alt="Left-arrow" class="w-4">
                    </a>
                @endif

                @for($page_no = 1; $page_no <= $productList->lastPage(); $page_no++)
                    @if($productList->currentPage() == $page_no)
                        <div class="flex border border-[#000000] bg-[#F6F4EF] lg:px-[22px] w-9 lg:py-[13px] px-3 py-2 items-center justify-center">
                            <span class="text-[#000000] lg:text-[19px] text-[12px] dm-sans-5">{{ $page_no }}</span>
                        </div>
                    @else
                        <a href="{{ route('collections',$category->slug) }}?page={{ $page_no }}" class="flex border border-[#00000033] lg:px-[22px] lg:py-[13px] w-9 px-3 py-2 items-center justify-center">
                            <span class="text-[#00000080] lg:text-[19px] text-[12px] dm-sans-5">{{ $page_no }}</span>
                        </a>
                    @endif
                @endfor

                @if($productList->currentPage() == $productList->lastPage())
                    <div class="flex border border-[#00000033] lg:px-[46px] px-[12px] lg:py-[18px] py-2 items-center justify-center">
                        <img src="{{asset('assets/user/images/Right.png')}}" alt="Left-arrow" class="w-4">
                    </div>
                @else
                    <a href="{{ route('collections',$category->slug) }}?page={{ $productList->currentPage()+1 }}" class="flex border border-[#00000033] lg:px-[46px] px-[12px] lg:py-[18px] py-2 items-center justify-center">
                        <img src="{{asset('assets/user/images/Right.png')}}" alt="Left-arrow" class="w-4">
                    </a>
                @endif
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
