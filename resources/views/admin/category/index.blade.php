@extends('admin.master')
@section('title','Category')
@section('main')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Category List</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Category List</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryFormModal">
                            <i class="bx bx-plus-circle"></i> Add Data
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table id="ajax-datatables" class="display table table-bordered dt-responsive" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>description</th>
                                    <th>action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addCategoryFormModal" tabindex="-1" aria-labelledby="addCategoryFormModalLabel">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCategoryFormModalLabel">Add Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" id="addCategoryForm" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div>
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" placeholder="Enter name">
                                    <label id="name-error" class="text-danger error" for="name" style="display: none"></label>
                                </div>
                            </div>
                            <div class="col-xxl-12">
                                <div>
                                    <label for="description" class="form-label">Description</label>
                                    <textarea rows="4" class="form-control" name="description" placeholder="Enter description"></textarea>
                                    <label id="description-error" class="text-danger error" for="description" style="display: none"></label>
                                </div>
                            </div>
                            <div class="col-xxl-12">
                                <div>
                                    <label for="image" class="form-label">Image</label>
                                    <input type="file" class="form-control" name="image" accept="image/*">
                                    <label id="image-error" class="text-danger error" for="image" style="display: none"></label>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" name="submit" value="submit" class="btn btn-primary" id="submitButton"><i class="bx bx-loader spinner me-2" style="display: none" id="submitBtnSpinner"></i>Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editCategoryFormModal" tabindex="-1" aria-labelledby="editCategoryFormModalLabel">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editCategoryFormModalLabel">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" id="editCategoryForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" class="edit-id" value="">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div>
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control edit-name" name="name" placeholder="Enter name">
                                    <label id="name-edit-error" class="text-danger error" for="name" style="display: none"></label>
                                </div>
                            </div>
                            <div class="col-xxl-12">
                                <div>
                                    <label for="description" class="form-label">Description</label>
                                    <textarea rows="4" class="form-control edit-description" name="description" placeholder="Enter description"></textarea>
                                    <label id="description-edit-error" class="text-danger error" for="description" style="display: none"></label>
                                </div>
                            </div>
                            <div class="col-xxl-12">
                                <div>
                                    <label for="image" class="form-label">Image</label>
                                    <input type="file" class="form-control" name="image" accept="image/*">
                                    <label id="image-edit-error" class="text-danger error" for="image" style="display: none"></label>
                                </div>
                                <div class="edit-image"></div>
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
                ajax: "{{ route('admin.category.ajaxData') }}",
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'image', name: 'image' },
                    { data: 'name', name: 'name' },
                    { data: 'description', name: 'description' },
                    { data: 'action', name: 'action' },
                ]
            });

            $("#addCategoryForm").validate({
                rules: {
                    name: {
                        required: true,
                    }
                },
                messages: {
                    name: {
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
                        url: "{{ route('admin.category.store') }}",
                        method: "post",
                        dataType: "json",
                        data: new FormData(form),
                        processData: false,
                        contentType: false,
                        cache: false,
                        beforeSend: function () {
                            $('#submitButton').attr('disabled', true);
                            $("#submitBtnSpinner").show();
                        },
                        success: function (result) {
                            sendSuccess(result.message);
                            var table = $('#ajax-datatables').DataTable();
                            table.ajax.reload();
                            $('.btn-close').click();
                            $('#addCategoryForm')[0].reset();
                        },
                        error: function (xhr) {
                            let data = xhr.responseJSON;
                            if (data.hasOwnProperty('error')) {
                                if (data.error.hasOwnProperty('name')) {
                                    $("#name-error").html(data.error.name).show();
                                }
                                if (data.error.hasOwnProperty('description')) {
                                    $("#description-error").html(data.error.description).show();
                                }
                            } else if (data.hasOwnProperty('message')) {
                                actionError(xhr, data.message)
                            } else {
                                actionError(xhr);
                            }
                        },
                        complete: function () {
                            $('#submitButton').attr('disabled', false);
                            $("#submitBtnSpinner").hide();
                        },
                    });
                }
            });

            $(document).delegate('.editCategoryBtn', 'click', function (e){
               var id = $(this).data('id');
               var name = $(this).data('name');
               var description = $(this).data('description');
               var image = $(this).data('image');

                $('.edit-id').val(id);
                $('.edit-name').val(name);
                $('.edit-description').html(description);
                $('.edit-image').html(`<img src="${image}" width="90" class="mt-2">`);
            });

            $("#editCategoryForm").validate({
                rules: {
                    name: {
                        required: true,
                    }
                },
                messages: {
                    name: {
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
                        url: "{{ route('admin.category.update') }}",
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
                            $('.btn-close').click();
                            $('#editCategoryForm')[0].reset();
                        },
                        error: function (xhr) {
                            let data = xhr.responseJSON;
                            if (data.hasOwnProperty('error')) {
                                if (data.error.hasOwnProperty('name')) {
                                    $("#name-edit-error").html(data.error.name).show();
                                }
                                if (data.error.hasOwnProperty('description')) {
                                    $("#description-edit-error").html(data.error.description).show();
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
                        },
                    });
                }
            });

            $(document).delegate('.delete-btn', 'click', function (e){
                var id = $(this).data('id');

                deleteConfirmation().then((isConfirmed) => {
                    if (isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.category.destroy') }}",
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
