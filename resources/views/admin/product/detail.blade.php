@extends('admin.master')
@section('title','Product Detail')
@section('style')

@endsection
@section('main')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Product Detail</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.product') }}">Product List</a></li>
                        <li class="breadcrumb-item active">Product Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row gx-lg-5">
                <div class="col-xl-4 col-md-8 mx-auto">
                    <div class="product-img-slider sticky-side-div">
                        <div class="swiper product-thumbnail-slider p-2 rounded bg-light">
                            <div class="swiper-wrapper">
                                @if(isset($variantData->images))
                                    @foreach($variantData->images as $img)
                                        <div class="swiper-slide">
                                            <img src="{{ asset(PRODUCT_IMAGE_PATH.$img['image_name']) }}" alt="" class="img-fluid d-block w-100" style="height: 500px;object-fit: contain;" />
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                        <!-- end swiper thumbnail slide -->
                        <div class="swiper product-nav-slider mt-2">
                            <div class="swiper-wrapper">
                                @if(isset($variantData->images))
                                    @foreach($variantData->images as $img)
                                        <div class="swiper-slide">
                                            <div class="nav-slide-item">
                                                <img src="{{ asset(PRODUCT_IMAGE_PATH.$img['image_name']) }}" alt="" class="img-fluid d-block" />
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        <!-- end swiper nav slide -->
                    </div>
                </div>
                <!-- end col -->

                <div class="col-xl-8">
                    <div class="mt-xl-0 mt-5">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <h4>{{ $rowData['name'] }}</h4>
                                <div class="hstack gap-3 flex-wrap">
                                    <div><a href="javascript:void(0);" class="text-primary d-block">{{ $variantData['is_stock'] }}</a></div>
                                    <div class="vr"></div>
                                    <div class="text-muted">SKU : <span class="text-body fw-medium">{{ $rowData['sku'] }}</span></div>
                                    <div class="vr"></div>
                                    <div class="text-muted">Published : <span class="text-body fw-medium">{{ date('d M, Y',strtotime($rowData['created_at'])) }}</span></div>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <div>
                                    <a href="{{ route('admin.product.edit',$rowData['id']) }}" class="btn btn-light" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"><i class="ri-pencil-fill align-bottom"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-lg-3 col-sm-6">
                                <div class="p-2 border border-dashed rounded">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-2">
                                            <div class="avatar-title rounded bg-transparent text-success fs-24">
                                                <i class="ri-money-dollar-circle-fill"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="text-muted mb-1">Price :</p>
                                            <h5 class="mb-0">${{ (isset($variantData['price']))? $variantData['price']: $rowData['price'] }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="p-2 border border-dashed rounded">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-2">
                                            <div class="avatar-title rounded bg-transparent text-success fs-24">
                                                <i class="bx bxs-discount"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="text-muted mb-1">Discount:</p>
                                            <h5 class="mb-0">{{ $rowData['discount'] }}%</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="p-2 border border-dashed rounded">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-2">
                                            <div class="avatar-title rounded bg-transparent text-success fs-24">
                                                <i class="ri-stack-fill"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="text-muted mb-1">Available Stocks :</p>
                                            <h5 class="mb-0">{{ (isset($variantData['stock']))? $variantData['stock']: '0' }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-xl-6">
                                <div class=" mt-4">
                                    <h5 class="fs-14">Colors :</h5>
                                    <div class="d-flex flex-wrap gap-2">
                                        @if(isset($rowData->variants))
                                            @foreach($rowData->variants as $vaKey => $variant)

                                                <div data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" title="{{ ($variant['is_stock']=='In stock')? $variant['stock'].' Items Available':'Out of Stock' }}">
                                                    <a href="{{ route('admin.product.detail',[$rowData["id"],$variant['id']]) }}" class="btn avatar-xs p-0 d-flex align-items-center justify-content-center border rounded-circle fs-20" style="color: {{ $variant['color'] }};{{ ($variantData['id']==$variant['id'])?'background: '.$variant['color'].';':'' }}">
                                                        <i class="ri-checkbox-blank-circle-fill"></i>
                                                    </a>
                                                </div>

                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="product-content mt-5">
                            <h5 class="fs-14 mb-3">Product Description :</h5>
                            <nav>
                                <ul class="nav nav-tabs nav-tabs-custom nav-success" id="nav-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="nav-speci-tab" data-bs-toggle="tab" href="#nav-speci" role="tab" aria-controls="nav-speci" aria-selected="true">Specification</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="nav-detail-tab" data-bs-toggle="tab" href="#nav-detail" role="tab" aria-controls="nav-detail" aria-selected="false">Lead Time</a>
                                    </li>
                                </ul>
                            </nav>
                            <div class="tab-content border border-top-0 p-4" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="nav-speci" role="tabpanel" aria-labelledby="nav-speci-tab">
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <tbody>
                                                <tr>
                                                    <th scope="row" style="width: 200px;">Category</th>
                                                    <td>{{ $rowData->category->name }}</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Pile</th>
                                                    <td>{{ (isset($variantData['is_pile']))? $variantData['is_pile']: '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Material</th>
                                                    <td>{{ (isset($variantData['material']))? $variantData['material']: '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Weight</th>
                                                    <td>{{ (isset($variantData['weight']))? $variantData['weight']: '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Weave</th>
                                                    <td>{{ (isset($variantData['weave']))? $variantData['weave']: '-' }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="nav-detail" role="tabpanel" aria-labelledby="nav-detail-tab">
                                    <div>
                                        @php
                                            echo (isset($variantData['lead_time']))? $variantData['lead_time']: '';
                                        @endphp
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <!--Swiper slider js-->
    <script src="{{asset('assets/admin/libs/swiper/swiper-bundle.min.js')}}"></script>

    <!-- ecommerce product details init -->
    <script src="{{asset('assets/admin/js/pages/ecommerce-product-details.init.js')}}"></script>

    <script !src="">

    </script>
@endsection
