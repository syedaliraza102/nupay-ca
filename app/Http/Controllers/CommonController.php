<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommonController extends Controller
{
    public function getSectionsByClass(SchoolClass $schoolClass) : JsonResponse
    {
        $sections = $schoolClass->sections()->orderBy('name')->get();
        return response()->json($sections);
    }
}
