@extends('admin.master')
@section('title','Product')
@section('main')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Product List</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Product List</li>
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
                        <a href="{{ asset('admin/product/create') }}" class="btn btn-primary">
                            <i class="bx bx-plus-circle"></i> Add Data
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table id="ajax-datatables" class="display table table-bordered dt-responsive" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>sku</th>
                                    <th>price</th>
                                    <th>discount</th>
                                    <th>action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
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
                ajax: "{{ route('admin.product.ajaxData') }}",
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'name', name: 'name' },
                    { data: 'sku', name: 'sku' },
                    { data: 'price', name: 'price' },
                    { data: 'discount', name: 'discount' },
                    { data: 'action', name: 'action' },
                ]
            });

            $(document).delegate('.delete-btn', 'click', function (e){
                var id = $(this).data('id');

                deleteConfirmation().then((isConfirmed) => {
                    if (isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.product.destroy') }}",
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
