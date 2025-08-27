@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')

<div class="col-md-10 off-set-md1 dashboard-title-container">
    <h2>Meus eventos</h2><hr>
</div>
<div class="col-md-10 offset-md-1 dashboard-events-container">
    @if(session('msg'))
    <div class="alert alert-success">
        <p>{{ session('msg') }}</p>
    </div>
@endif
    @if(count($events) > 0)
   <table class="table">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Nome</th>
            <th scope="col">Participantes</th>
            <th scope="col">Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($events as $event)
            <tr>
                <td scope="row">{{ $loop->index + 1 }}</td>
                <td><a href="/events/{{ $event->id }}">{{ $event->title }}</a></td>
                <td>{{ count($event->users) }}</td>
                <td>
                    <a href="/events/edit/{{ $event->id }}" class="btn btn-warning btn-sm"><ion-icon name="create-outline"></ion-icon>Editar</a>

                    <form action="/events/delete/{{ $event->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"><ion-icon name="trash-outline"></ion-icon>Deletar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
    @else
        <p>Você ainda não tem eventos, <a href="/events/create">criar evento</a></p>
    @endif
</div>
<div class="col-md-10 off-set-md1 dashboard-title-container">
    <h2>Eventos que estou participando</h2><hr>
</div>
<div class="col-md-10 offset-md-1 dashboard-events-container">
    @if(count($eventsAsParticipant) > 0)
       <table class="table">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Nome</th>
            <th scope="col">Participantes</th>
            <th scope="col">Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($eventsAsParticipant as $event)
            <tr>
                <td scope="row">{{ $loop->index + 1 }}</td>
                <td><a href="/events/{{ $event->id }}">{{ $event->title }}</a></td>
                <td>{{ count($event->users) }}</td>
                <td>
                    <form action="/events/leave/{{ $event->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-secondary">
                            <ion-icon name="log-out-outline"></ion-icon> Sair do evento
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
    @else
    <p>Você ainda não está participando de nenhum evento, <a href="/">Veja todos os eventos.</a></p>
    @endif
</div>

@endsection
