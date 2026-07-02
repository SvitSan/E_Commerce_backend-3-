<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        $tickets = SupportTicket::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Support tickets retrieved successfully.',
            'data' => $tickets,
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
            'priority' => 'nullable|string|in:low,medium,high',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $ticket = SupportTicket::create([
            'user_id' => $request->user()->id,
            'subject' => $request->subject,
            'message' => $request->message,
            'priority' => $request->priority ?? 'medium',
            'status' => 'open',
        ]);

        // Notify admins of new support ticket
        $admins = User::where('role', 'admin')->get();
        $userName = $request->user()->name;
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'support_ticket',
                'title' => 'New Support Ticket',
                'message' => "New support ticket from {$userName}: {$ticket->subject}",
                'data' => json_encode(['ticket_id' => $ticket->id]),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Support ticket created successfully.',
            'data' => $ticket,
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $ticket = SupportTicket::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Ticket retrieved successfully.',
            'data' => $ticket,
        ], 200);
    }

    public function reply(Request $request, $id)
    {
        $ticket = SupportTicket::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket not found',
            ], 404);
        }

        if ($ticket->status === 'closed') {
            return response()->json([
                'success' => false,
                'message' => 'This ticket is closed.',
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $reply = [
            'user_id' => $request->user()->id,
            'user_name' => $request->user()->name,
            'message' => $request->message,
            'created_at' => now()->toDateTimeString(),
        ];

        $replies = json_decode($ticket->replies ?? '[]', true) ?: [];
        $replies[] = $reply;

        $ticket->update([
            'replies' => json_encode($replies),
            'status' => 'waiting_for_support',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reply added successfully.',
            'data' => $ticket,
        ], 200);
    }

    public function close(Request $request, $id)
    {
        $ticket = SupportTicket::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket not found',
            ], 404);
        }

        $ticket->update(['status' => 'closed']);

        return response()->json([
            'success' => true,
            'message' => 'Ticket closed successfully.',
            'data' => $ticket,
        ], 200);
    }
}