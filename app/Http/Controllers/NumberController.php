<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class NumberController extends Controller
{
    public function checkNumber(Request $request)
    {
        $number = $request->input('number');

        // Check if the number exists in the user table
        $user = User::where('npm', $number)->first();

        if ($user) {
            return response()->json(['message' => 'VALID']);
        } else {
            return response()->json(['message' => 'INVALID']);
        }
    }
}
