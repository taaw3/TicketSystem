@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div class="row">

    <div class="col-md-3">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h6>Open Tickets</h6>

                <h2>0</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h6>In Progress</h6>

                <h2>0</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h6>Closed</h6>

                <h2>0</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h6>Total Tickets</h6>

                <h2>0</h2>

            </div>

        </div>

    </div>

</div>

@endsection