<?php

namespace App\Http\Controllers;

use App\Models\Notifications;
use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    /**
     * Show all notifications for the authenticated user.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            abort(401);
        }

        $this->authorize('viewAny', Notifications::class);

        return response()->json(
            Notifications::where('user_id', $user->id)->get()
        );
    }

    /**
     * Display the specified notification.
     */
    public function show(Request $request, string $notificationId)
    {
        $notification = Notifications::findOrFail($notificationId);
        $this->authorize('view', $notification);

        return response()->json($notification);
    }

    /**
     * Mark a notification or all of them as read.
     */
    public function patch(Request $request, ?string $notificationId = null)
    {
        $user = $request->user();

        if (! $user) {
            abort(401);
        }

        if ($notificationId) {
            $notification = Notifications::findOrFail($notificationId);
            $this->authorize('update', $notification);
            $notification->update(['is_read' => true]);

            return response()->json([
                'message' => 'The notification has been marked as read',
                'id' => $notificationId,
            ]);
        }

        $updated = Notifications::where('user_id', $user->id)
            ->update(['is_read' => true]);

        return response()->json([
            'message' => 'All notifications have been marked as read',
            'updated' => $updated,
        ]);
    }
}
