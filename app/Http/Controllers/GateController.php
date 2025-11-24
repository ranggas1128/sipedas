<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GateController extends Controller
{
    public function checkGateStatus(Request $request)
    {
        
        $status = session('gate_status', 'INVALID'); 

        return response($status, 200);
    }
}
