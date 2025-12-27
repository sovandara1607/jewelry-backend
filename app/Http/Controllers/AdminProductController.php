<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class AdminProductController extends Controller
{

    public function AllProducts(){
        $product_record = DB::select("select 
        product.product_name,
        product.product_category,
        product.product_price,
        product.in_stock,
        product.shop_id
        FROM product
       ");
        return view('Management.ProductManagement', ['vdata'=>$product_record]);
    }

    public function search(Request $req){
        $search = $req->input('search');
        $result  = DB::table('product')->whereAny([
            'product_name',
            'product_category',
            'product_price'
        ],'like', '%' . $search . '%')->get();
        return view('Management.ProductManagement', ['vdata' => $result]);
    }

    public function filterProduct(Request $req){
        $category = $req->input('category');

        if($category === 'All'){
             $result = DB::select("select *
             FROM product
             ");
        }else{        
        $result  = DB::table('product')->whereAny([
          'product_category'
        ],'like', $category . '%')->get();
    }
      return view('Management.ProductManagement', ['vdata'=>$result]);
    }

    
}
