@extends('admin.master')
@section('title','Order')
@section('main')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Order List</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Order List</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card" id="orderList">
                <div class="card-body">
                    <div>
                        <div class="table-responsive">
                            <table class="display table table-bordered dt-responsive w-100" id="ajax-datatables">
                                <thead class="text-muted table-light">
                                    <tr>
                                        <th class="sort" data-sort="id">Order ID</th>
                                        <th class="sort" data-sort="name">Customer</th>
                                        <th class="sort" data-sort="companyName">Company Name</th>
                                        <th class="sort" data-sort="date">Order Date</th>
                                        <th class="sort" data-sort="price">Amount</th>
                                        <th class="sort" data-sort="paymentStatus">Payment Status</th>
                                        <th class="sort" data-sort="status">Delivery Status</th>
                                        <th class="sort" data-sort="action">Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="editOrderModal" tabindex="-1" aria-labelledby="editOrderModalLabel">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editOrderModalLabel">Edit Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" id="editOrderForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" class="edit-id" value="">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <label for="name" class="form-label">Delivery Status</label>
                                <select name="status" class="form-select edit-status">
                                    <option value="ORDER RECEIVED">ORDER RECEIVED</option>
                                    <option value="PROCESSING">PROCESSING</option>
                                    <option value="SHIPPED">SHIPPED</option>
                                    <option value="IN TRANSIT">IN TRANSIT</option>
                                    <option value="OUT FOR DELIVERY">OUT FOR DELIVERY</option>
                                    <option value="DELIVERED">DELIVERED</option>
                                    <option value="UNDELIVERED">UNDELIVERED</option>
                                    <option value="DELAYED">DELAYED</option>
                                    <option value="RETURN INITIATED">RETURN INITIATED</option>
                                    <option value="ON HOLD">ON HOLD</option>
                                    <option value="MISROUTED">MISROUTED</option>
                                    <option value="DAMAGED">DAMAGED</option>
                                    <option value="LOST">LOST</option>
                                    <option value="CANCELLED ORDER">CANCELLED ORDER</option>
                                </select>
                                <label id="status-edit-error" class="text-danger error" for="status" style="display: none"></label>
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
                ajax: "{{ route('admin.order.ajaxData') }}",
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'name', name: 'name' },
                    { data: 'companyName', name: 'companyName' },
                    { data: 'date', name: 'date' },
                    { data: 'price', name: 'price' },
                    { data: 'paymentStatus', name: 'paymentStatus' },
                    { data: 'status', name: 'status' },
                    { data: 'action', name: 'action' },
                ]
            });

            $(document).delegate('.edit-btn', 'click', function (e){
                var id = $(this).data('id');
                var status = $(this).data('status');
                $('#editOrderForm .edit-id').val(id);
                $('#editOrderForm .edit-status option').removeAttr('selected');
                $('#editOrderForm .edit-status option[value="'+status+'"]').attr('selected','selected');
            });

            $("#editOrderForm").validate({
                rules: {
                    status: {
                        required: true,
                    }
                },
                messages: {
                    status: {
                        required: "The status status is required.",
                    }
                },
                errorPlacement: function (error, element) {
                    element.after(error);
                },
                errorClass: "text-danger",
                submitHandler: function (form, e) {
                    e.preventDefault();
                    $.ajax({
                        url: "{{ route('admin.order.update') }}",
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
                            $('#editOrderForm')[0].reset();
                        },
                        error: function (xhr) {
                            let data = xhr.responseJSON;
                            if (data.hasOwnProperty('error')) {
                                if (data.error.hasOwnProperty('status')) {
                                    $("#status-edit-error").html(data.error.status).show();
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

                var text = 'Deleting your order will remove all of your information from our database.';
                var title = 'You are about to delete a order ?';
                deleteConfirmation(text,title).then((isConfirmed) => {
                    if (isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.order.destroy') }}",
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
