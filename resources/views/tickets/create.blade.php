@extends('layouts.app')

@section('title','Create Ticket')

@section('content')

<div class="card shadow-sm">

    <div class="card-body">

        <h3>Create Ticket</h3>

        <form method="POST" action="/tickets/store">

            @csrf

            <div class="mb-3">

                <label>Subject</label>

                <input
                    type="text"
                    name="subject"
                    class="form-control"
                    required>

            </div>

            <div class="mb-3">

                <label>Description</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="6"
                    required></textarea>

            </div>

            <div class="mb-3">

                <label>Priority</label>

                <select name="priority" class="form-control">

                    <option>Low</option>

                    <option selected>Medium</option>

                    <option>High</option>

                    <option>Critical</option>

                </select>

            </div>

            <button class="btn btn-primary">

                Create Ticket

            </button>

        </form>

    </div>

</div>

@endsection