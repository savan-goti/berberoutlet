@extends('admin.master')
@section('title','Category')
@section('main')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Users List</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Users List</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="ajax-datatables" class="display table table-bordered dt-responsive" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editUserFormModal" tabindex="-1" aria-labelledby="editUserFormModalLabel">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserFormModalLabel">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" id="editUserForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" class="edit-id" value="">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div>
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input type="text" class="form-control edit-first_name" name="first_name" placeholder="Enter first name">
                                    <label id="first_name-edit-error" class="text-danger error" for="first_name" style="display: none"></label>
                                </div>
                            </div>
                            <div class="col-xxl-12">
                                <div>
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control edit-last_name" name="last_name" placeholder="Enter last name">
                                    <label id="last_name-edit-error" class="text-danger error" for="last_name" style="display: none"></label>
                                </div>
                            </div>
                            <div class="col-xxl-12">
                                <div>
                                    <label for="email" class="form-label">email</label>
                                    <input type="text" class="form-control edit-email" name="email" placeholder="Enter email">
                                    <label id="email-edit-error" class="text-danger error" for="email" style="display: none"></label>
                                </div>
                            </div>
                            <div class="col-xxl-12">
                                <div>
                                    <label for="phone" class="form-label">phone</label>
                                    <input type="text" class="form-control edit-phone" name="phone" placeholder="Enter phone">
                                    <label id="phone-edit-error" class="text-danger error" for="phone" style="display: none"></label>
                                </div>
                            </div>
                            <div class="col-xxl-12">
                                <div>
                                    <label for="image" class="form-label">Image</label>
                                    <input type="file" class="form-control" name="image" accept="image/*" onchange="UploadFileURL(this, 'filePreview')">
                                    <label id="image-edit-error" class="text-danger error" for="image" style="display: none"></label>
                                </div>
                                <label for="filePreview">
                                    <div class="uploaded-preview mt-2"></div>
                                </label>
                            </div>
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" name="submit" value="submit" class="btn btn-primary" id="editSubmitButton"><i class="bx bx-loader spinner me-2" style="display: none" id="editSubmitBtnSpinner"></i>Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script !src="">
        $(document).ready(function (){

            $('#ajax-datatables').DataTable({
                processing: true,
                serverSide: false,
                ajax: "{{ route('admin.user.ajaxData') }}",
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'image', name: 'image' },
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    { data: 'phone', name: 'phone' },
                    { data: 'action', name: 'action' },
                ]
            });


            $(document).delegate('.editUserBtn', 'click', function (e){
                var id = $(this).data('id');
                var first_name = $(this).data('first_name');
                var last_name = $(this).data('last_name');
                var email = $(this).data('email');
                var phone = $(this).data('phone');
                var image = $(this).data('image');

                $('.edit-id').val(id);
                $('.edit-first_name').val(first_name);
                $('.edit-last_name').val(last_name);
                $('.edit-email').val(email);
                $('.edit-phone').val(phone);
                $('.uploaded-preview').html(`<img src="${image}" width="90" class="w-100">`);
            });

            $("#editUserForm").validate({
                rules: {
                    first_name: {
                        required: true,
                    },
                    last_name: {
                        required: true,
                    },
                    email: {
                        required: true,
                    },
                    // phone: {
                    //     required: true,
                    // },
                },
                messages: {
                    first_name: {
                        required: "The first name field is required.",
                    },
                    last_name: {
                        required: "The last name field is required.",
                    },
                    email: {
                        required: "The email field is required.",
                    },
                    // phone: {
                    //     required: "The phone field is required.",
                    // },
                },
                errorPlacement: function (error, element) {
                    element.after(error);
                },
                errorClass: "text-danger",
                submitHandler: function (form, e) {
                    e.preventDefault();
                    $.ajax({
                        url: "{{ route('admin.user.update') }}",
                        method: "post",
                        dataType: "json",
                        data: new FormData(form),
                        processData: false,
                        contentType: false,
                        cache: false,
                        beforeSend: function () {
                            $('#editSubmitButton').attr('disabled', true);
                            $("#editSubmitBtnSpinner").show();
                        },
                        success: function (result) {
                            sendSuccess(result.message);
                            var table = $('#ajax-datatables').DataTable();
                            table.ajax.reload();
                        },
                        error: function (xhr) {
                            let data = xhr.responseJSON;
                            if (data.hasOwnProperty('error')) {
                                if (data.error.hasOwnProperty('first_name')) {
                                    $("#first_name-edit-error").html(data.error.first_name).show();
                                }
                                if (data.error.hasOwnProperty('last_name')) {
                                    $("#last_name-edit-error").html(data.error.last_name).show();
                                }
                                if (data.error.hasOwnProperty('email')) {
                                    $("#email-edit-error").html(data.error.email).show();
                                }
                                if (data.error.hasOwnProperty('phone')) {
                                    $("#phone-edit-error").html(data.error.phone).show();
                                }
                            } else if (data.hasOwnProperty('message')) {
                                actionError(xhr, data.message)
                            } else {
                                actionError(xhr);
                            }
                        },
                        complete: function () {
                            $('#editSubmitButton').attr('disabled', false);
                            $("#editSubmitBtnSpinner").hide();
                            $('.btn-close').click();
                        },
                    });
                }
            });

            $(document).delegate('.delete-btn', 'click', function (e){
                var id = $(this).data('id');

                deleteConfirmation().then((isConfirmed) => {
                    if (isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.user.destroy') }}",
                            type: "POST",
                            data: {
                                id: id
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            dataType: "JSON",
                            success: function (result) {
                                sendDelete(result.message);
                                var table = $('#ajax-datatables').DataTable();
                                table.ajax.reload();
                            },
                            error: function (xhr) {
                                let data = xhr.responseJSON;
                                if (data.hasOwnProperty('message')) {
                                    actionError(xhr, data.message)
                                } else {
                                    actionError(xhr);
                                }
                            }
                        });
                    }
                });
            });

        });
    </script>
@endsection
