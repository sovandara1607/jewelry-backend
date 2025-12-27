<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shop;
use Illuminate\Support\Facades\DB;

class AdminShopController extends Controller
{
    public function AllShops(){
        $shop_record = DB::select("select
        shop_name,
        shop_email,
        shop_phonenumber,
        shop_address
        FROM shop
        ");
        return view('Management.ShopManagement', ['vdata'=>$shop_record]);
    }

    public function search(Request $req){
        $search = $req->input('search');
        $result  = DB::table('shop')->whereAny([
            'shop_name'
        ],'like', $search . '%')->get();
        return view('Management.ShopManagement', ['vdata' => $result]);
    }

    public function filterShop(Request $req){
        $Sname = $req->input('Sname');

        if($Sname === 'All'){
        $result = DB::select("select
            shop_name,
            shop_email,
            shop_phonenumber,
            shop_address
            FROM shop
            order by shop_name asc
          LIMIT 20
          ");
        }else{
        $result  = DB::table('shop')->whereAny([
          'shop_name'
        ],'like', $Sname . '%')->get();
      }
      return view('Management.ShopManagement', ['vdata'=>$result]);
    }
}
