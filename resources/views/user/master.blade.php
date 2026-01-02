<!doctype html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <title>@yield('title') | {{env('APP_NAME')}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('user.layouts.header-links')
    @stack('style-link')
    @stack('style')
    <style>
        /* Offcanvas modal */
        .offcanvas {
            position: fixed;
            top: 0;
            right: -440px; /* Initially hidden */
            width: 440px;
            height: 100%;
            background: #fff;
            box-shadow: -2px 0 5px rgba(0, 0, 0, 0.2);
            transition: right 0.3s ease-in-out;
        }

        /* Show modal */
        .offcanvas.active {
            right: 0;
        }

        /* Close button */
        .close-btn {
            background: none;
            border: none;
            cursor: pointer;
            position: absolute;
            top: 14px;
            right: 16px;
        }
        .close-btn i {
            font-size: 23px;
        }
        .offcanvas-header-div {
            border-bottom: 1px solid #e9ebec;
            padding: 20px;
            font-weight: 500;
        }
        .offcanvas-body-div {
            padding: 20px;
            max-height: calc(93vh - 150px); /* Prevents overflow */
            overflow-y: auto;
        }
        .offcanvas-footer-div {
            border-top: 1px solid #e9ebec;
            padding: 20px;
            bottom: 0;
        }

        .header-icon-container {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .header-icon {
            position: relative;
            font-size: 21px;
        }

        .header-badge {
            position: absolute;
            top: 0px;
            right: -9px;
            font-size: 8px;
            background-color: #ddd;
            color: black;
            padding: 2px 6px;
            border-radius: 50%;
        }

        .header-badge-dark {
            background-color: brown;
            color: white;
        }

    </style>
    @yield('style')
</head>

<body class="bg-[#F4F4F4]">

<!-- Begin page -->
<div id="layout-wrapper">

    @include('user.layouts.header')

    <!-- removeNotificationModal -->
    @stack('modal')
    @stack('offcanvasa')

    <div class="offcanvas" id="cartModal" >
        <div class="offcanvas-header-div">
            <button class="close-btn" id="closeOffcanvas"><i class="ri-close-line"></i> </button>
            <h2 class="dm-serif-display-regular text-[#1A1817] text-xl">Your Cart</h2>
        </div>
        <div class="offcanvas-body-div px-10 cartModalList">

        </div>
        <div class="offcanvas-footer-div">
            <div class="mb-2">
                <div class="flex justify-between items-center">
                    <div class="dm-sans-4 dm-serif-display-regular text-[#1A1817] text-xl text-base">Total</div>
                    <div class="dm-sans-9 text-[#1A1817] text-base" id="sub-total-cart-item-modal-price">$0</div>
                </div>
            </div>
            <div class="flex">
                <a href="{{ route('cart') }}" class=" w-[50%] justify-center dm-sans-8 text-center text-[#1A1817] sm:text-base text-sm py-2.5 border border-[#1A1817]">
                    View Cart
                </a>
                <a href="{{ route('checkout') }}" class="ml-2 w-[50%] justify-center dm-sans-8 text-center text-white bg-[#1A1817] sm:text-base text-sm py-2.5 border border-[#1A1817]">
                    Checkout
                </a>
            </div>
        </div>
    </div>



    <!-- ========== App Menu ========== -->
{{--    @include('user.layouts.sidebar')--}}
    <!-- Left Sidebar End -->

    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">
                @yield('main')
            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        @include('user.layouts.footer')
    </div>
    <!-- end main content-->

</div>
<!-- END layout-wrapper -->



@include('user.layouts.footer-links')
@include('admin.layouts.common-js')
@stack('script-link')
@stack('script')
@yield('script')
</body>
</html>
