@extends('layout')

@section('content')
    <br><br><br>
    <h1 class="text-capitalize text-center mx-10 bg-dark text-white">Modifier un nouveau Service</h1>
    {{-- Afficher les erreurs de validation --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>             
   @endif
    <form action="{{ route('services.update', $service->id)}}" class="mt-5" method="post">
        @csrf
        @method('PUT') {{-- Indique que c'est une requête PUT pour la mise à jour --}}
        <label for="code">Code</label>
        <input type="text" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $service->code) }}" name="code" id="code">

        @error('code')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        <label for="noms">Libelle</label>
        <input type="text" class="form-control @error('libelle') is-invalid @enderror" value="{{ old('libelle', $service->libelle) }}" name="libelle" id="libelle">
        @error('libelle')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        <button class="btn btn-success mt-3" type="submit">Modifier</button>
    </form>
    <br><br><br>
@endsection