<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentRequestStoreRequest;
use App\Http\Requests\DocumentUploadRequest;
use App\Http\Requests\TicketStatusRequest;
use App\Http\Requests\TicketStoreRequest;
use App\Models\Document;
use App\Models\DocumentRequest;
use App\Models\Ticket;
use App\Models\TicketNotification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $tickets = Ticket::with(['user', 'agent'])
            ->when($user->isCustomer(), fn ($query) => $query->where('user_id', $user->id))
            ->orderByRaw("CASE status 
                WHEN 'new' THEN 1 
                WHEN 'in_progress' THEN 2 
                WHEN 'completed' THEN 3 
                ELSE 4 
            END")
            ->latest()
            ->paginate(10);

        return view('tickets.index', compact('tickets', 'user'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isCustomer(), 403, 'Solo los usuarios pueden crear tickets.');

        return view('tickets.create', [
            'types' => Ticket::TYPES,
            'transports' => Ticket::TRANSPORTS,
        ]);
    }

    public function store(TicketStoreRequest $request): RedirectResponse
    {
        $ticket = Ticket::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'ticket_type' => $request->ticket_type,
            'transport_mode' => $request->transport_mode,
            'product' => $request->product,
            'country_origin' => $request->country_origin,
            'country_destination' => $request->country_destination,
        ]);

        $this->notifyAgentsAboutTicket($ticket, 'Nuevo ticket disponible para revisión.');

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', 'Ticket creado correctamente.');
    }

    public function show(Request $request, Ticket $ticket): View
    {
        $this->authorizeTicketView($request->user(), $ticket);

        $ticket->load([
            'user',
            'agent',
            'documents.uploader',
            'documents.request',
            'documentRequests.agent',
        ]);

        return view('tickets.show', [
            'ticket' => $ticket,
            'types' => Ticket::TYPES,
            'statuses' => Ticket::STATUSES,
        ]);
    }

    public function assign(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->ensureAgent($request->user());

        if ($ticket->agent_id && $ticket->agent_id !== $request->user()->id) {
            return back()->withErrors(['ticket' => 'El ticket ya fue tomado por otro agente.']);
        }

        $ticket->forceFill([
            'agent_id' => $request->user()->id,
            'status' => $ticket->status === 'new' ? 'in_progress' : $ticket->status,
        ])->save();

        $this->addNotification(
            $ticket->user,
            $ticket,
            "{$request->user()->name} tomó el ticket."
        );

        return back()->with('status', 'Ticket asignado correctamente.');
    }

    public function updateStatus(TicketStatusRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->ensureAssignedAgent($request->user(), $ticket);

        $ticket->update(['status' => $request->status]);

        $this->addNotification(
            $ticket->user,
            $ticket,
            "El estado del ticket pasó a {$request->status}."
        );

        return back()->with('status', 'Estado actualizado.');
    }

    public function requestDocument(DocumentRequestStoreRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->ensureAssignedAgent($request->user(), $ticket);

        $documentRequest = DocumentRequest::create([
            'ticket_id' => $ticket->id,
            'agent_id' => $request->user()->id,
            'description' => $request->description,
        ]);

        $this->addNotification(
            $ticket->user,
            $ticket,
            "Se solicitó documentación adicional: {$documentRequest->description}"
        );

        return back()->with('status', 'Solicitud registrada.');
    }

    public function uploadDocument(DocumentUploadRequest $request, Ticket $ticket): RedirectResponse
    {
        abort_unless($request->user()->id === $ticket->user_id, 403, 'Solo el usuario creador puede subir documentos.');

        $documentRequest = null;
        if ($request->filled('document_request_id')) {
            $documentRequest = $ticket->documentRequests()
                ->where('id', $request->document_request_id)
                ->firstOrFail();
        }

        $path = $request->file('document')->store("tickets/{$ticket->id}", 'public');

        $document = Document::create([
            'ticket_id' => $ticket->id,
            'uploaded_by' => $request->user()->id,
            'document_request_id' => $documentRequest?->id,
            'original_name' => $request->file('document')->getClientOriginalName(),
            'stored_name' => basename($path),
            'mime_type' => $request->file('document')->getClientMimeType(),
            'size' => $request->file('document')->getSize(),
            'disk' => 'public',
        ]);

        if ($documentRequest) {
            $documentRequest->update([
                'is_completed' => true,
                'completed_at' => now(),
            ]);
        }

        if ($ticket->agent) {
            $this->addNotification(
                $ticket->agent,
                $ticket,
                "{$request->user()->name} adjuntó nueva documentación."
            );
        }

        return back()->with('status', 'Documento cargado.');
    }

    protected function authorizeTicketView(User $user, Ticket $ticket): void
    {
        if ($user->isCustomer() && $ticket->user_id !== $user->id) {
            abort(403, 'No puedes acceder a este ticket.');
        }
    }

    protected function ensureAgent(User $user): void
    {
        abort_unless($user->isAgent(), 403, 'Solo agentes pueden realizar esta acción.');
    }

    protected function ensureAssignedAgent(User $user, Ticket $ticket): void
    {
        $this->ensureAgent($user);

        if ($ticket->agent_id !== $user->id) {
            abort(403, 'Debes ser el agente asignado.');
        }
    }

    protected function notifyAgentsAboutTicket(Ticket $ticket, string $message): void
    {
        User::query()
            ->where('role', 'agent')
            ->get()
            ->each(fn ($agent) => $this->addNotification($agent, $ticket, $message));
    }

    protected function addNotification(User $recipient, Ticket $ticket, string $message): void
    {
        TicketNotification::create([
            'recipient_id' => $recipient->id,
            'ticket_id' => $ticket->id,
            'message' => $message,
        ]);
    }
}
