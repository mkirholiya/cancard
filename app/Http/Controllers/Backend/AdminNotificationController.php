<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminNotificationController extends Controller
{
    /**
     * Paginated list of all notifications for the current admin.
     */
    public function index(): View
    {
        $notifications = Auth::guard('admin')->user()
            ->notifications()
            ->latest()
            ->paginate(25);

        return view('backend.notifications.index', compact('notifications'));
    }

    /**
     * Mark a notification as read and send the admin to the linked screen.
     */
    public function readAndRedirect(string $id): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();
        $notification = $admin->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        $data = $notification->data;
        if (($data['type'] ?? '') === 'brochure_request') {
            return redirect()->route('admin.brochure.requests');
        }

        $url = isset($data['action_url']) && is_string($data['action_url']) ? $data['action_url'] : route('admin.dashboard');

        return redirect()->to($url);
    }

    /**
     * Mark every unread notification as read for the current admin.
     */
    public function markAllRead(): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();
        $admin->unreadNotifications()->update(['read_at' => now()]);

        return redirect()->back()->with('message', 'All notifications marked as read.')->with('alert-type', 'success');
    }

    /**
     * Delete a notification
     */
    public function destroy(string $id): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();
        $notification = $admin->notifications()->where('id', $id)->firstOrFail();
        $notification->delete();

        return redirect()->back()->with('message', 'Notification deleted successfully.')->with('alert-type', 'success');
    }
}
