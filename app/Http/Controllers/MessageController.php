<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Logement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Liste des conversations de l'utilisateur connecté
     */
    public function index()
    {
        $userId = Auth::id();

        // Récupérer toutes les conversations uniques (groupées par logement + interlocuteur)
        $conversations = Message::with(['logement', 'sender', 'receiver'])
            ->where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->get()
            ->groupBy(function ($msg) use ($userId) {
                $otherId = $msg->sender_id === $userId ? $msg->receiver_id : $msg->sender_id;
                return $msg->logement_id . '_' . $otherId;
            })
            ->map(function ($msgs) use ($userId) {
                $last = $msgs->sortByDesc('created_at')->first();
                $otherId = $last->sender_id === $userId ? $last->receiver_id : $last->sender_id;
                return [
                    'logement'    => $last->logement,
                    'other'       => $last->sender_id === $userId ? $last->receiver : $last->sender,
                    'last_msg'    => $last,
                    'unread'      => $msgs->where('receiver_id', $userId)->where('lu', false)->count(),
                ];
            })
            ->sortByDesc(fn($c) => $c['last_msg']->created_at);

        return view('messages.index', compact('conversations'));
    }

    /**
     * Afficher le chat entre 2 users pour un logement
     */
    public function show(Logement $logement, User $other)
    {
        $userId = Auth::id();

        // Vérifier que l'utilisateur fait partie de cette conversation
        $allowed = ($logement->user_id === $userId || $logement->user_id === $other->id);
        abort_unless($allowed, 403);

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

    /**
     * Envoyer un message
     */
    public function store(Request $request, Logement $logement, User $other)
    {
        $request->validate([
            'contenu' => 'required|string|max:1000',
        ]);

        $userId = Auth::id();
        abort_if($userId === $other->id, 403);

        Message::create([
            'logement_id' => $logement->id,
            'sender_id'   => $userId,
            'receiver_id' => $other->id,
            'contenu'     => $request->contenu,
        ]);

        return redirect()->route('messages.show', [$logement, $other]);
    }

    /**
     * Récupérer les nouveaux messages (polling AJAX)
     */
    public function poll(Logement $logement, User $other)
    {
        $userId = Auth::id();

        $messages = Message::with('sender')
            ->where('logement_id', $logement->id)
            ->where(function ($q) use ($userId, $other) {
                $q->where(fn($q) => $q->where('sender_id', $userId)->where('receiver_id', $other->id))
                  ->orWhere(fn($q) => $q->where('sender_id', $other->id)->where('receiver_id', $userId));
            })
            ->orderBy('created_at')
            ->get()
            ->map(fn($m) => [
                'id'         => $m->id,
                'contenu'    => $m->contenu,
                'sender_id'  => $m->sender_id,
                'sender'     => $m->sender->name,
                'created_at' => $m->created_at->format('H:i'),
                'mine'       => $m->sender_id === $userId,
            ]);

        // Marquer comme lus
        Message::where('logement_id', $logement->id)
            ->where('sender_id', $other->id)
            ->where('receiver_id', $userId)
            ->where('lu', false)
            ->update(['lu' => true]);

        return response()->json($messages);
    }

    /**
     * Nombre total de messages non lus (pour badge nav)
     */
    public function unreadCount()
    {
        $count = Message::where('receiver_id', Auth::id())->where('lu', false)->count();
        return response()->json(['count' => $count]);
    }
}