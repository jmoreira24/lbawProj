<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * US312, US313 - View notification list
     */
    public function index()
    {
        $notifications = Notification::where('customer_id', Auth::id())
            ->orderBy('creation_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(15);
        
        return view('pages.notifications.index', compact('notifications'));
    }

    /**
     * US314 - Mark notification as read
     */
    public function markAsRead(Request $request, $id)
    {
        $notification = Notification::where('id', $id)
            ->where('customer_id', Auth::id())
            ->firstOrFail();
        
        $notification->update(['is_read' => true]);
        
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true]);
        }
        
        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(Request $request)
    {
        Notification::where('customer_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true]);
        }
        
        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Get unread notification count (for AJAX)
     */
    public function getUnreadCount()
    {
        $count = Notification::where('customer_id', Auth::id())
            ->where('is_read', false)
            ->count();
        
        return response()->json(['count' => $count]);
    }

    /**
     * Get recent notifications (for dropdown)
     */
    public function getRecent(Request $request)
    {
        $limit = min($request->input('limit', 5), 10); // Max 10, default 5
        
        $notifications = Notification::where('customer_id', Auth::id())
            ->orderBy('creation_date', 'desc')
            ->orderBy('id', 'desc')
            ->take($limit)
            ->get();
        
        return response()->json([
            'notifications' => $notifications,
            'unread_count' => Notification::where('customer_id', Auth::id())
                ->where('is_read', false)
                ->count()
        ]);
    }
}
