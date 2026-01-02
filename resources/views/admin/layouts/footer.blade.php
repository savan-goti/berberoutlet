<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <script>document.write(new Date().getFullYear())</script>
                © {{env('APP_NAME')}}.
            </div>
            <div class="col-sm-6">
                <div class="text-sm-end d-none d-sm-block">
                    Design & Develop by TshrXD
                </div>
            </div>
        </div>
    </div>
</footer>



<script>
    $(document).ready(function () {

        $("#profileSettingForm").validate({
            rules: {
                profile_name: {
                    required: true,
                }
            },
            messages: {
                profile_name: {
                    required: "The name field is required.",
                }
            },
            errorPlacement: function (error, element) {
                element.after(error);
            },
            errorClass: "text-danger",
            submitHandler: function (form, e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ route('admin.profile.update',Auth::guard('admin')->user()->id) }}",
                    method: "post",
                    dataType: "json",
                    data: new FormData(form),
                    processData: false,
                    contentType: false,
                    cache: false,
                    beforeSend: function () {
                        $('#profileUpdateButton').attr('disabled', true);
                        $("#profileUpdateBtnSpinner").show();
                    },
                    success: function (result) {
                        sendSuccess(result.message);
                        $('#headerProfileName').html(result.data.name);
                        $('#headerProfileImage').attr('src',result.data.imageName);
                        $('.btn-close').click();
                    },
                    error: function (xhr) {
                        let data = xhr.responseJSON;
                        if (data.hasOwnProperty('error')) {
                            if (data.error.hasOwnProperty('profile_name')) {
                                $("#profile-name-error").html(data.error.profile_name).show();
                            }
                        } else if (data.hasOwnProperty('message')) {
                            actionError(xhr, data.message)
                        } else {
                            actionError(xhr);
                        }
                    },
                    complete: function () {
                        $('#profileUpdateButton').attr('disabled', false);
                        $("#profileUpdateBtnSpinner").hide();
                    },
                });
            }
        });

        $("#changePasswordForm").validate({
            rules: {
                oldPassword: {
                    required: true,
                },
                newPassword: {
                    required: true,
                    minlength: 6
                },
                confirmPassword: {
                    required: true,
                    equalTo: '[name="newPassword"]'
                }
            },
            messages: {
                oldPassword: {
                    required: "The old Password field is required.",
                },
                newPassword: {
                    required: "The new password field is required.",
                    minlength: "Password must be at least 6 characters long."
                },
                confirmPassword: {
                    required: "The confirm password field is required.",
                    equalTo: "Passwords do not match with new password."
                }
            },
            errorPlacement: function (error, element) {
                element.after(error);
            },
            errorClass: "text-danger",
            submitHandler: function (form, e) {
                e.preventDefault();
                $.ajax({
                    url: "{{route('admin.change.password',Auth::guard('admin')->user()->id)}}",
                    method: "post",
                    dataType: "json",
                    data: new FormData(form),
                    processData: false,
                    contentType: false,
                    cache: false,
                    beforeSend: function () {
                        $('#changePasswordButton').attr('disabled', true);
                        $("#changePasswordBtnSpinner").show();
                    },
                    success: function (result) {
                        sendSuccess(result.message);
                        $('.btn-close').click();
                        $('#changePasswordForm')[0].reset();
                    },
                    error: function (xhr) {
                        let data = xhr.responseJSON;
                        if (data.hasOwnProperty('error')) {
                            if (data.error.hasOwnProperty('oldPassword')) {
                                $("#old-password-error").html(data.error.oldPassword).show();
                            }
                            if (data.error.hasOwnProperty('newPassword')) {
                                $("#new-password-error").html(data.error.newPassword).show();
                            }
                            if (data.error.hasOwnProperty('confirmPassword')) {
                                $("#confirm-password-error").html(data.error.confirmPassword).show();
                            }
                        } else if (data.hasOwnProperty('message')) {
                            actionError(xhr, data.message)
                        } else {
                            actionError(xhr);
                        }
                    },
                    complete: function () {
                        $('#changePasswordButton').attr('disabled', false);
                        $("#changePasswordBtnSpinner").hide();
                    },
                });
            }
        });
    });
</script>
