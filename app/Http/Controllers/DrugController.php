<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\DrugCategory;
use App\Http\Requests\StoreDrugRequest;
use App\Http\Requests\UpdateDrugRequest;
use App\Services\ExpiryValidationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DrugController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Drug::with(['user', 'category']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('drug_name', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%")
                  ->orWhere('drug_category', 'like', "%{$search}%")
                  ->orWhere('supplier', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            if ($request->status === 'expired') {
                $query->expired();
            } elseif ($request->status === 'near_expiry') {
                $query->nearExpiry();
            } else {
                $query->where('status', $request->status);
            }
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('drug_category_id', $request->category);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $drugs = $query->paginate(15)->withQueryString();
        $categories = DrugCategory::all();

        return view('drugs.index', compact('drugs', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = DrugCategory::all();
        return view('drugs.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDrugRequest $request, ExpiryValidationService $validationService)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        
        // Auto-determine status based on expiry date
        $expiryDate = Carbon::parse($data['expiry_date']);
        if ($expiryDate->isPast()) {
            $data['status'] = 'expired';
        } else {
            $data['status'] = 'active';
        }

        $drug = Drug::create($data);

        // Automatically validate expiry and create alerts if enabled
        if (config('drugs.auto_validate_on_create', true)) {
            $validationService->validateDrug($drug);
        }

        return redirect()->route('drugs.index')
            ->with('success', 'Drug added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Drug $drug)
    {
        $drug->load(['user', 'category', 'alerts']);
        return view('drugs.show', compact('drug'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Drug $drug)
    {
        $categories = DrugCategory::all();
        return view('drugs.edit', compact('drug', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDrugRequest $request, Drug $drug, ExpiryValidationService $validationService)
    {
        $data = $request->validated();
        
        // Auto-update status based on expiry date if not explicitly set
        if (!isset($data['status'])) {
            $expiryDate = Carbon::parse($data['expiry_date']);
            if ($expiryDate->isPast()) {
                $data['status'] = 'expired';
            } else {
                $data['status'] = 'active';
            }
        }

        $drug->update($data);

        // Automatically validate expiry and create alerts if enabled
        if (config('drugs.auto_validate_on_update', true)) {
            $validationService->validateDrug($drug);
        }

        // If drug is disposed, resolve all alerts
        if ($data['status'] === 'disposed') {
            $validationService->resolveAlertsForDrug($drug);
        }

        return redirect()->route('drugs.index')
            ->with('success', 'Drug updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Drug $drug)
    {
        $drug->delete();

        return redirect()->route('drugs.index')
            ->with('success', 'Drug deleted successfully!');
    }
}
