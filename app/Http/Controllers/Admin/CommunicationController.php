<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class CommunicationController extends Controller
{
    public function index(Request $request)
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
        
        return view('admin.communication.index', compact('notifications'));
    }
}
