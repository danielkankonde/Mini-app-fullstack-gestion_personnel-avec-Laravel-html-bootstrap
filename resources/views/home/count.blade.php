@extends('layout')
@section('content')
<div class="container special mt-4">
        <div class="row justify-content-center">
            <div class="col-sm-6">
            <div class="card text-white bg-primary text-center">
                <div class="card-body">
                <h3 class="card-title">Total Agents</h3>
                <p class="card-text">
                <h1>{{ $agent_count }}</h1>
                </p>
                <a href="{{ route('agents.create')}}" class="btn btn-secondary">
                    Ajouter
                </a>
                </div>
            </div>
        </div>
    </div>
</div>   
<div class="container special mt-4">
        <div class="row justify-content-center">
            <div class="col-sm-6">
            <div class="card text-white bg-primary text-center">
                <div class="card-body">
                <h3 class="card-title">Total Services</h3>
                <p class="card-text">
                <h1>{{ $service_count }}</h1>
                </p>
                <a href="{{ route('services.create')}}" class="btn btn-secondary">
                    Ajouter
                </a>
                </div>
            </div>
        </div>
    </div>
</div> 
@endsection
