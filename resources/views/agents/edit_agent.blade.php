@extends('layout')

@section('content')
    <br><br><br>
    <h1 class="text-capitalize text-center mx-10 bg-dark text-white">Modifier un nouveau Agent</h1>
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
    <form action="{{ route('agents.update', $agent->id )}}" class="mt-5" method="post">
        @csrf
        @method('PUT') {{-- Indique que c'est une requête PUT pour la mise à jour --}}

        <label for="matricule">Matricule</label>
        <input type="text" class="form-control @error('matricule') is-invalid @enderror" value="{{ old('matricule', $agent->matricule) }}" name="matricule" id="matricule">

        @error('matricule')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        <label for="noms">Noms</label>
        <input type="text" class="form-control @error('noms') is-invalid @enderror" value="{{ old('noms', $agent->noms) }}" name="noms" id="noms">
        @error('noms')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

        <label for="telephone">Téléphone</label>
        <input type="text" class="form-control @error('matricule') is-invalid @enderror" value="{{ old('telephone', $agent->telephone) }}" name="telephone" id="telephone">
        @error('matricule')
            <div class="invalid-feedback">
                {{ $message }}
           </div>
        @enderror

        <label for="sexe">Sexe</label>
        <select name="sexe" class="form-control @error('matricule') is-invalid @enderror" id="sexe">
            <option value="M">{{ $agent->sexe }}</option>
            <option value="F">F</option>
        </select>
        @error('matricule')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
                                @enderror
        <button class="btn btn-success mt-3" type="submit">Modifier</button>
    </form>
    <br><br><br>
@endsection