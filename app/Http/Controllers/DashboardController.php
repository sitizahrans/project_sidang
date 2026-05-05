<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Teknisi;
use App\Models\User;
use App\Models\WorkOrder;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalCustomers = Customer::count();
        $totalTeknisi = Teknisi::count();
        $totalUsers = User::count();
        $totalWorkOrders = WorkOrder::count();

        // Ambil 10 work order terbaru untuk history
        $historyWorkOrders = WorkOrder::orderBy('created_at', 'desc')->take(10)->get();

        return view('home.dashboard', compact('totalCustomers', 'totalTeknisi', 'totalUsers', 'totalWorkOrders', 'historyWorkOrders'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
