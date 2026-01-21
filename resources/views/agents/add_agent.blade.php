@extends('layout')

@section('content')
<br><br><br>
    <h1 class="text-capitalize text-center mx-10 bg-dark text-white">Enregistrer un nouveau Agent</h1>
    <form action="{{ route('agents.save')}}" class="mt-5" method="post">
        @csrf
        <label for="matricule">Matricule</label>
        <input type="text" class="form-control @error('matricule') is-invalid @enderror" name="matricule" id="matricule">
        @error('matricule')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

        <label for="noms">Noms</label>
        <input type="text" class="form-control @error('noms') is-invalid @enderror" name="noms" id="noms">
         @error('noms')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        <label for="telephone">Téléphone</label>
        <input type="text" class="form-control @error('telephone') is-invalid @enderror" name="telephone" id="telephone">
        @error('telephone')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        <label for="sexe">Sexe</label>
        <select name="sexe" class="form-control @error('sexe') is-invalid @enderror" id="sexe">
            <option>Choisissez entre deux genre...</option>
            <option value="M">M</option>
            <option value="F">F</option>
        </select>
        @error('sexe')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        <button class="btn btn-success mt-3" type="submit">Enregistrer</button>
    </form>
    <br><br><br>
@endsection