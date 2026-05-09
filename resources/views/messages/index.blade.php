<x-app-layout>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .msgs-page { min-height: calc(100vh - 64px); background: #f0f2f5; display: flex; justify-content: center; align-items: flex-start; padding: 36px 16px 48px; }
        .msgs-container { width: 100%; max-width: 640px; background: #fff; border-radius: 18px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,.1); }
        .msgs-header { padding: 18px 22px 14px; background: #075e54; display: flex; align-items: center; gap: 12px; }
        .msgs-header-title { color: #fff; font-size: 18px; font-weight: 700; flex: 1; }
        .msgs-header-count { background: rgba(255,255,255,.18); color: #fff; font-size: 12px; font-weight: 600; padding: 3px 10px; border-radius: 20px; }
        .msgs-empty { padding: 60px 20px; text-align: center; color: #8696a0; }
        .msgs-empty i { font-size: 3rem; opacity: .3; display: block; margin-bottom: 12px; }
        .msgs-empty p { font-size: 14px; line-height: 1.6; }
        .conv-item { display: flex; align-items: center; gap: 14px; padding: 14px 20px; text-decoration: none; color: inherit; border-bottom: 1px solid #f5f5f5; transition: background .12s; position: relative; }
        .conv-item:last-child { border-bottom: none; }
        .conv-item:hover { background: #f5f5f5; }
        .conv-avatar { width: 50px; height: 50px; border-radius: 50%; background: #25d366; color: #075e54; font-size: 20px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .conv-body { flex: 1; min-width: 0; }
        .conv-top { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 3px; }
        .conv-name { font-size: 15px; font-weight: 600; color: #111; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 200px; }
        .conv-time { font-size: 11.5px; color: #8696a0; flex-shrink: 0; }
        .conv-time.unread { color: #25d366; font-weight: 600; }
        .conv-bottom { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
        .conv-preview { font-size: 13px; color: #8696a0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; flex: 1; }
        .conv-preview.unread { color: #111; font-weight: 500; }
        .conv-logement { font-size: 11px; color: #128c7e; background: #e8f5e9; padding: 2px 8px; border-radius: 10px; white-space: nowrap; flex-shrink: 0; max-width: 120px; overflow: hidden; text-overflow: ellipsis; }
        .unread-badge { background: #25d366; color: #fff; font-size: 11px; font-weight: 700; min-width: 20px; height: 20px; border-radius: 10px; display: flex; align-items: center; justify-content: center; padding: 0 5px; flex-shrink: 0; }
        @media (max-width: 600px) { .msgs-page { padding: 0; } .msgs-container { border-radius: 0; min-height: calc(100vh - 64px); } }
    </style>
</head>

<div class="msgs-page">
<div class="msgs-container">

    <div class="msgs-header">
        <div class="msgs-header-title">
            <i class="bi bi-chat-dots-fill me-2" style="font-size:16px;"></i>{{ __('messages.messages_title') }}
        </div>
        @if ($conversations->isNotEmpty())
            <span class="msgs-header-count">
                {{ $conversations->count() }}
                {{ $conversations->count() > 1 ? __('messages.conversations') : __('messages.conversation') }}
            </span>
        @endif
    </div>

    @if ($conversations->isEmpty())
        <div class="msgs-empty">
            <i class="bi bi-chat-square-dots"></i>
            <p>{{ __('messages.no_conversations') }}<br>{{ __('messages.no_conv_hint') }}</p>
        </div>
    @else
        @foreach ($conversations as $conv)
            @php
                $other    = $conv->other_user;
                $logement = $conv->logement;
                $unread   = $conv->unread ?? 0;
                $isMe     = $conv->sender_id == auth()->id();
            @endphp
            @if (!$other || !$logement) @continue @endif

            <a href="{{ route('messages.show', ['logement' => $logement->id, 'other' => $other->id]) }}" class="conv-item">
                <div class="conv-avatar">{{ strtoupper(substr($other->name, 0, 1)) }}</div>
                <div class="conv-body">
                    <div class="conv-top">
                        <span class="conv-name">{{ $other->name }}</span>
                        <span class="conv-time {{ $unread ? 'unread' : '' }}">
                            @if ($conv->created_at->isToday())
                                {{ $conv->created_at->format('H:i') }}
                            @elseif ($conv->created_at->isYesterday())
                                {{ __('messages.yesterday') }}
                            @else
                                {{ $conv->created_at->format('d/m/Y') }}
                            @endif
                        </span>
                    </div>
                    <div class="conv-bottom">
                        <span class="conv-preview {{ $unread ? 'unread' : '' }}">
                            @if ($isMe)<i class="bi bi-check2-all me-1" style="font-size:12px;color:#8696a0;"></i>@endif
                            {{ Str::limit($conv->contenu, 45) }}
                        </span>
                        <span class="conv-logement">
                            <i class="bi bi-house-door-fill"></i>
                            {{ Str::limit($logement->titre, 16) }}
                        </span>
                        @if ($unread > 0)
                            <span class="unread-badge">{{ $unread }}</span>
                        @endif
                    </div>
                </div>
            </a>
        @endforeach
    @endif

</div>
</div>
</x-app-layout>