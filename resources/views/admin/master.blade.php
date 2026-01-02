<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
      data-sidebar-image="none" data-preloader="enable">
<head>

    <meta charset="utf-8"/>
    <title>@yield('title') | {{env('APP_NAME')}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('admin.layouts.header-links')
    @stack('style-link')
    @stack('style')
    @yield('style')
</head>

<body>

<!-- Begin page -->
<div id="layout-wrapper">

    @include('admin.layouts.header')

    <!-- removeNotificationModal -->
    @stack('modal')
    @stack('offcanvasa')

    {{-- Profile Setting --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="profileSetting" aria-labelledby="profileSettingLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="profileSettingLabel">Profile Setting</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <form method="post" id="profileSettingForm">
            @csrf
            <div class="offcanvas-body p-0 overflow-hidden">
                <div data-simplebar style="height: calc(100vh - 112px);">
                    <div class="acitivity-timeline p-4">
                        <div class="text-center">
                            <div class="profile-user position-relative d-inline-block mx-auto  mb-4">
                                <img src="{{ Auth::guard('admin')->user()->profile_img }}" class="rounded-circle avatar-xl img-thumbnail user-profile-image" alt="user-profile-image">
                                <div class="avatar-xs p-0 rounded-circle profile-photo-edit">
                                    <input id="profile-img-file-input" type="file" name="profile_image" class="profile-img-file-input">
                                    <label for="profile-img-file-input" class="profile-photo-edit avatar-xs">
                                        <span class="avatar-title rounded-circle bg-light text-body">
                                            <i class="ri-camera-fill"></i>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="">
                            <label for="profileNameInput" class="form-label">Name</label>
                            <input type="text" name="profile_name" class="form-control" id="profileNameInput" placeholder="Enter your name" value="{{ Auth::guard('admin')->user()->name }}">
                            <label id="profile-name-error" class="text-danger error" for="profileNameInput" style="display: none"></label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="offcanvas-foorter border p-3 text-center">
                <button type="submit" name="submit" value="submit" class="btn btn-primary" id="profileUpdateButton"><i class="bx bx-loader spinner me-2" style="display: none" id="profileUpdateBtnSpinner"></i>Updates</button>
            </div>
        </form>
    </div>

    {{-- Change Password --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="changePassword" aria-labelledby="changePasswordLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="changePasswordLabel">Change Password</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <form method="post" id="changePasswordForm">
            @csrf
            <div class="offcanvas-body p-0 overflow-hidden">
                <div class="acitivity-timeline p-4">
                    <div class="mb-2">
                        <label for="oldPasswordInput" class="form-label">Old Password*</label>
                        <div class="position-relative auth-pass-inputgroup">
                            <input type="password" class="form-control pe-5 password-input"
                                   name="oldPassword" placeholder="Enter current password" id="oldPasswordInput">
                            <label id="old-password-error" class="text-danger error" for="password" style="display: none"></label>
                            <button
                                class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon material-shadow-none"
                                type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="newPasswordInput" class="form-label">New Password*</label>
                        <div class="position-relative auth-pass-inputgroup">
                            <input type="password" class="form-control pe-5 password-input"
                                   name="newPassword" placeholder="Enter new password" id="newPasswordInput">
                            <label id="new-password-error" class="text-danger error" for="password" style="display: none"></label>
                            <button
                                class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon material-shadow-none"
                                type="button" id="password-addon1"><i class="ri-eye-fill align-middle"></i></button>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="confirmPasswordInput" class="form-label">Confirm Password*</label>
                        <div class="position-relative auth-pass-inputgroup">
                            <input type="password" class="form-control pe-5 password-input"
                                   name="confirmPassword" placeholder="Enter confirm password" id="confirmPasswordInput">
                            <label id="confirm-password-error" class="text-danger error" for="password" style="display: none"></label>
                            <button
                                class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon material-shadow-none"
                                type="button" id="password-addon2"><i class="ri-eye-fill align-middle"></i></button>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <button type="submit" name="submit" value="submit" class="btn btn-primary" id="changePasswordButton"><i class="bx bx-loader spinner me-2" style="display: none" id="changePasswordBtnSpinner"></i>Change Password</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="NotificationModalbtn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-2 text-center">
                        <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                        <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                            <h4>Are you sure ?</h4>
                            <p class="text-muted mx-4 mb-0">Are you sure you want to remove this Notification ?</p>
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn w-sm btn-danger" id="delete-notification">Yes, Delete It!
                        </button>
                    </div>
                </div>

            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>
    <!-- ========== App Menu ========== -->
    @include('admin.layouts.sidebar')
    <!-- Left Sidebar End -->
    <!-- Vertical Overlay-->
    <div class="vertical-overlay"></div>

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

        @include('admin.layouts.footer')
    </div>
    <!-- end main content-->

</div>
<!-- END layout-wrapper -->


<!--start back-to-top-->
<button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
    <i class="ri-arrow-up-line"></i>
</button>
<!--end back-to-top-->

<!--preloader-->
<div id="preloader">
    <div id="status">
        <div class="spinner-border text-primary avatar-sm" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
</div>

@include('admin.layouts.theme-setting')

@include('admin.layouts.footer-links')
@include('admin.layouts.common-js')
@stack('script-link')
@stack('script')
@yield('script')
</body>
</html>
