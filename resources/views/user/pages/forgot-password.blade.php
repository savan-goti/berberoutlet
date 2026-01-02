<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>
    <meta charset="utf-8" />
    <title>Forgot Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('admin.layouts.header-links')

</head>

<body>
<div class="auth-page-wrapper pt-5 mt-5">
    <div class="auth-page-content">
        <div class="container mt-5">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center mt-sm-5 mb-4 text-white-50">
                        <div>
                            <a href="#" class="d-inline-block auth-logo">
                                <img src="{{asset('assets/logo/main.png')}}" alt="" height="20" class="w-100">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card mt-4">
                        <div class="card-body p-4">
                            <div class="text-center mt-2">
                                <h5 class="text-primary">Forgot your password?</h5>
                                <p class="text-muted">Enter your email address to reset your password to {{env('APP_NAME')}}.</p>
                            </div>
                            <div class="p-2 mt-4">
                                <form id="forgetPasswordForm">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Id</label>
                                        <input type="text" class="form-control" id="email" placeholder="Enter email id"
                                               name="email">
                                        <label id="email-error" class="text-danger error" for="email" style="display: none"></label>
                                    </div>
                                    <div class="mt-4">
                                        <button type="submit" class="btn btn-primary w-100 rounded-pill" id="forgetPasswordButton"><i class="bx bx-loader spinner me-2" style="display: none" id="forgetPasswordBtnSpinner"></i>Submit</button>
                                    </div>

                                    <div class="mt-4">
                                        <div>Don't have an account? <a href="{{ route('register') }}">Register Here</a></div>
                                        <div class="mt-1">Already have an account? <a href="{{ route('login') }}">Login here</a></div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- end card body -->
                    </div>

                </div>
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end auth page content -->

    <!-- footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center">
                        <p class="mb-0 text-muted">&copy;
                            <script>document.write(new Date().getFullYear())</script> {{env('APP_NAME')}}. Crafted with <i class="mdi mdi-heart text-danger"></i> by TshrXD
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- end Footer -->
</div>
<!-- end auth-page-wrapper -->

@include('admin.layouts.footer-links')
@include('admin.layouts.common-js')
<script !src="">
    $(document).ready(function(){
        $("#forgetPasswordForm").validate({
            rules: {
                email: {
                    required: true,
                    email: true,
                }
            },
            messages: {
                email: {
                    required: "The email field is required.",
                    email: "The email must be a valid email address.",
                }
            },
            errorPlacement: function (error, element) {
                element.after(error);
            },
            errorClass: "text-danger",
            submitHandler: function (form, e) {
                e.preventDefault();
                $.ajax({
                    url: "{{route('forget-password-action')}}",
                    method: "post",
                    dataType: "json",
                    data: new FormData(form),
                    processData: false,
                    contentType: false,
                    cache: false,
                    beforeSend: function () {
                        $('#forgetPasswordButton').attr('disabled', true);
                        $("#forgetPasswordBtnSpinner").show();
                    },
                    success: function (result) {
                        sendSuccess(result.message);
                        $('#email').val('');
                    },
                    error: function (xhr) {
                        let data = xhr.responseJSON;
                        if (data.hasOwnProperty('error')) {
                            if (data.error.hasOwnProperty('email')) {
                                $("#email-error").html(data.error.email).show();
                            }
                            if (data.error.hasOwnProperty('password')) {
                                $("#password-error").html(data.error.password).show();
                            }
                        } else if (data.hasOwnProperty('message')) {
                            actionError(xhr, data.message)
                        } else {
                            actionError(xhr);
                        }
                    },
                    complete: function () {
                        $('#forgetPasswordButton').attr('disabled', false);
                        $("#forgetPasswordBtnSpinner").hide();
                    },
                });
            }
        });
    });
</script>
</body>
</html>
