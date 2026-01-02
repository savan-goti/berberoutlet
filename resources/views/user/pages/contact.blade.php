@extends('user.master')
@section('title','contact')

@section('main')


    <div class="w-full max-w-[1440px] mx-auto">
        <div class="flex lg:gap-[104px] gap-6 lg:items-end flex-col lg:flex-row px-6 lg:mt-36 mt-6 lg:mb-[71px] mb-6">
            <div class="flex flex-col gap-[11px] lg:min-w-[372px] lg:max-w-[372px]">
                <div class="dm-serif-display-regular text-[#1A1817] lg:text-[40px] text-3xl">
                    Contact Us
                </div>
                <div class="text-[#1A181799] dm-sans-4 text-[16px] leading-7 w-full">
                    <span class="dm-sans-5 text-[#1a1817]">Free shipping</span> in the
                    <span class="dm-sans-5 text-[#1a1817]">Netherlands | Free worldwide
              shipment</span> of all Beni Ouarain rugs | Worldwide shipping.
                </div>
            </div>
            <div class="w-full">
                <img src="assets/user/images/contact1.png" class="lg:min-h-[350px] min-h-[250px] object-cover mb-[9px]" alt />
            </div>
        </div>
        <div class="h-[1px] max-w-full bg-[#1A18174D] mx-6"></div>
        <div class="px-6 my-6">
            <div class="lg:my-20 max-w-[600px] mx-auto">
                <form class="w-full grid grid-cols-2 lg:gap-6 gap-4">
                    <input type="text" placeholder="First Name" name="firstName" class="col-span-2 px-[17px] py-[13px] border border-[#1A181726] bg-[#F4F4F4] focus:outline-none dm-sans-5text-[#1A1817] text-sm h-11" />
                    <input type="email" placeholder="Email" name="email" class="px-[17px] py-[13px] border border-[#1A181726] bg-[#F4F4F4] focus:outline-none dm-sans-5text-[#1A1817] text-sm h-11" />
                    <input type="text" placeholder="Subject" name="subject" class="px-[17px] py-[13px] border border-[#1A181726] bg-[#F4F4F4] focus:outline-none dm-sans-5text-[#1A1817] text-sm h-11" />
                    <textarea placeholder="Message" name="message" class="col-span-2 px-[17px] py-[13px] border border-[#1A181726] bg-[#F4F4F4] focus:outline-none dm-sans-5text-[#1A1817] text-sm h-[200px] min-h-11"></textarea>
                    <button class="col-span-2 dm-sans-8 text-sm text-white bg-[#1A1817] h-[52px] py-[11px]">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
        <div class="h-[1px] max-w-full bg-[#1A18174D] mx-6"></div>
        <div class="lg:my-20 my-6 px-6 flex xl:gap-20 lg:gap-10 gap-6 max-lg:flex-col lg:items-center">
            <div class>
                <img src="assets/user/images/contact2.png" class="lg:max-w-[708px] w-full max-lg:max-h-96 max-lg:w-full object-cover" alt />
            </div>
            <div class="lg:min-w-[520px] lg:max-w-[520px] w-full">
                <div class="dm-serif-display-regular lg:text-[32px] text-[28px] text-[#1A1817] mb-2">
                    Planning to visit our showroom?
                </div>
                <div class="dm-sans-4 text-[#1A1817CC] text-[14px] leading-6 mb-[37px]">
                    If you are interested in purchasing a more exclusive rug (value of 1000€ or more) it is possible to arrange for a visit to our exclusive showroom to see the Moroccan rug before making your decision.
                    <span class="text-[#1A1817] dm-sans-7">Book an appointment</span> through this link
                    <span class="text-[#1A1817] dm-sans-7 underline underline-offset-4">Book
              Now</span> or by calling us on
                    <span class="text-[#1A1817] dm-sans-7 underline underline-offset-4">+31(0)850602096</span>.
                </div>
                <div class="dm-serif-display-regular text-[24px] leading-10 text-[#1A1817] mb-[13px]">
                    Beni Ouarain Outlet
                </div>
                <div class="flex flex-col gap-2.5 mb-12">
                    <div class="flex gap-1.5 items-center">
                        <div class="w-fit">
                            <img src="assets/user/images/map-pin-filled.png" class="w-4" alt />
                        </div>
                        <div class="dm-sans-6 text-sm text-[#1A1817CC]">
                            Amsterdam, The Nederlands
                        </div>
                    </div>
                    <div class="flex gap-1.5 items-center">
                        <div class="w-fit">
                            <img src="assets/user/images/phone-filled.png" class="w-4" alt />
                        </div>
                        <div class="dm-sans-6 text-sm text-[#1A1817CC]">
                            +31 (0) 85 06 020 96
                        </div>
                    </div>
                    <div class="flex gap-1.5 items-center">
                        <div class="w-fit">
                            <img src="assets/user/images/mail-filled.png" class="w-4" alt />
                        </div>
                        <div class="dm-sans-6 text-sm text-[#1A1817CC]">
                            info@beniouarainoutlet•com
                        </div>
                    </div>
                </div>
                <div class="flex lg:gap-8 gap-6 flex-wrap mb-10">
                    <div class="flex flex-col gap-2">
                        <div class="text-[#1A181766] dm-sans-5 text-sm">KvK nummer</div>
                        <div class="text-[#1A1817CC] dm-sans-6 text-sm">88934802</div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <div class="text-[#1A181766] dm-sans-5 text-sm">VAT number</div>
                        <div class="text-[#1A1817CC] dm-sans-6 text-sm">
                            NL864828470B01
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div class="text-[#1A181766] dm-sans-5 text-sm">
                            Registration number
                        </div>
                        <div class="text-[#1A1817CC] dm-sans-6 text-sm">88934802</div>
                    </div>
                </div>
                <div class="dm-serif-display-regular text-[24px] leading-10 text-[#1A1817] mb-[5px]">
                    Press Enquires
                </div>
                <div class="text-[#1A1817CC] dm-sans-4 text-[14px] leading-6">
                    Send an e-mail for all press questions:
                    <span class="dm-sans-6 text-[#1A1817]">info@beniouarainoutlet.com</span>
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
