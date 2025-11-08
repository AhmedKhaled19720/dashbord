<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HelperController extends Controller
{
    /**
     * Get next code for a table
     */
    public function getNextCode(Request $request, string $table)
    {
        $nextCode = generateNextCode($table);
        
        return response()->json([
            'next_code' => $nextCode
        ]);
    }
}

