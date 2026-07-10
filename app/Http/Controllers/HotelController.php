<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index(Request $request)
    {
        return Hotel::query()
            ->when($request->city, fn($q) => $q->where('city', $request->city))
            ->get();
    }

    public function show($id)
    {
        return Hotel::with('rooms')->findOrFail($id);
    }
}