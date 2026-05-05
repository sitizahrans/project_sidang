<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WorkOrder;
use App\Models\Customer;
use App\Models\Teknisi;
use App\Models\User;

class WorkOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $workOrders = WorkOrder::all();
        return view('home.workorder.index', compact('workOrders'));
    }
    /**
     * Laporan dan cetak work order
     */
    public function laporan(Request $request)
    {
        $query = WorkOrder::query();
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal', [$request->tanggal_awal, $request->tanggal_akhir]);
        }
        $workOrders = $query->orderBy('tanggal', 'desc')->get();
        return view('home.workorder.laporan', compact('workOrders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user= User::all();
        $customer = Customer::all();
        $teknisi = Teknisi::all();
        return view('home.workorder.create',compact('user','customer','teknisi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_user' => 'required|exists:users,nama_user',
            'nama_teknisi' => 'required|exists:teknisis,nama_teknisi',
            'nama_customer' => 'required|exists:customers,nama_customer',
            'tanggal' => 'required|date',
            'status' => 'required|in:beres,proses,batal',
            'kendala' => 'required|string|min:3|max:20',
            'tindakan' => 'required|string|min:3|max:20',
        ]);

        WorkOrder::create([
            'nama_user' => $request->nama_user,
            'nama_teknisi' => $request->nama_teknisi,
            'nama_customer' => $request->nama_customer,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
            'kendala' => $request->kendala,
            'tindakan' => $request->tindakan,
        ]);

        return redirect()->route('work-order.index')->with('success', 'Work Order created successfully.');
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
        $workOrders = WorkOrder::findOrFail($id);
        return view('home.workorder.edit', compact('workOrders'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'status' => 'required|in:beres,proses,di tunda',
            'kendala' => 'required|string|min:3|max:20',
            'tindakan' => 'required|string|min:3|max:20',
        ]);

        $workOrders = WorkOrder::findOrFail($id);
        $workOrders->update([
            'tanggal' => $request->tanggal,
            'status' => $request->status,
            'kendala' => $request->kendala,
            'tindakan' => $request->tindakan,
        ]);

        return redirect()->route('work-order.index')->with('success', 'Work Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $workOrders = WorkOrder::findOrFail($id);
        $workOrders->delete();

        return redirect()->route('work-order.index')->with('success', 'Work Order deleted successfully.');
    }


    /**
     * Cetak satu work order.
     */
    public function cetak($id)
    {
        $wo = WorkOrder::findOrFail($id);
        // Cari nomor urut work order di index (berdasarkan urutan id ASC)
        $no = WorkOrder::orderBy('id')->pluck('id')->search($wo->id) + 1;
        return view('home.workorder.cetak', compact('wo', 'no'));
    }
}
