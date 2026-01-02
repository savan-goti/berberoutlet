@extends('admin.master')
@section('title','Product Create')
@section('style')
    <!-- Filepond css -->
    <link rel="stylesheet" href="{{asset('assets/admin/libs/filepond/filepond.min.css')}}" type="text/css" />
    <link rel="stylesheet" href="{{asset('assets/admin/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css')}}">
@endsection
@section('main')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Product Edit</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.product') }}">Product List</a></li>
                        <li class="breadcrumb-item active">Product Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form method="post" id="addProductForm" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label for="category_id" class="form-label mb-1">category</label>
                                <select class="form-select" name="category_id">
                                    <option value="">select</option>
                                    @if(isset($categoryList))
                                        @foreach($categoryList as $cateVal)
                                            <option value="{{ $cateVal['id'] }}" {{ (isset($rowData['category_id']) && $rowData['category_id'] == $cateVal['id'])?'selected':'' }}>{{ $cateVal['name'] }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <label id="category_id-error" class="text-danger error" for="category_id" style="display: none"></label>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="name" class="form-label mb-1">Name</label>
                                <input type="text" class="form-control" name="name" value="{{ $rowData['name'] }}" placeholder="Enter name">
                                <label id="name-error" class="text-danger error" for="name" style="display: none"></label>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="sku" class="form-label mb-1">SKU</label>
                                <input type="text" class="form-control" name="sku" value="{{ $rowData['sku'] }}" placeholder="Enter sku">
                                <label id="sku-error" class="text-danger error" for="sku" style="display: none"></label>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="price" class="form-label mb-1">Price</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="product-price-addon">$</span>
                                    <input type="number" step="any" class="form-control" name="price" value="{{ $rowData['price'] }}" placeholder="Enter price">
                                </div>
                                <label id="price-error" class="text-danger error" for="price" style="display: none"></label>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="discount" class="form-label mb-1">Discount</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="product-price-addon">%</span>
                                    <input type="number" class="form-control" name="discount" value="{{ $rowData['discount'] }}" placeholder="Enter discount">
                                </div>
                                <label id="discount-error" class="text-danger error" for="discount" style="display: none"></label>
                            </div>

                            <div class="col-md-12 mb-2 mt-3 variant-list">
                                <div><button type="button" class="btn btn-primary add-variants">Add Variants</button></div>
                                <input type="hidden" class="total-variants" value="{{ count($rowData->variants) }}">
                                @if(!$rowData->variants)
                                    <div class="card mt-3 border mb-0 variant-data variant-div">
                                        <div class="card-body">
                                            <input type="hidden" class="div-key" name="key[]" value="0" >
                                            <div class="row">
                                                <div class="col-md-3 mb-2">
                                                    <label for="variants_color" class="form-label mb-1">Color</label>
                                                    <input type="color" class="form-control" name="variants_color_0" placeholder="Enter color">
                                                    <label id="variants_color-error" class="text-danger error" for="variants_color" style="display: none"></label>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <label for="variants_is_tassels" class="form-label mb-1">Tassels</label>
                                                    <select class="form-select" name="variants_is_tassels_0">
                                                        <option value="tassels">Tassels</option>
                                                        <option value="notassels">No Tassels</option>
                                                    </select>
                                                    <label id="variants_is_tassels-error" class="text-danger error" for="variants_is_tassels" style="display: none"></label>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <label for="variants_is_pile" class="form-label mb-1">Pile</label>
                                                    <select class="form-select" name="variants_is_pile_0">
                                                        <option value="standard">Standard</option>
                                                        <option value="low">Low Pile</option>
                                                        <option value="flatweave">Flatweave</option>
                                                    </select>
                                                    <label id="variants_is_pile-error" class="text-danger error" for="variants_is_pile" style="display: none"></label>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <label for="variants_weight" class="form-label mb-1">Weight</label>
                                                    <input type="text" class="form-control" name="variants_weight_0" placeholder="Enter weight">
                                                    <label id="variants_weight-error" class="text-danger error" for="variants_weight" style="display: none"></label>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label for="variants_weave" class="form-label mb-1">Weave</label>
                                                    <textarea rows="2" class="form-control" name="variants_weave_0" placeholder="Enter weave"></textarea>
                                                    <label id="variants_weave-error" class="text-danger error" for="variants_weave" style="display: none"></label>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label for="variants_material" class="form-label mb-1">Material</label>
                                                    <textarea rows="2" class="form-control" name="variants_material_0" placeholder="Enter material"></textarea>
                                                    <label id="variants_material-error" class="text-danger error" for="variants_material" style="display: none"></label>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <label for="variants_price" class="form-label mb-1">price</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text" id="product-price-addon">$</span>
                                                        <input type="number" step="any" class="form-control" name="variants_price_0" placeholder="Enter variants price">
                                                    </div>
                                                    <label id="variants_price-error" class="text-danger error" for="variants_price" style="display: none"></label>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <label for="variants_is_stock" class="form-label mb-1">is stock</label>
                                                    <select class="form-select" name="variants_is_stock_0">
                                                        <option value="In stock">In stock</option>
                                                        <option value="Out stock">Out stock</option>
                                                    </select>
                                                    <label id="variants_is_stock-error" class="text-danger error" for="variants_is_stock" style="display: none"></label>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <label for="variants_stock" class="form-label mb-1">stock</label>
                                                    <input type="number" class="form-control" name="variants_stock_0" placeholder="Enter variants stock">
                                                    <label id="variants_stock-error" class="text-danger error" for="variants_stock" style="display: none"></label>
                                                </div>
                                                <div class="col-md-12 mb-2">
                                                    <label for="variants_lead_time" class="form-label mb-1">Lead Time</label>
                                                    <textarea rows="2" class="form-control leadEditor0" name="variants_lead_time_0" placeholder="Enter lead time"></textarea>
                                                    <label id="variants_lead_time-error" class="text-danger error" for="variants_lead_time" style="display: none"></label>
                                                </div>
                                                <div class="col-md-12 mb-2">
                                                    <label for="variants_image" class="form-label mb-1">Images</label>
                                                    <input type="file" class="form-control" multiple name="variants_image_0[]">
{{--                                                    <input type="file" class="filepond filepond-input-multiple" multiple name="variants_image_0[]" data-allow-reorder="true" data-max-file-size="3MB">--}}
                                                    <label id="variants_image-error" class="text-danger error" for="variants_image" style="display: none"></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    @foreach($rowData->variants as $proKey => $proVal)
                                        <div class="card mt-3 border mb-0 variant-data variant-div">
                                            <div class="card-body">
                                                <input type="hidden" class="div-key" name="key[]" value="{{ $proKey }}" >
                                                <input type="hidden" name="variants_id_{{ $proKey }}" value="{{ $proVal['id'] }}" >
                                                <div class="row">
                                                    <div class="col-md-3 mb-2">
                                                        <label for="variants_color" class="form-label mb-1">Color</label>
                                                        <input type="color" class="form-control" name="variants_color_{{ $proKey }}" value="{{ $proVal['color'] }}" placeholder="Enter color">
                                                        <label id="variants_color-error" class="text-danger error" for="variants_color" style="display: none"></label>
                                                    </div>
                                                    <div class="col-md-3 mb-2">
                                                        <label for="variants_is_tassels" class="form-label mb-1">Tassels</label>
                                                        <select class="form-select" name="variants_is_tassels_{{ $proKey }}">
                                                            <option value="tassels" {{ (isset($proVal['is_tassels']) && $proVal['is_tassels'] == 'tassels')?'selected':'' }}>Tassels</option>
                                                            <option value="notassels" {{ (isset($proVal['is_tassels']) && $proVal['is_tassels'] == 'notassels')?'selected':'' }}>No Tassels</option>
                                                        </select>
                                                        <label id="variants_is_tassels-error" class="text-danger error" for="variants_is_tassels" style="display: none"></label>
                                                    </div>
                                                    <div class="col-md-3 mb-2">
                                                        <label for="variants_is_pile" class="form-label mb-1">Pile</label>
                                                        <select class="form-select" name="variants_is_pile_{{ $proKey }}">
                                                            <option value="standard" {{ (isset($proVal['is_pile']) && $proVal['is_pile'] == 'standard')?'selected':'' }}>Standard</option>
                                                            <option value="low" {{ (isset($proVal['is_pile']) && $proVal['is_pile'] == 'low')?'selected':'' }}>Low Pile</option>
                                                            <option value="flatweave" {{ (isset($proVal['is_pile']) && $proVal['is_pile'] == 'flatweave')?'selected':'' }}>Flatweave</option>
                                                        </select>
                                                        <label id="variants_is_pile-error" class="text-danger error" for="variants_is_pile" style="display: none"></label>
                                                    </div>
                                                    <div class="col-md-3 mb-2">
                                                        <label for="variants_weight" class="form-label mb-1">Weight</label>
                                                        <input type="text" class="form-control" name="variants_weight_{{ $proKey }}" value="{{ $proVal['weight'] }}" placeholder="Enter weight">
                                                        <label id="variants_weight-error" class="text-danger error" for="variants_weight" style="display: none"></label>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <label for="variants_weave" class="form-label mb-1">Weave</label>
                                                        <textarea rows="2" class="form-control" name="variants_weave_{{ $proKey }}" placeholder="Enter weave">{{ $proVal['weave'] }}</textarea>
                                                        <label id="variants_weave-error" class="text-danger error" for="variants_weave" style="display: none"></label>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <label for="variants_material" class="form-label mb-1">Material</label>
                                                        <textarea rows="2" class="form-control" name="variants_material_{{ $proKey }}" placeholder="Enter material">{{ $proVal['material'] }}</textarea>
                                                        <label id="variants_material-error" class="text-danger error" for="variants_material" style="display: none"></label>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <label for="variants_price" class="form-label mb-1">price</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text" id="product-price-addon">$</span>
                                                            <input type="number" step="any" class="form-control" name="variants_price_{{ $proKey }}" value="{{ $proVal['price'] }}" placeholder="Enter variants price">
                                                        </div>
                                                        <label id="variants_price-error" class="text-danger error" for="variants_price" style="display: none"></label>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <label for="variants_is_stock" class="form-label mb-1">is stock</label>
                                                        <select class="form-select" name="variants_is_stock_{{ $proKey }}">
                                                            <option value="In stock" {{ (isset($proVal['is_stock']) && $proVal['is_stock'] == 'In stock')?'selected':'' }}>In stock</option>
                                                            <option value="Out stock" {{ (isset($proVal['is_stock']) && $proVal['is_stock'] == 'Out stock')?'selected':'' }}>Out stock</option>
                                                        </select>
                                                        <label id="variants_is_stock-error" class="text-danger error" for="variants_is_stock" style="display: none"></label>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <label for="variants_stock" class="form-label mb-1">stock</label>
                                                        <input type="number" class="form-control" name="variants_stock_{{ $proKey }}" value="{{ $proVal['stock'] }}" placeholder="Enter variants stock">
                                                        <label id="variants_stock-error" class="text-danger error" for="variants_stock" style="display: none"></label>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <label for="variants_lead_time" class="form-label mb-1">Lead Time</label>
                                                        <textarea rows="2" class="form-control leadEditor{{ $proKey }}" name="variants_lead_time_{{ $proKey }}" placeholder="Enter lead time">{{ $proVal['lead_time'] }}</textarea>
                                                        <label id="variants_lead_time-error" class="text-danger error" for="variants_lead_time" style="display: none"></label>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <label for="variants_image" class="form-label mb-1">Images</label>
                                                        <input type="file" class="form-control" multiple name="variants_image_{{ $proKey }}[]">
{{--                                                        <input type="file" class="filepond filepond-input-multiple" multiple name="variants_image_{{ $proKey }}[]" data-allow-reorder="true" data-max-file-size="3MB">--}}
                                                        <label id="variants_image-error" class="text-danger error" for="variants_image" style="display: none"></label>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <div class="row">
                                                            @if(isset($proVal->images))
                                                                @foreach($proVal->images as $img)
                                                                    <div class="col-md-2 text-center remove-image-div">
                                                                        <a href="{{ asset(PRODUCT_IMAGE_PATH.$img['image_name']) }}" target="_blank"><img src="{{ asset(PRODUCT_IMAGE_PATH.$img['image_name']) }}" width="100%"></a>
                                                                        <button type="button" class="btn btn-danger btn-sm mt-1 imageDeleteBtn" data-id="{{ $img['id'] }}"><i class="ri-delete-bin-2-fill"></i></button>
                                                                    </div>
                                                                @endforeach
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif

                            </div>
                            <div class="col-md-12 mb-2">
                                <button type="submit" name="submit" value="submit" class="btn btn-primary" id="submitButton"><i class="bx bx-loader spinner me-2" style="display: none" id="submitBtnSpinner"></i>Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>



@endsection
@section('script')

    <!-- filepond js -->
    <script src="{{asset('assets/admin/libs/filepond/filepond.min.js')}}"></script>
    <script src="{{asset('assets/admin/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js')}}"></script>
    <script src="{{asset('assets/admin/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js')}}"></script>
    <script src="{{asset('assets/admin/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js')}}"></script>
    <script src="{{asset('assets/admin/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js')}}"></script>

    <!--nft create init js-->
    <script src="{{asset('assets/admin/js/pages/apps-nft-create.init.js')}}"></script>

    <script !src="">

        var total_variants = $('.total-variants').val();
        for(i=0;i<total_variants;i++){
            ClassicEditor.create(document.querySelector('.leadEditor'+i), {
                toolbar: [
                    'undo', 'redo', '|',
                    'heading', '|',
                    'bold', 'italic', '|',
                    'link', 'blockQuote', '|',
                    'numberedList', 'bulletedList', '|',
                    'insertTable'
                ],
                table: {
                    contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
                }
            }).catch(error => {
                console.error('There was a problem initializing the editor:', error);
            });
        }

        $(document).ready(function (){

            $("#addProductForm").validate({
                rules: {
                    category_id: {
                        required: true,
                    },
                    name: {
                        required: true,
                    },
                    price: {
                        required: true,
                    }
                },
                messages: {
                    category_id: {
                        required: "The category field is required.",
                    },
                    name: {
                        required: "The name field is required.",
                    },
                    price: {
                        required: "The price field is required.",
                    }
                },
                errorPlacement: function (error, element) {
                    element.after(error);
                },
                errorClass: "text-danger",
                submitHandler: function (form, e) {
                    e.preventDefault();
                    $.ajax({
                        url: "{{ route('admin.product.update', $rowData->id) }}",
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
                            setTimeout(function () {
                                window.location.href = "{{route('admin.product')}}";
                            }, 1000);
                        },
                        error: function (xhr) {
                            let data = xhr.responseJSON;
                            if (data.hasOwnProperty('error')) {
                                if (data.error.hasOwnProperty('category_id')) {
                                    $("#category_id-error").html(data.error.category_id).show();
                                }
                                if (data.error.hasOwnProperty('name')) {
                                    $("#name-error").html(data.error.name).show();
                                }
                                if (data.error.hasOwnProperty('price')) {
                                    $("#price-error").html(data.error.price).show();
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

            $('.add-variants').on('click', function (e){

                var lastKey = parseInt($(".div-key:last").val()) || 0;
                var divLength = lastKey + 1;

                var html = `<div class="card mt-3 border mb-0 variant-div">
                    <div class="card-body">
                        <input type="hidden" class="div-key" name="key[]" value="${divLength}" >
                        <input type="hidden" name="variants_id_${divLength}" value="0" >
                        <div class="text-end"><button type="button" class="btn btn-danger remove-variants">Remove</button></div>
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <label for="variants_color" class="form-label mb-1">Color</label>
                                <input type="color" class="form-control" name="variants_color_${divLength}" placeholder="Enter color">
                                <label id="variants_color-error" class="text-danger error" for="variants_color" style="display: none"></label>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label for="variants_is_tassels" class="form-label mb-1">Tassels</label>
                                <select class="form-select" name="variants_is_tassels_${divLength}">
                                    <option value="tassels">Tassels</option>
                                    <option value="notassels">No Tassels</option>
                                </select>
                                <label id="variants_is_tassels-error" class="text-danger error" for="variants_is_tassels" style="display: none"></label>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label for="variants_is_pile" class="form-label mb-1">Pile</label>
                                <select class="form-select" name="variants_is_pile_${divLength}">
                                    <option value="standard">Standard</option>
                                    <option value="low">Low Pile</option>
                                    <option value="flatweave">Flatweave</option>
                                </select>
                                <label id="variants_is_pile-error" class="text-danger error" for="variants_is_pile" style="display: none"></label>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label for="variants_weight" class="form-label mb-1">Weight</label>
                                <input type="text" class="form-control" name="variants_weight_${divLength}" placeholder="Enter weight">
                                <label id="variants_weight-error" class="text-danger error" for="variants_weight" style="display: none"></label>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="variants_weave" class="form-label mb-1">Weave</label>
                                <textarea rows="2" class="form-control" name="variants_weave_${divLength}" placeholder="Enter weave"></textarea>
                                <label id="variants_weave-error" class="text-danger error" for="variants_weave" style="display: none"></label>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="variants_material" class="form-label mb-1">Material</label>
                                <textarea rows="2" class="form-control" name="variants_material_${divLength}" placeholder="Enter material"></textarea>
                                <label id="variants_material-error" class="text-danger error" for="variants_material" style="display: none"></label>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="variants_price" class="form-label mb-1">price</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="product-price-addon">$</span>
                                    <input type="number" step="any" class="form-control" name="variants_price_${divLength}" value="0" placeholder="Enter variants price">
                                </div>
                                <label id="variants_price-error" class="text-danger error" for="variants_price" style="display: none"></label>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="variants_is_stock" class="form-label mb-1">is stock</label>
                                <select class="form-select" name="variants_is_stock_${divLength}">
                                    <option value="In stock">In stock</option>
                                    <option value="Out stock">Out stock</option>
                                </select>
                                <label id="variants_is_stock-error" class="text-danger error" for="variants_is_stock" style="display: none"></label>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="variants_stock" class="form-label mb-1">stock</label>
                                <input type="number" class="form-control" name="variants_stock_${divLength}" placeholder="Enter variants stock">
                                <label id="variants_stock-error" class="text-danger error" for="variants_stock" style="display: none"></label>
                            </div>
                            <div class="col-md-12 mb-2">
                                <label for="variants_lead_time" class="form-label mb-1">Lead Time</label>
                                <textarea rows="2" class="form-control leadEditor${divLength}" name="variants_lead_time_${divLength}" placeholder="Enter lead time"></textarea>
                                <label id="variants_lead_time-error" class="text-danger error" for="variants_lead_time" style="display: none"></label>
                            </div>
                            <div class="col-md-12 mb-2">
                                <label for="variants_image" class="form-label mb-1">Images</label>
                                <input type="file" class="form-control" multiple name="variants_image_${divLength}[]" >
<!--                                <input type="file" class="filepond filepond-input-multiple" multiple name="variants_image_${divLength}[]" data-allow-reorder="true" data-max-file-size="3MB">-->
                                <label id="variants_image-error" class="text-danger error" for="variants_image" style="display: none"></label>
                            </div>
                        </div>
                    </div>
                </div>`;
                $(".variant-list").append(html);

                ClassicEditor.create(document.querySelector('.leadEditor'+divLength), {
                    toolbar: [
                        'undo', 'redo', '|',
                        'heading', '|',
                        'bold', 'italic', '|',
                        'link', 'blockQuote', '|',
                        'numberedList', 'bulletedList', '|',
                        'insertTable'
                    ],
                    table: {
                        contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
                    }
                }).catch(error => {
                    console.error('There was a problem initializing the editor:', error);
                });

                FilePond.registerPlugin(FilePondPluginFileEncode, FilePondPluginFileValidateSize, FilePondPluginImageExifOrientation, FilePondPluginImagePreview);
                var inputMultipleElements = document.querySelectorAll("input.filepond-input-multiple");
                inputMultipleElements && (Array.from(inputMultipleElements).forEach(function (e) {
                    FilePond.create(e)
                }), FilePond.create(document.querySelector(".filepond-input-circle"), {
                    labelIdle: 'Drag & Drop your picture or <span class="filepond--label-action">Browse</span>',
                    imagePreviewHeight: 170,
                    imageCropAspectRatio: "1:1",
                    imageResizeTargetWidth: 200,
                    imageResizeTargetHeight: 200,
                    stylePanelLayout: "compact circle",
                    styleLoadIndicatorPosition: "center bottom",
                    styleProgressIndicatorPosition: "right bottom",
                    styleButtonRemoveItemPosition: "left bottom",
                    styleButtonProcessItemPosition: "right bottom"
                }));
            });

            $(document).delegate('.remove-variants', 'click', function (e){
                $(this).closest('.variant-div').remove();
            });

            $(document).delegate('.imageDeleteBtn', 'click', function (e){
                var el = $(this);
                var id = el.data('id');

                deleteConfirmation().then((isConfirmed) => {
                    if (isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.product.image.delete') }}",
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
                                el.closest('div').remove();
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
