<?php

namespace App\Http\Controllers\ServicePortal;

use App\Http\Controllers\Controller;
use App\Models\ServiceTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the service portal dashboard.
     */
    public function index()
    {
        $user = Auth::guard('service')->user();
        
        // Find tickets matching user's ID or email address for metrics
        $allTickets = ServiceTicket::where(function($q) use ($user) {
            $q->where('service_user_id', $user->id)
              ->orWhere('email', $user->email);
        })->get();

        // Calculate simple dashboard metrics based on all tickets
        $metrics = [
            'total' => $allTickets->count(),
            'open' => $allTickets->whereIn('status', ['Open', 'In Progress', 'Pending Customer'])->count(),
            'resolved' => $allTickets->whereIn('status', ['Resolved', 'Closed'])->count(),
        ];

        // Build filtered paginated query
        $query = ServiceTicket::where(function($q) use ($user) {
            $q->where('service_user_id', $user->id)
              ->orWhere('email', $user->email);
        });

        $status = request('status');
        if ($status && $status !== 'all') {
            $statusMap = [
                'open' => 'Open',
                'inprogress' => 'In Progress',
                'pendingcustomer' => 'Pending Customer',
                'resolved' => 'Resolved',
                'closed' => 'Closed',
            ];
            if (isset($statusMap[$status])) {
                $query->where('status', $statusMap[$status]);
            }
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('service.dashboard', compact('tickets', 'metrics'));
    }

    /**
     * Show the profile edit page.
     */
    public function profile()
    {
        $user = Auth::guard('service')->user();
        return view('service.profile', compact('user'));
    }

    /**
     * Update the user profile details.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::guard('service')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'company_name' => 'required|string|max:255',
            'service_address' => 'required|string',
            'phone_updates' => 'nullable',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'company_name' => $request->company_name,
            'service_address' => $request->service_address,
            'phone_updates' => $request->has('phone_updates') ? true : false,
        ]);

        return redirect()->route('service.profile')->with('success', 'Profile updated successfully.');
    }
}
