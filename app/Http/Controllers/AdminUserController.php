<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminUserController extends Controller
{
     public function AllUsers(){
        $user_record = DB::select("select
        name,
        email,
        phonenumber
        FROM users order by users.name asc
        ");
        return view('Management.UserManagement', ['vdata'=>$user_record]);
    }

    public function search(Request $req){
        $search = $req->input('search');
        $result  = DB::table('users')->whereAny([
            'name'
        ],'like', '%' . $search . '%')->get();
        return view('Management.UserManagement', ['vdata' => $result]);
    }
    
    public function filterIndex(Request $req){
        $name = $req->input('name');

        if($name === 'All'){
        $result = DB::select("select
          name,
          email,
          phonenumber
          FROM users order by users.name asc
          LIMIT 20
          ");
        }else{
        $result  = DB::table('users')->whereAny([
          'name'
        ],'like', $name . '%')->get();
      }
      return view('Management.UserManagement', ['vdata'=>$result]);
    }
}
