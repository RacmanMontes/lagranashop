<?php

namespace App\Http\Controllers;

use App\Models\CellphonePart;
use Illuminate\Http\Request;
use App\Models\DispenseLog;

class CellphonePartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
{
    $query = CellphonePart::query();

    if ($request->has('search') && $request->search !== '') {
        $search = $request->search;

        $query->where('name',$search)
              ->orWhere('brand', $search)
              ->orWhere('model',$search)
               ->orWhere('quantity',$search)
                ->orWhere('price',$search);
    }

    $parts = $query->paginate(10)->appends($request->all());
    return view('parts.index', compact('parts'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('parts.create');
    }

        public function increase(CellphonePart $part)
        {
            return view('parts.increase', compact('part'));
        }
        public function increaseUpdate(Request $request, CellphonePart $part)
        {
            $request->validate([
                'amount' => 'required|integer|min:1'
            ]);

            $part->quantity += $request->amount;
            $part->save();

            return redirect()->route('parts.index')->with('success_add', 'Part added successfully!');
        }


    public function dispense(CellphonePart $part)
    {
        return view('parts.decrease', compact('part'));
    }

    public function dispenseUpdate(Request $request, CellphonePart $part)
    {
        $request->validate([
            'buyer_name' => 'required|string',
            'address' => 'required|string',
            'contact' => 'required|string',
            'amount' => 'required|integer|min:1',
        ]);

        if ($request->amount > $part->quantity) {
            return back()->withErrors(['amount' => 'Not enough stock available.']);
        }

        
        $part->quantity -= $request->amount;
        $part->save();

        
        DispenseLog::create([
            'part_id' => $part->id,
            'buyer_name' => $request->buyer_name,
            'address' => $request->address,
            'contact' => $request->contact,
            'quantity' => $request->amount,
        ]);

        return redirect()->route('parts.index')->with('success_dispense', 'Stock dispensed successfully!');
    }

  public function dispenseLogs(Request $request)
{
    $query = DispenseLog::with('part');

    // Search by part name/brand/model OR buyer name
    if ($request->has('search') && $request->search !== '') {
        $search = $request->search;

        $query->whereHas('part', function($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('brand', 'like', "%$search%")
              ->orWhere('model', 'like', "%$search%");
        })
        ->orWhere('buyer_name', 'like', "%$search%");
    }

    // Filter by date range
    if ($request->has('from') && $request->from !== '') {
        $query->whereDate('created_at', '>=', $request->from);
    }

    if ($request->has('to') && $request->to !== '') {
        $query->whereDate('created_at', '<=', $request->to);
    }

    $logs = $query->latest()->paginate(10)->appends($request->all());

    return view('parts.logs', compact('logs'));
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'brand' => 'required',
            'model' => 'required',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric'
        ]);

        CellphonePart::create($request->all());

        return redirect()->route('parts.index')->with('success_add', 'Part added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(CellphonePart $part)
    {
        return view('parts.show', compact('part'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CellphonePart $part)
    {
        return view('parts.edit', compact('part'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CellphonePart $part)
    {
        $request->validate([
            'name' => 'required',
            'brand' => 'required',
            'model' => 'required',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric'
        ]);

        $part->update($request->all());

        return redirect()->route('parts.index')->with('success_update', 'Part updated successfully!');
    }

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CellphonePart $part)
    {
        //
    }
}
