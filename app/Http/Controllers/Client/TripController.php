<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Trip;

class TripController extends Controller
{
    public function search(Request $request)
    {
        $query = Trip::with(['route', 'bus']);

        // Lọc theo điểm đi (qua quan hệ route)
        if ($request->filled('from')) {
            $from = $request->from;
            $query->whereHas('route', function ($q) use ($from) {
                $q->where('diem_di', 'like', '%' . $from . '%');
            });
        }

        // Lọc theo điểm đến
        if ($request->filled('to')) {
            $to = $request->to;
            $query->whereHas('route', function ($q) use ($to) {
                $q->where('diem_den', 'like', '%' . $to . '%');
            });
        }

        // Lọc theo ngày đi (cột thực tế: ngay_khoi_hanh)
        if ($request->filled('date')) {
            $query->whereDate('ngay_khoi_hanh', $request->date);

        }

        // Lọc theo số ghế trống (cột: so_ghe_trong)
        // if ($request->filled('seats')) {
        //     $query->where('so_ghe_trong', '>=', (int) $request->seats);
        // }

        // Phân trang 10 chuyến/ trang và giữ query string
        $trips = $query->paginate(10)->withQueryString();

        return view('client.trips.index', compact('trips'));
    }
    // Trang chi tiết chuyến
    public function show($id)
    {
        $trip = Trip::with(['route', 'bus'])->findOrFail($id);
        return view('client.trips.show', compact('trip'));
    }
}
