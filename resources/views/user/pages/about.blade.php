@extends('user.master')
@section('title','About Us')

@section('main')

    <div class="about-wrapper p-4">
        <div class="max-w-[600px] w-full bg-white px-14 pb-12 pt-[45px] flex flex-col items-center gap-[23px]">
            <div class="lg:text-[40px] text-[32px] dm-serif-display-regular text-[#1A1817]">
                Our Story
            </div>
            <div class="dm-sans-5 text-[#1A1817]/60 text-[16px] leading-7 text-center">
                Traditional Berber Rugs In Worldwide Households Of Today and Tomorrow.
            </div>
        </div>
    </div>
    <div class="max-w-[1440px] w-full mx-auto lg:mt-[90px] mt-10 lg:mb-[94px] mb-10">
        <div class="dm-serif-display-regular lg:text-[32px] lg:leading-[48px] text-[24px] text-[#1A1817] lg:mb-[84px] mb-10 lg:px-[108px] px-4">
            We are Beni Ouarain Outlet. Our story begins on the Atlas Mountains in Morocco, where families in Berber villages would weave carpets. These authentic Moroccan Berber mats are called the Boucherouite, Beni Ouarain, Azilal, Beni Mguild, Talsint, Beni Mrirt
            and much more.
        </div>

        <div class="lg:px-[108px] px-4 flex flex-col gap-[18px] lg:mb-[97px] mb-10">
            <div class="dm-sans-4 text-[#1A1817] text-[14px] leading-6">
                Between the Atlas Mountains of Morocco lived a family with a passion. It all began with two dedicated women. The women were born into a family of weavers with knowledge passed from one mother to another. As they stood upon the mountain they vowed to showcase
                their hand crafted rugs to the rest of the world. And this is exactly what they did.
            </div>
            <div class="dm-sans-4 text-[#1A1817] text-[14px] leading-6">
                They took a family trip to the village market to purchase the local, natural wool and started the week with the first step of hand spinning the wool. Then came the knotting process which had taken great skill to ensure the rug is truly dense. Each knot
                needed to be individually tied and cut so they worked night and day until they reached the end of the week with one meter. They continued for weeks on end until their craft was perfected.
            </div>
            <div class="dm-sans-4 text-[#1A1817] text-[14px] leading-6">
                The youngest son of the family questioned what was on the other side of the rug, once his mother turned it around to reveal no pattern she then had an idea. The Beni Ourain style rugs were developed to be used as two sided. A summer side with the pile
                facing down to keep things cooler and a winter side with the pile side facing up to keep things warmer.
            </div>
            <div class="dm-sans-4 text-[#1A1817] text-[14px] leading-6">
                The oldest daughter of the family suggested they represent the family’s life through the rug. Aside from the passion and effort put into the crafting of the rug itself, the designs were more unique than before. The two women followed the idea of their
                rural life, family, nature and religious beliefs. They used these elements to create intricate designs and patterns that made the rugs special to them. In hopes they would be special to someone else, the women started to sell their rugs
                across the world. Every Berber Rug is a piece of art with a purpose and a powerful story of a family living between the Atlas Mountains.
            </div>
        </div>
        <div class="lg:px-[108px] px-4 lg:mb-[91px] mb-10 grid sm:grid-cols-2 grid-cols-1 lg:gap-14 gap-4">
            <img src="{{asset('assets/user/images/aboutImage1.png')}}" class="md:h-[480px] h-[300px] w-full object-cover" alt="" />
            <img src="{{asset('assets/user/images/aboutImage2.png')}}" class="md:h-[480px] h-[300px] w-full object-cover" alt="" />
        </div>
        <div class="dm-serif-display-regular lg:text-[32px] lg:leading-[48px] text-[24px] text-[#1A1817] mb-5 lg:px-[108px] px-4">
            Zanafi Rugs
        </div>

        <div class="lg:px-[108px] px-4 flex flex-col gap-[18px] lg:mb-[97px] mb-10">
            <div class="dm-sans-4 text-[#1A1817] text-[14px] leading-6">
                Zanafi rugs are constructed in the traditional way by craftswomen of the Zanafi tribe. Using skills handed down from generation to generation, they feature zigzags, diamonds and diamond shapes, and feature flat weaving construction using 100% virgin wool.
                Crafted on the slopes of the High Atlas Mountains, the traditional home of the Zanafi tribe, each piece in this comprehensive collection offers a unique, hand-crafted example of the luxurious beauty that the Berber craft is so famous for.
            </div>
            <div class="dm-sans-4 text-[#1A1817] text-[14px] leading-6">
                Rich, vibrant colors blend with stunning angular designs to create striking, beautiful rugs that resonate with the spirit and character of its makers. From beautiful blues and stunning oranges to grey mixes that bring out the depth of the material, each
                Zanafi rug has a striking presence that draws the eye. Ideal as a centerpiece for any space, the pure wool, handcrafted rugs not only look amazing, but have a tactile quality that is unlike anything you have experienced before.
            </div>
            <div class="dm-sans-4 text-[#1A1817] text-[14px] leading-6">
                Hand knotted, the combination of fine craftsmanship and soft, supple natural wool create wonderful rugs that are hard wearing, age beautifully and have a wonderfully soft tactile quality. Luxurious rugs based on traditions that stretch back through history,
                they bring traditional Morocco into your home in a way few others can. The craftswomen pour their heart’s and souls into each piece, and that passion for the work, the traditions and skills shine through in each rug.
            </div>
            <div class="dm-sans-4 text-[#1A1817] text-[14px] leading-6">
                Our Zanafi range has something for everyone, with their unique style and beautiful handmade construction these are the luxurious answer for any room. Choose your Zanafi piece today, a culmination of centuries of learning and skill created for the modern
                world. With so many options, there is a design to suit any room or taste, but whatever your choice, quality, heritage and the Zanafi story are all included in each piece.
            </div>
        </div>
        <div class="lg:px-[108px] px-4 lg:mb-[104px] mb-10">
            <img src="{{asset('assets/user/images/aboutImage3.png')}}" class="max-h-[480px] w-full object-cover" alt="" />
        </div>
        <div class="relative">
            <div id="scrollContainer" class="lg:px-[108px] px-4 lg:mb-[91px] mb-10 overflow-x-auto hide-scrollbar flex lg:gap-14 gap-4">
                <div class="w-full lg:max-w-[584px] lg:min-w-[584px] max-w-[300px] min-w-[300px]">
                    <img src="{{asset('assets/user/images/aboutProduct1.png')}}" class="lg:h-[400px] h-[300px] w-full object-cover" alt="" />
                    <div class="mt-[23px]">
                        <div class="dm-serif-display-regular text-2xl text-[#1A1817] mb-[9px]">
                            Beni Mguild
                        </div>
                        <div class="dm-sans-4 text-[#1A1817] text-[14px] leading-7 mb-[25px]">
                            Beni Mguild rugs, from Morocco's western central Middle Atlas, feature bold, flowing designs inspired by flat weave patterns, adapted into hand-knotted pile creations that reflect the weaver's vibrant spirit.
                        </div>
                        <button class="bg-[#F4F4F4] border border-[#1A1817] py-[9px] pl-6 pr-[21px] dm-sans-8 text-[#1A1817] text-[14px] leading-6 flex gap-2.5">
                            <span>Explore</span>

                            <img src="{{asset('assets/user/images/arrow-right.png')}}" class="w-6" alt="" />
                        </button>
                    </div>
                </div>
                <div class="w-full lg:max-w-[584px] lg:min-w-[584px] max-w-[300px] min-w-[300px]">
                    <img src="{{asset('assets/user/images/aboutProduct1.png')}}" class="lg:h-[400px] h-[300px] w-full object-cover" alt="" />
                    <div class="mt-[23px]">
                        <div class="dm-serif-display-regular text-2xl text-[#1A1817] mb-[9px]">
                            Tuareg Mats
                        </div>
                        <div class="dm-sans-4 text-[#1A1817] text-[14px] leading-7 mb-[25px]">
                            These mats have been an integral part of the nomadic lifestyle of the Tuareg for thousands of years, offering simple designs and unique materials, resulting in a beautifully original option for any interior space.
                        </div>
                        <button class="bg-[#F4F4F4] border border-[#1A1817] py-[9px] pl-6 pr-[21px] dm-sans-8 text-[#1A1817] text-[14px] leading-6 flex gap-2.5">
                            <span>Explore</span>

                            <img src="{{asset('assets/user/images/arrow-right.png')}}" class="w-6" alt="" />
                        </button>
                    </div>
                </div>
                <div class="w-full lg:max-w-[584px] lg:min-w-[584px] max-w-[300px] min-w-[300px]">
                    <img src="{{asset('assets/user/images/aboutProduct1.png')}}" class="lg:h-[400px] h-[300px] w-full object-cover" alt="" />
                    <div class="mt-[23px]">
                        <div class="dm-serif-display-regular text-2xl text-[#1A1817] mb-[9px]">
                            Boujaad
                        </div>
                        <div class="dm-sans-4 text-[#1A1817] text-[14px] leading-7 mb-[25px]">
                            The Boujaad region in Eastern Haouz produces stunning Moroccan rugs with a coarse structure similar to Middle Atlas styles but featuring uniquely distinctive designs unlike traditional rugs from other areas.
                        </div>
                        <button class="bg-[#F4F4F4] border border-[#1A1817] py-[9px] pl-6 pr-[21px] dm-sans-8 text-[#1A1817] text-[14px] leading-6 flex gap-2.5">
                            <span>Explore</span>

                            <img src="{{asset('assets/user/images/arrow-right.png')}}" class="w-6" alt="" />
                        </button>
                    </div>
                </div>
            </div>
            <div id="leftButton" class="absolute lg:left-16 left-6 top-1/2 -translate-y-1/2 p-2 bg-white cursor-pointer">
                <img src="{{asset('assets/user/images/arrow-left.png')}}" class="lg:w-8 w-5" alt="" />
            </div>
            <div id="rightButton" class="absolute lg:right-16 right-6 top-1/2 -translate-y-1/2 p-2 bg-white cursor-pointer">
                <img src="{{asset('assets/user/images/arrow-right.png')}}" class="lg:w-8 w-5" alt="" />
            </div>
        </div>
        <div class="flex lg:gap-32 items-center gap-6 max-lg:flex-col lg:px-[108px] px-4 max-lg:pt-6">
            <div class="lg:max-w-[600px] lg:min-w-[360px] w-full">
                <div class="flex flex-col gap-[17px] mb-[25px]">
                    <div class="flex justify-between">
                        <div class="dm-sans-4 text-[14px] leading-6 text-[#1A1817]">
                            Development
                        </div>
                        <div class="dm-sans-7 text-[14px] leading-6 text-[#1A1817]">
                            90%
                        </div>
                    </div>
                    <div class="w-full min-h-0.5 bg-[#E1E1E1] relative">
                        <div class="w-[90%] min-h-0.5 bg-[#1A1817] absolute top-0 left-0"></div>
                    </div>
                </div>
                <div class="flex flex-col gap-[17px] mb-[25px]">
                    <div class="flex justify-between">
                        <div class="dm-sans-4 text-[14px] leading-6 text-[#1A1817]">
                            Design
                        </div>
                        <div class="dm-sans-7 text-[14px] leading-6 text-[#1A1817]">
                            80%
                        </div>
                    </div>
                    <div class="w-full h-0.5 bg-[#E1E1E1] relative">
                        <div class="w-[80%] h-0.5 bg-[#1A1817] absolute top-0 left-0"></div>
                    </div>
                </div>
                <div class="flex flex-col gap-[17px]">
                    <div class="flex justify-between">
                        <div class="dm-sans-4 text-[14px] leading-6 text-[#1A1817]">
                            Marketing
                        </div>
                        <div class="dm-sans-7 text-[14px] leading-6 text-[#1A1817]">
                            70%
                        </div>
                    </div>
                    <div class="w-full h-0.5 bg-[#E1E1E1] relative">
                        <div class="w-[70%] h-0.5 bg-[#1A1817] absolute top-0 left-0"></div>
                    </div>
                </div>
            </div>
            <div class="dm-serif-display-regular xl:text-[32px] lg:max-w-[496px] lg:leading-[48px] text-[24px] text-[#1A1817] mb-5">
                So We Took The Challenge & What We Did There in Just 3 Years, Was Truly Amazing & a Great Business Achievement Indeed.
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script src="{{asset('assets/user/js/about.js')}}" defer></script>
    <script !src="">
        $(document).ready(function (){

        });
    </script>
@endsection
