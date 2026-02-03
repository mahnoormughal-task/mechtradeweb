<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class ContractController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Contract::with('user')->where('status', 'active');

            // Custom Filter: Budget Min
            if ($request->has('budget_min') && $request->budget_min != '') {
                $query->where('amount', '>=', $request->budget_min);
            }
            // Custom Filter: Budget Max
            if ($request->has('budget_max') && $request->budget_max != '') {
                $query->where('amount', '<=', $request->budget_max);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('user_name', function($row){
                    return $row->user->name ?? 'Unknown';
                })
                ->editColumn('amount', function($row){
                    return '$' . number_format($row->amount);
                })
                ->editColumn('end_date', function($row){
                    return $row->end_date ? \Carbon\Carbon::parse($row->end_date)->format('M d, Y') : 'No Deadline';
                })
                ->addColumn('action', function($row){
                    $btn = '<a href="'.route('contracts.show', $row->id).'" class="btn-primary btn-sm">View</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('contracts');
    }

    public function show($id)
    {
        $contract = Contract::findOrFail($id);
        return view('contract-details', compact('contract'));
    }

    public function create()
    {
        return view('contract-create');
    }

    public function edit($id)
    {
        $contract = Contract::findOrFail($id);

        if ($contract->user_id !== Auth::id()) {
            abort(403);
        }

        return view('contract-edit', compact('contract'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric',
            'status' => 'required|string|in:active,completed,draft',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'contract_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB max
            'client_name' => 'nullable|string|max:255',
            'contractor_name' => 'nullable|string|max:255',
            'payment_terms' => 'nullable|string|max:255',
            'terms_conditions' => 'nullable|string',
        ]);

        $filePath = null;
        if ($request->hasFile('contract_file')) {
            $filePath = $request->file('contract_file')->store('contracts', 'public');
        }

        $request->user()->contracts()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'amount' => $validated['amount'],
            'status' => $validated['status'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'file_path' => $filePath,
            'client_name' => $validated['client_name'] ?? null,
            'contractor_name' => $validated['contractor_name'] ?? null,
            'payment_terms' => $validated['payment_terms'] ?? null,
            'terms_conditions' => $validated['terms_conditions'] ?? null,
        ]);

        return redirect()->route('profile')->with('success', 'Contract created successfully.');
    }

    public function update(Request $request, $id)
    {
        $contract = Contract::findOrFail($id);

        if ($contract->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric',
            'status' => 'required|string|in:active,completed,draft',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'contract_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'client_name' => 'nullable|string|max:255',
            'contractor_name' => 'nullable|string|max:255',
            'payment_terms' => 'nullable|string|max:255',
            'terms_conditions' => 'nullable|string',
        ]);

        $data = $validated;
        
        if ($request->hasFile('contract_file')) {
            $data['file_path'] = $request->file('contract_file')->store('contracts', 'public');
        }
        
        // Remove contract_file from data as it's not in the database columns
        unset($data['contract_file']);

        $contract->update($data);

        return redirect()->route('contracts.show', $contract->id)->with('success', 'Contract updated successfully.');
    }
}
