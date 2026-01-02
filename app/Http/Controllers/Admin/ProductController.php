<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class ProductController extends Controller
{
    use ResponseTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.product.index');
    }

    public function ajaxData()
    {
        $result = Product::query();
        return DataTables::of($result)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '';
                $btn .= "<a href='".route('admin.product.detail',[$row["id"],$row->variants[0]['id']])."' class='btn btn-info btn-sm editCategoryBtn'><i class='ri-eye-line mr-1'></i></a>&nbsp;";
                $btn .= "<a href='".route('admin.product.edit',$row["id"])."' class='btn btn-primary btn-sm editCategoryBtn'><i class='bx bx-edit mr-1'></i></a>&nbsp;";
                $btn .= '<a href="javascript:void(0);" data-id=' .$row["id"]. ' class="btn btn-danger btn-sm delete-btn"><i class="bx bx-trash mr-1"></i></a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [];
        $data['categoryList'] = Category::all();
        return view('admin.product.create',$data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required',
            'name' => 'required',
            'price' => 'required',
            'key' => ['required', 'array'],
        ]);

        if ($validator->fails()) {
            return $this->sendValidationError($validator->errors());
        }

        $saveProductData = [
            'category_id' => $request->category_id,
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'discount' => $request->discount,
        ];
        $saveProductData['slug'] = Str::slug($request->name);
        $product = Product::create($saveProductData);

        foreach ($request->key as $keyVal){
            if($request->hasFile('variants_image_'.$keyVal) == true){

                $savevariantData = [
                    'product_id' => $product->id,
                    'color' => $request['variants_color_'.$keyVal],
                    'is_tassels' => $request['variants_is_tassels_'.$keyVal],
                    'is_pile' => $request['variants_is_pile_'.$keyVal],
                    'weave' => $request['variants_weave_'.$keyVal],
                    'weight' => $request['variants_weight_'.$keyVal],
                    'material' => $request['variants_material_'.$keyVal],
                    'lead_time' => $request['variants_lead_time_'.$keyVal],
                    'price' => $request['variants_price_'.$keyVal],
                    'is_stock' => $request['variants_is_stock_'.$keyVal],
                    'stock' => $request['variants_stock_'.$keyVal],
                ];
                $variant = ProductVariant::create($savevariantData);

                $saveImageData = [];
                if($request->hasFile('variants_image_'.$keyVal)){
                    foreach ($request['variants_image_'.$keyVal] as $key => $img){
                        $filename = uploadFile($img,PRODUCT_IMAGE_PATH);
                        $saveImageData[] = [
                            'product_id' => $product->id,
                            'variant_id' => $variant->id,
                            'image_name' => $filename,
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s'),
                        ];
                    }
                    ProductImage::insert($saveImageData);
                }

            }
        }
        return $this->sendSuccess('Product Created successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $data = [];
        $data['categoryList'] = Category::all();
        $data['rowData'] = $product;
        return view('admin.product.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required',
            'name' => 'required',
            'price' => 'required',
            'key' => ['required', 'array'],
        ]);

        if ($validator->fails()) {
            return $this->sendValidationError($validator->errors());
        }

        $productData = Product::find($id);

        try {
            DB::beginTransaction();

            $saveProductData = [
                'category_id' => $request->category_id,
                'name' => $request->name,
                'sku' => $request->sku,
                'price' => $request->price,
                'discount' => $request->discount,
            ];
            $saveProductData['slug'] = Str::slug($request->name);
            $productData->update($saveProductData);

            foreach ($request->key as $keyVal){

                $variants_id = $request['variants_id_'.$keyVal];
                $variantData = ProductVariant::find($variants_id);
                $saveVariantData = [
                    'product_id' => $id,
                    'color' => $request['variants_color_'.$keyVal],
                    'is_tassels' => $request['variants_is_tassels_'.$keyVal],
                    'is_pile' => $request['variants_is_pile_'.$keyVal],
                    'weave' => $request['variants_weave_'.$keyVal],
                    'weight' => $request['variants_weight_'.$keyVal],
                    'material' => $request['variants_material_'.$keyVal],
                    'lead_time' => $request['variants_lead_time_'.$keyVal],
                    'price' => $request['variants_price_'.$keyVal],
                    'is_stock' => $request['variants_is_stock_'.$keyVal],
                    'stock' => $request['variants_stock_'.$keyVal],
                ];
                if(!$variantData){
                    if($request->hasFile('variants_image_'.$keyVal) == true) {
                        $variant = ProductVariant::create($saveVariantData);
                    }
                }else{
                    $variantData->update($saveVariantData);
                    $variant = $variantData;
                }

                $saveImageData = [];
                if($request->hasFile('variants_image_'.$keyVal) == true){
                    foreach ($request['variants_image_'.$keyVal] as $key => $img){
                        $filename = uploadFile($img,PRODUCT_IMAGE_PATH);
                        $saveImageData[] = [
                            'product_id' => $id,
                            'variant_id' => $variant->id,
                            'image_name' => $filename,
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s'),
                        ];
                    }
                    ProductImage::insert($saveImageData);
                }
            }

            DB::commit();
            return $this->sendSuccess('Product Updated successfully!');

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        try {
            DB::beginTransaction();

            $rowData = Product::find($request->id);
            $rowData->delete();

            DB::commit();
            return $this->sendSuccess('Product Deleted successfully!');

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    public function imageDelete(Request $request)
    {
        try {
            DB::beginTransaction();

            $rowData = ProductImage::find($request->id);
            $rowData->delete();

            DB::commit();
            return $this->sendSuccess('Product Image Deleted successfully!');

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    public function detail(Product $product, ProductVariant $variant)
    {
        $data['rowData'] = $product;
        $data['variantData'] = $variant;
        return view('admin.product.detail',$data);
    }
}
