<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    /**
     * Store a newly created inquiry from frontend form.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:25'],
            'company' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:3000'],
        ]);

        $inquiry = Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'company' => $validated['company'] ?? null,
            'message' => $validated['message'] ?? 'General inquiry via website form',
            'status' => 'new',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for connecting with CodeKrupa! Our team will contact you shortly.',
                'inquiry' => $inquiry,
            ]);
        }

        return redirect()->back()->with('success', 'Thank you for connecting with us! We have received your details and our team will get back to you shortly.');
    }

    /**
     * Display inquiries in Admin panel.
     */
    public function index(Request $request)
    {
        $query = Inquiry::query()->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%");
            });
        }

        $inquiries = $query->paginate(15)->withQueryString();
        $totalCount = Inquiry::count();
        $newCount = Inquiry::where('status', 'new')->count();
        $contactedCount = Inquiry::where('status', 'contacted')->count();
        $resolvedCount = Inquiry::where('status', 'resolved')->count();

        return view('admin.inquiries.index', compact(
            'inquiries',
            'totalCount',
            'newCount',
            'contactedCount',
            'resolvedCount'
        ));
    }

    /**
     * Update the status of an inquiry.
     */
    public function updateStatus(Request $request, Inquiry $inquiry)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,resolved'],
        ]);

        $inquiry->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', "Inquiry status updated to '{$validated['status']}'.");
    }

    /**
     * Remove the specified inquiry.
     */
    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->back()->with('success', 'Inquiry deleted successfully.');
    }
}
