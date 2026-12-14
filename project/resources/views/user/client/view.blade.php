@extends('layouts.dashboard')
@section('title', 'Ticket #' . $ticket->id)

@php
    $tkStatus = strtolower((string) $ticket->status);
    $tkBadge = match ($tkStatus) {
        'pending' => 'warning',
        'replied', 'answered' => 'success',
        'open' => 'info',
        'closed' => '',
        default => 'primary',
    };
@endphp

@push('styles')
<style>
    .tk-chat .chat-box { height: 480px; overflow-y: auto; padding: 22px; background: #f7f9fc; scroll-behavior: smooth; display: flex; flex-direction: column; }
    .tk-chat .bubble { position: relative; max-width: 78%; padding: 12px 16px; margin-bottom: 14px; border-radius: 16px; font-size: 14px; line-height: 1.55; word-break: break-word; }
    .tk-chat .bubble strong { font-size: 12.5px; font-weight: 700; }
    .tk-chat .bubble-user { align-self: flex-end; margin-left: auto; background: var(--db-brand); color: #fff; border-bottom-right-radius: 4px; box-shadow: 0 6px 16px rgba(0, 84, 223, .18); }
    .tk-chat .bubble-user strong { color: #dbe6ff; }
    .tk-chat .bubble-admin { align-self: flex-start; margin-right: auto; background: #fff; color: var(--db-text); border: 1px solid var(--db-line); border-bottom-left-radius: 4px; box-shadow: var(--db-shadow); }
    .tk-chat .bubble-admin strong { color: var(--db-brand); }
    .tk-chat .msg-meta { display: block; margin-top: 6px; font-size: 11px; opacity: .75; }
    .tk-chat .bubble-user .msg-meta { text-align: right; }
    .tk-chat .sound-control { cursor: pointer; }
    .tk-chat .sound-control.muted { background: var(--db-danger-50); border-color: var(--db-danger-50); color: var(--db-danger) !important; }
    .tk-chat .tk-reply textarea.form-control { min-height: 96px; resize: vertical; }
    .tk-chat .tk-reply-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-top: 12px; }
    @media (max-width: 575.98px) {
        .tk-chat .chat-box { height: 60vh; padding: 14px; }
        .tk-chat .bubble { max-width: 90%; }
    }
</style>
@endpush

@section('contents')
<div class="tk-chat">
    <div class="db-page-head">
        <div>
            <div class="db-breadcrumb">
                <a href="{{ route('user.support') }}">Support tickets</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>Ticket #{{ $ticket->id }}</span>
            </div>
            <h2>{{ $ticket->subject }}</h2>
            <p>
                <span class="db-badge {{ $tkBadge }} me-2">{{ ucfirst($ticket->status) }}</span>
                Opened {{ \Carbon\Carbon::parse($ticket->created_at)->format('d M, Y h:i A') }}
            </p>
        </div>
        <div class="db-page-actions">
            <button type="button" class="db-btn light sound-control" id="soundToggleBtn" title="Click to mute/unmute notifications">
                <i class="fas fa-volume-up" id="soundIcon"></i>
                <span id="soundText">Sound ON</span>
            </button>
            <a href="{{ route('user.support') }}" class="db-btn outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
        </div>
    </div>

    <div class="db-card">
        <div class="db-card-head">
            <div>
                <h3><i class="fa-solid fa-comments"></i> Conversation</h3>
                <p>New replies from our support team appear here automatically.</p>
            </div>
        </div>

        <div class="chat-box" id="chatBox">
            <div class="bubble bubble-user">
                <strong>You:</strong><br>
                {{ $ticket->message }}
                <span class="msg-meta text-end">
                    {{ \Carbon\Carbon::parse($ticket->created_at)->diffForHumans() }}
                </span>
            </div>

            @foreach($replies as $reply)
                <div class="bubble {{ $reply->user_id ? 'bubble-user' : 'bubble-admin' }}">
                    <strong>{{ $reply->user_id ? 'You' : 'Support team' }}:</strong><br>
                    {{ $reply->message }}
                    <span class="msg-meta">
                        {{ \Carbon\Carbon::parse($reply->created_at)->diffForHumans() }}
                    </span>
                </div>
            @endforeach
        </div>

        <div class="db-card-foot">
            @if($ticket->status != 'closed')
                <form action="{{ route('user.support.reply', $ticket->id) }}" method="POST" id="replyForm" class="db-form tk-reply">
                    @csrf
                    <label for="replyMessage" class="visually-hidden">Your reply</label>
                    <textarea name="message" id="replyMessage" class="form-control" rows="3" required placeholder="Type your reply here..."></textarea>
                    <div class="tk-reply-actions">
                        <span class="db-help m-0"><i class="fa-solid fa-circle-info me-1"></i>Our team usually replies within a few hours.</span>
                        <button type="submit" id="sendBtn" class="db-btn">
                            Send <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            @else
                <div class="db-alert db-alert-info mb-0 pe-3">
                    <i class="fa-solid fa-lock"></i>
                    <div>This ticket is closed. Open a new ticket if you need further help.</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {

        // Notification sound (loops until the user interacts with the reply box)
        var notificationSound = new Audio("{{ asset_image('assets/images/ring.mp3') }}");
        notificationSound.loop = true;
        notificationSound.volume = 1.0;

        var isSoundEnabled = true;

        $('#soundToggleBtn').click(function() {
            isSoundEnabled = !isSoundEnabled;
            if(isSoundEnabled) {
                $(this).removeClass('muted');
                $('#soundIcon').removeClass('fa-volume-mute').addClass('fa-volume-up');
                $('#soundText').text('Sound ON');
            } else {
                $(this).addClass('muted');
                $('#soundIcon').removeClass('fa-volume-up').addClass('fa-volume-mute');
                $('#soundText').text('Sound OFF');
                stopRingtone();
            }
        });

        function stopRingtone() {
            if(!notificationSound.paused) {
                notificationSound.pause();
                notificationSound.currentTime = 0;
            }
        }

        $('#replyMessage').on('focus click keydown', function() {
            stopRingtone();
        });

        function escapeHtml(text) {
            return $('<div>').text(text).html();
        }

        // Server-rendered bubbles use Bengali sender labels
        function translateSenders(html) {
            return html
                .split('অ্যাডমিন সাপোর্ট:').join('Support team:')
                .split('আপনি:').join('You:');
        }

        var chatBox = document.getElementById("chatBox");
        if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;

        var lastReplyId = "{{ $replies->count() > 0 ? $replies->last()->id : 0 }}";
        var baseCheckUrl = "{{ route('user.support.check_new', $ticket->id) }}";

        $('#replyForm').on('submit', function(e) {
            e.preventDefault();

            stopRingtone();

            var message = $('#replyMessage').val();
            if(message.trim() == '') return;

            var formData = $(this).serialize();
            $('#replyMessage').val('');

            var btnOriginal = $('#sendBtn').html();
            $('#sendBtn').prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i>');

            var myMessageHtml = `
                <div class="bubble bubble-user">
                    <strong>You:</strong><br>
                    ${escapeHtml(message)}
                    <span class="msg-meta text-end">Just now</span>
                </div>
            `;
            $('#chatBox').append(myMessageHtml);
            chatBox.scrollTop = chatBox.scrollHeight;

            $.ajax({
                url: $(this).attr('action'),
                type: "POST",
                data: formData,
                success: function(res) {
                    $('#sendBtn').prop('disabled', false).html(btnOriginal);
                    if(res.data && res.data.id) {
                        lastReplyId = res.data.id;
                    }
                },
                error: function(xhr) {
                    $('#sendBtn').prop('disabled', false).html(btnOriginal);
                    alert('Your message could not be sent. Please check your internet connection and try again.');
                }
            });
        });

        function checkNewMessages() {
            var finalUrl = baseCheckUrl + "?t=" + new Date().getTime();

            $.ajax({
                url: finalUrl,
                type: "GET",
                data: { last_id: lastReplyId },
                success: function(res) {
                    if(res.has_new) {
                        $('#chatBox').append(translateSenders(res.html));
                        chatBox.scrollTop = chatBox.scrollHeight;
                        lastReplyId = res.last_id;

                        if(res.html.includes('bubble-admin') && isSoundEnabled) {
                            var promise = notificationSound.play();
                            if (promise !== undefined) {
                                promise.catch(error => {
                                    console.log('Autoplay prevented. Click page once.');
                                });
                            }
                        }
                    }
                }
            });
        }

        setInterval(checkNewMessages, 3000);

        // Unlock audio playback after the first user interaction
        $(document).one('click keydown touchstart', function() {
            notificationSound.play().then(() => {
                notificationSound.pause();
                notificationSound.currentTime = 0;
            }).catch(error => {});
        });
    });
</script>
@endpush
