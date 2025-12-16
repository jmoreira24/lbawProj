<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $customerId = Auth::id();
        
        $notifications = Notification::where('customer_id', $customerId)
            ->with(['customerNotification', 'buyerNotification'])
            ->orderBy('creation_date', 'desc')
            ->paginate(15);

        return view('pages.notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $customerId = Auth::id();
        
        $notification = Notification::where('id', $id)
            ->where('customer_id', $customerId)
            ->firstOrFail();
            
        $notification->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        $customerId = Auth::id();
        
        Notification::where('customer_id', $customerId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    public function getUnreadCount()
    {
        $customerId = Auth::id();
        
        $count = Notification::where('customer_id', $customerId)
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }
}
