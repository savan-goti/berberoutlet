<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PhpParser\Node\Scalar\String_;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;
use Stripe\Stripe;
use Yajra\DataTables\DataTables;

class OrderController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        $data = [];
        return view('admin.order.index',$data);
    }


    public function ajaxData()
    {
        $result = Order::query();
        return DataTables::of($result)
            ->addIndexColumn()
            ->addColumn('name', function($row){
                return $row->first_name.' '.$row->last_name;
            })
            ->addColumn('date', function($row){
                return  date('d M, Y, H:i A',strtotime($row->date));
            })
            ->addColumn('price', function($row){
                return  '$'.$row->price;
            })
            ->addColumn('action', function($row){
                $btn = '<div class="text-nowrap">';
                $btn .= '<a href="'.route('admin.order.detail',$row['id']).'" class="btn btn-info btn-sm"><i class="ri-eye-fill"></i></a>&nbsp;';
                $btn .= '<a href="javascript:void(0);" data-id=' .$row["id"]. ' data-status="'.$row->status.'" class="btn btn-primary btn-sm edit-btn" data-bs-target="#editOrderModal" data-bs-toggle="modal"><i class="bx bx-edit"></i></a>&nbsp;';
                $btn .= '<a href="javascript:void(0);" data-id=' .$row["id"]. ' class="btn btn-danger btn-sm delete-btn"><i class="bx bx-trash"></i></a>';
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['name','date','price','action'])
            ->make(true);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendValidationError($validator->errors());
        }

        try {
            DB::beginTransaction();

            $rowData = Order::find($request->id);

            if(!$rowData){
                return $this->sendError('something was wrong!');
            }

            $saveData = [
                'status' => $request->status,
            ];

            $rowData->update($saveData);
            DB::commit();
            return $this->sendSuccess('Order Updated successfully!');

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        try {
            DB::beginTransaction();

            $rowData = Order::find($request->id);
            $rowData->delete();

            DB::commit();
            return $this->sendSuccess('Order Deleted successfully!');

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    public function detail(Order $order)
    {
        $data['rowData'] = $order;

        if(!$order->payment_id){
            $paymentIntent = $card = [];
        }else{
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $paymentId = $order->payment_id; // Replace with actual Payment ID

            $paymentIntent = PaymentIntent::retrieve($paymentId);

            // Retrieve the PaymentMethod ID from PaymentIntent
            $paymentMethodId = $paymentIntent->payment_method;
            $paymentMethod = PaymentMethod::retrieve($paymentMethodId);
            $card = $paymentMethod->card;
        }
        $data['paymentDetail'] = $paymentIntent;
        $data['cardDetail'] = $card;

        return view('admin.order.detail',$data);
    }
}
