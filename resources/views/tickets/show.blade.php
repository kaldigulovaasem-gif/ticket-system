<h2>{{ $ticket->title }}</h2>
<p>{{ $ticket->description }}</p>
<p>Status: <b>{{ $ticket->status }}</b></p>

<hr>

<h3>Replies</h3>

@forelse($ticket->comments as $comment)
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px">
        <b>{{ $comment->user->email }}</b>
        <p>{{ $comment->body }}</p>
    </div>
@empty
    <p>Reply жоқ</p>
@endforelse

<hr>

<form method="POST" action="/tickets/{{ $ticket->id }}/reply">
    @csrf
    <textarea name="body" rows="4" required></textarea>
    <br>
    <button type="submit">Reply</button>
</form>
