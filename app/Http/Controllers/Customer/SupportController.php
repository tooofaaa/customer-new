<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SupportController extends Controller
{
    /**
     * Ticket list for the customer.
     */
    public function index(Request $request)
    {
        $customer = Customer::where('portal_user_id', $request->user()->id)->firstOrFail();

        $tickets = SupportTicket::forOwner('customer', $customer->id)
            ->latest()
            ->paginate(15)
            ->withQueryString()
            ->through(fn ($t) => [
                'id' => $t->id,
                'ticket_code' => $t->ticket_code,
                'category' => $t->category,
                'priority' => $t->priority,
                'status' => $t->status,
                'subject' => $t->subject,
                'sla_deadline' => $t->sla_deadline,
                'created_at' => $t->created_at,
                'message_count' => $t->messages->count(),
            ]);

        return Inertia::render('Support/Index', [
            'tickets' => $tickets,
        ]);
    }

    /**
     * Ticket detail + messages.
     */
    public function show(Request $request, $id)
    {
        $customer = Customer::where('portal_user_id', $request->user()->id)->firstOrFail();

        $ticket = SupportTicket::forOwner('customer', $customer->id)
            ->where('id', $id)
            ->with('messages')
            ->firstOrFail();

        return Inertia::render('Support/Show', [
            'ticket' => [
                'id' => $ticket->id,
                'ticket_code' => $ticket->ticket_code,
                'category' => $ticket->category,
                'priority' => $ticket->priority,
                'status' => $ticket->status,
                'subject' => $ticket->subject,
                'notes' => $ticket->notes,
                'sla_deadline' => $ticket->sla_deadline,
                'created_at' => $ticket->created_at,
                'messages' => $ticket->messages->map(fn ($m) => [
                    'id' => $m->id,
                    'sender_id' => (int) $m->sender_id,
                    'message' => $m->message,
                    'created_at' => $m->created_at,
                ]),
            ],
        ]);
    }

    /**
     * Create a support ticket.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'priority' => 'sometimes|string|max:50',
            'subject' => 'required|string|max:255',
            'notes' => 'sometimes|string|max:3000',
        ]);

        $user = $request->user();
        $customer = Customer::where('portal_user_id', $user->id)->firstOrFail();

        $ticketCode = 'SUP-'.now()->format('Ymd').'-'.str_pad((string) mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);

        $priority = $validated['priority'] ?? 'Normal';
        $slaDays = match ($priority) {
            'Urgent' => 1,
            'High' => 2,
            default => 3,
        };

        $ticket = SupportTicket::create([
            'ticket_code' => $ticketCode,
            'owner_type' => 'customer',
            'owner_id' => $customer->id,
            'category' => $validated['category'],
            'priority' => $priority,
            'status' => 'Open',
            'subject' => $validated['subject'],
            'notes' => $validated['notes'] ?? null,
            'sla_deadline' => now()->addDays($slaDays),
            'assigned_to' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Initial customer message.
        if (! empty($validated['notes'])) {
            SupportTicketMessage::create([
                'ticket_id' => $ticket->id,
                'sender_id' => $user->id,
                'message' => $validated['notes'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'ticket_code' => $ticketCode,
            'ticket_id' => $ticket->id,
            'message' => 'Support ticket created.',
        ]);
    }
}
