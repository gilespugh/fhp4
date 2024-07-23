<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index() {
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){
                return view('admin.dashboard');
            } else { 
                return view('/home');
            }
        } catch (Exception $ex){
            return $ex;
        }

        // return view('admin.dashboard');
    }
}
