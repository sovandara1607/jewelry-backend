<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Shop;
use App\Models\Product;

class DashboardController extends Controller
{
    public function Index()
    {
        $total_users = DB::select('SELECT
                                   count(*) as c_users
                                FROM
                                    users');

        $total_orders = DB::select('SELECT
                                    count(*) as c_orders
                                    FROM
                                    orders');

        $total_products = DB::select('SELECT
                                      count(*) as c_products
                                      FROM 
                                      product');

        $total_shops = DB::select('SELECT
                                   count(*) as c_shops
                                   FROM 
                                   shop');

        $dataOrder = Order::selectRaw("date_created as date, count(*) as orders")
            ->groupBy('date')
            ->get();

        $dataShop = Shop::selectRaw("date_created as date, count(*) as shops")
            ->groupBy('date')
            ->get();

        $dataProduct = Product::selectRaw("Date_created as date, count(*) as product")
            ->groupBy('date')
            ->get();

        return view(
            'Management.Dashboard',
            compact('dataOrder', 'dataShop', 'dataProduct'),
            [
                'v_users' => $total_users,
                'v_orders' => $total_orders,
                'v_products' => $total_products,
                'v_shops' =>  $total_shops
            ]
        );
    }
}
