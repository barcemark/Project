<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = Customer::latest()->get();
        $inquiries = Inquiry::latest()->get();
        $customerInquiryIds = Customer::whereNotNull('inquiry_id')->pluck('inquiry_id')->all();
        $newCount = Customer::where('status', 'new')->count();
        $activeCount = Customer::whereIn('status', ['qualified', 'viewing', 'active'])->count();
        $inquiryCount = $inquiries->count();

        return view('customer', compact('customers', 'inquiries', 'customerInquiryIds', 'newCount', 'activeCount', 'inquiryCount'));
    }

    public function create(Request $request): View
    {
        $inquiry = null;

        if ($request->filled('inquiry')) {
            $inquiry = Inquiry::findOrFail($request->integer('inquiry'));
        }

        return view('customer-create', compact('inquiry'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'inquiry_id' => ['nullable', 'exists:inquiries,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'property_interest' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'assigned_agent' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:new,qualified,viewing,active,follow-up,closed'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ]);

        Customer::create($validated);

        if (!empty($validated['inquiry_id'])) {
            Inquiry::whereKey($validated['inquiry_id'])->update([
                'status' => 'replied',
                'read_at' => now(),
            ]);
        }

        return redirect()
            ->route('customer')
            ->with('customer_success', 'Customer record created successfully.');
    }
}
