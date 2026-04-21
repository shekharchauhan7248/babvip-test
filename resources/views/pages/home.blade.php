@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="page-header">
    <h3 class="page-title"> Dashboard </h3>
</div>

<div class="row">

    <div class="col-md-4 grid-margin">
        <div class="card bg-gradient-danger text-white">
            <div class="card-body">
                <h4>Weekly Sales</h4>
                <h2>$15,000</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 grid-margin">
        <div class="card bg-gradient-info text-white">
            <div class="card-body">
                <h4>Orders</h4>
                <h2>45,000</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 grid-margin">
        <div class="card bg-gradient-success text-white">
            <div class="card-body">
                <h4>Visitors</h4>
                <h2>95,000</h2>
            </div>
        </div>
    </div>

</div>

@endsection