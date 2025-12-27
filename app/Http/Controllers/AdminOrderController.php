<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    public function AllOrders(){
        $order_record = DB::select("select
        order_id,
        total_amount,
        delivery_address,
        date_created,
        status
        FROM orders
        ");
        return view('Management.OrderManagement', ['vdata'=>$order_record]);
    }

    public function search(Request $req){
        $search = $req->input('search');
        $result  = DB::table('orders')->whereAny([
            'order_id',
            'delivery_address',
            'date_created',
            'status'
        ],'like', '%' . $search . '%')->get();
        return view('Management.OrderManagement', ['vdata' => $result]);
    }

    public function filterOrder(Request $req){
        $status = $req->input('status');

        if($status === 'All'){
             $result = DB::select("select *
             FROM orders
             LIMIT 7");
        }else{        
        $result  = DB::table('orders')->whereAny([
          'status'
        ],'like', $status . '%')->get();
    }
      return view('Management.OrderManagement', ['vdata'=>$result]);
    }

    public function ViewOrderItems(Request $req){
        
        $v_order = DB::select(' SELECT 
                                      orders.order_id,
                                      orders.order_date,
                                      orderitem.product_id,
                                      orderitem.price,
                                      orderitem.quantity,
                                      orders.delivery_address,
                                      orders.status,
                                      orders.total_amount,
                                      product.product_name,
                                      shop.shop_name

                                FROM 
                                   orders
                                   INNER JOIN orderitem ON orderitem.order_id = orders.order_id
                                   INNER JOIN product ON product.product_id = orderitem.product_id
                                   INNER JOIN shop ON shop.shop_id = product.shop_id
                                WHERE orders.order_id = ?',[$req->oID]);
        
        return view('Management.ViewOrderItem',['vdata' => $v_order]);
    }
    
}
