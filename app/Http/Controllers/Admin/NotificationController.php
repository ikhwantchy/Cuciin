<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        // Get unique notifications with recipient count
        $notifications = Notification::select(
                'title', 
                'message', 
                'type', 
                'icon', 
                'link',
                \DB::raw('MIN(id) as id'),
                \DB::raw('MIN(created_at) as created_at'),
                \DB::raw('COUNT(*) as recipient_count')
            )
            ->groupBy('title', 'message', 'type', 'icon', 'link')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('admin.notifications.index', compact('notifications'));
    }

    public function create()
    {
        return view('admin.notifications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:promo,system',
            'icon' => 'nullable|string|max:50',
            'link' => 'nullable|string|max:255',
            'target' => 'required|in:all,customers',
        ]);

        // Get target users
        $users = $request->target === 'all' 
            ? User::all() 
            : User::where('role', 'customer')->get();

        // Create notification for each user
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'type' => $validated['type'],
                'title' => $validated['title'],
                'message' => $validated['message'],
                'icon' => $validated['icon'] ?? null,
                'link' => $validated['link'] ?? null,
            ]);
        }

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notifikasi berhasil dikirim ke ' . $users->count() . ' pengguna!');
    }
}
