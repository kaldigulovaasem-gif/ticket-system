<h1>Tickets</h1>

@foreach ($tickets as $ticket)

    <div style="border:1px solid #ccc; margin:10px; padding:10px;">

        <h3>
            <a href="{{ url('/tickets/' . $ticket->id) }}">
                {{ $ticket->title }}
            </a>
        </h3>

        <p>{{ $ticket->message }}</p>

    </div>

@endforeach
