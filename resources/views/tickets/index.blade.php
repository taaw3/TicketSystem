@extends('layouts.app')

@section('title','Tickets')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h3>Tickets</h3>

    <a href="/tickets/create" class="btn btn-primary">
        + New Ticket
    </a>

</div>

<div class="card shadow-sm">

    <div class="card-body p-0">

        <table class="table table-hover mb-0">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Ticket</th>

                    <th>Subject</th>

                    <th>Priority</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            @forelse($tickets as $ticket)

                <tr>

                    <td>{{ $ticket->id }}</td>

                    <td>{{ $ticket->ticket_number }}</td>

                    <td>{{ $ticket->subject }}</td>

                    <td>{{ $ticket->priority }}</td>

                    <td>{{ $ticket->status }}</td>

                    <td>

                        <a href="#" class="btn btn-sm btn-outline-primary">

                            View

                        </a>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center p-4">

                        No Tickets Found

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection