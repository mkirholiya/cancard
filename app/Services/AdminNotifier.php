<?php

namespace App\Services;

use App\Models\Admin;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;

class AdminNotifier
{
    /**
     * Send a database notification to every active admin account.
     */
    public static function notifyAllActive(Notification $notification): void
    {
        $admins = Admin::query()->where('status', 'Active')->get();
        if ($admins->isEmpty()) {
            return;
        }
        NotificationFacade::send($admins, $notification);
    }
}
