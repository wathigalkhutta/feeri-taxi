<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SupportController extends Controller
{
    /**
     * Get all support tickets
     */
    public function getTickets(Request $request)
    {
        $query = SupportTicket::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        $tickets = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => $tickets->items(),
            'pagination' => [
                'total' => $tickets->total(),
                'per_page' => $tickets->perPage(),
                'current_page' => $tickets->currentPage(),
            ],
        ]);
    }

    /**
     * Create a new support ticket
     */
    public function createTicket(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $ticket = SupportTicket::create($request->all());

        return response()->json([
            'message' => 'Ticket created successfully',
            'ticket' => $ticket,
        ], 201);
    }

    /**
     * Get a specific ticket
     */
    public function getTicket(SupportTicket $ticket)
    {
        return response()->json([
            'ticket' => $ticket->load('messages'),
        ]);
    }

    /**
     * Update a ticket
     */
    public function updateTicket(Request $request, SupportTicket $ticket)
    {
        $validator = Validator::make($request->all(), [
            'subject' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'priority' => 'sometimes|in:low,medium,high,urgent',
            'status' => 'sometimes|in:open,in_progress,resolved,closed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $ticket->update($request->all());

        return response()->json([
            'message' => 'Ticket updated successfully',
            'ticket' => $ticket,
        ]);
    }

    /**
     * Close a ticket
     */
    public function closeTicket(SupportTicket $ticket)
    {
        $ticket->update(['status' => 'closed']);

        return response()->json([
            'message' => 'Ticket closed successfully',
            'ticket' => $ticket,
        ]);
    }

    /**
     * Add a message to a ticket
     */
    public function addMessage(Request $request, SupportTicket $ticket)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $message = TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user_id,
            'message' => $request->message,
        ]);

        return response()->json([
            'message' => 'Message added successfully',
            'data' => $message,
        ], 201);
    }

    /**
     * Get ticket messages
     */
    public function getMessages(SupportTicket $ticket)
    {
        $messages = $ticket->messages()->paginate(15);

        return response()->json([
            'data' => $messages->items(),
            'pagination' => [
                'total' => $messages->total(),
                'per_page' => $messages->perPage(),
                'current_page' => $messages->currentPage(),
            ],
        ]);
    }
}
