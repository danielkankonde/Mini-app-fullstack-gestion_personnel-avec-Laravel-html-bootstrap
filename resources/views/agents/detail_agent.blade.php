@extends('layout')

@section('content')
<br><br><br>
    <h1 class="text-capitalize text-center mx-10 bg-dark text-white">Les informations sur l'agent {{ $agent->noms }}</h1>
       <br><br><br>
   <table class="table table-hover table-striped-columns">
      <thead>
         <tr>
            <th scope="col">Matricule</th>
            <th scope="col">Noms</th>
            <th scope="col">Téléphone</th>
            <th scope="col">Sexe</th>
            <th scope="col">Actions</th>
         </tr>
      </thead>
      <tbody>
                <tr>
                    <th scope="row">{{ $agent->matricule}}</th>
                    <td>{{ $agent->noms }}</td>
                    <td>{{ $agent->telephone }}</td>
                    <td>{{ $agent->sexe }}</td>
                    <td class="d-flex">
                        <form action="{{ route('agents.delete', $agent->id)}}" method="post">
                            <button class="btn btn-danger"type="submit">X</button>
                        </form>
                    </td>
                </tr>
            <p class="text-center text-white">No invoice found.</p>
      </tbody>
   </table>
   <br><br><br>
@endsection