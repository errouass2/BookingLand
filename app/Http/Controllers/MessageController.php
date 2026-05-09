<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Logement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MessageController extends Controller
{
    // ── Liste des conversations ──────────────────────────────────
    public function index()
    {
        $userId = Auth::id();

        $conversations = Message::with(['sender', 'receiver', 'logement'])
            ->where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->orderByDesc('created_at')
            ->get()
            ->groupBy(function ($msg) use ($userId) {
                $otherId = $msg->sender_id == $userId ? $msg->receiver_id : $msg->sender_id;
                return $msg->logement_id . '-' . $otherId;
            })
            ->map(function ($msgs) use ($userId) {
                $msg = $msgs->first();
                $msg->other_id   = $msg->sender_id == $userId ? $msg->receiver_id : $msg->sender_id;
                $msg->other_user = $msg->sender_id == $userId ? $msg->receiver : $msg->sender;
                $msg->unread     = $msgs->where('receiver_id', $userId)->where('lu', false)->count();
                return $msg;
            });

        return view('messages.index', compact('conversations'));
    }

    // ── Conversation show ────────────────────────────────────────
    public function show(Logement $logement, User $other)
    {
        $userId = Auth::id();

        $isOwner      = (int) $logement->user_id === (int) $userId;
        $otherIsOwner = (int) $logement->user_id === (int) $other->id;
        abort_unless($isOwner || $otherIsOwner, 403);

        $messages = Message::with(['sender', 'receiver'])
            ->where('logement_id', $logement->id)
            ->where(function ($q) use ($userId, $other) {
                $q->where(fn($q) => $q->where('sender_id', $userId)->where('receiver_id', $other->id))
                  ->orWhere(fn($q) => $q->where('sender_id', $other->id)->where('receiver_id', $userId));
            })
            ->orderBy('created_at')
            ->get();

        // Marquer les messages reçus comme lus
        Message::where('logement_id', $logement->id)
            ->where('sender_id', $other->id)
            ->where('receiver_id', $userId)
            ->where('lu', false)
            ->update(['lu' => true]);

        return view('messages.show', compact('logement', 'other', 'messages'));
    }

    // ── Envoi AJAX ───────────────────────────────────────────────
    public function store(Request $request, Logement $logement, User $other)
    {
        // Accepte JSON et form-data
        $data = $request->json()->all() ?: $request->all();
        $request->merge($data);
        $request->validate(['contenu' => 'required|string|max:2000']);

        $userId = Auth::id();

        $isOwner      = (int) $logement->user_id === (int) $userId;
        $otherIsOwner = (int) $logement->user_id === (int) $other->id;
        abort_unless($isOwner || $otherIsOwner, 403);

        $message = Message::create([
            'logement_id' => $logement->id,
            'sender_id'   => $userId,
            'receiver_id' => $other->id,
            'contenu'     => $request->contenu,
            'lu'          => false,
        ]);

        return response()->json([
            'message' => $this->formatMessage($message),
        ]);
    }

    // ── Polling : nouveaux messages ──────────────────────────────
    public function poll(Request $request, Logement $logement, User $other)
    {
        $userId = Auth::id();
        $lastId = (int) $request->query('last_id', 0);

        // Nouveaux messages reçus depuis last_id
        $newMessages = Message::where('logement_id', $logement->id)
            ->where('sender_id', $other->id)
            ->where('receiver_id', $userId)
            ->where('id', '>', $lastId)
            ->orderBy('created_at')
            ->get();

        // Marquer comme lus immédiatement
        $newMessages->each(fn($m) => $m->update(['lu' => true]));

        // IDs des messages envoyés par moi qui ont été lus
        $readIds = Message::where('logement_id', $logement->id)
            ->where('sender_id', $userId)
            ->where('receiver_id', $other->id)
            ->where('lu', true)
            ->where('id', '>', $lastId - 50) // fenêtre raisonnable
            ->pluck('id');

        return response()->json([
            'messages' => $newMessages->map(fn($m) => $this->formatMessage($m)),
            'read_ids' => $readIds,
        ]);
    }

    // ── Nombre de messages non lus (badge navbar) ────────────────
    public function unreadCount()
    {
        $count = Message::where('receiver_id', Auth::id())
            ->where('lu', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    // ── Helper : formater un message pour le JSON ────────────────
    private function formatMessage(Message $message): array
    {
        $date = Carbon::parse($message->created_at);

        if ($date->isToday()) {
            $dateLabel = "Aujourd'hui";
        } elseif ($date->isYesterday()) {
            $dateLabel = 'Hier';
        } else {
            $dateLabel = $date->translatedFormat('d F Y');
        }

        return [
            'id'         => $message->id,
            'contenu'    => $message->contenu,
            'sender_id'  => $message->sender_id,
            'lu'         => $message->lu,
            'time'       => $date->format('H:i'),
            'date'       => $date->format('Y-m-d'),
            'date_label' => $dateLabel,
        ];
    }
}