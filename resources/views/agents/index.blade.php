@extends('layout')

@section('content')
<br><br>
    <h1 class="text-capitalize text-center mx-10 bg-dark text-white">Listes des Agents</h1>
    <a href="{{ route('agents.create')}}" class="btn col-md-4 btn-primary text-white">
        Ajouter un nouveau agent <span class="badge text-bg-primary-custom"></span>
   </a>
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
        @if ($agents)
            @foreach ($agents as $agent)
                <tr>
                    <th scope="row">{{ $agent->matricule}}</th>
                    <td>{{ $agent->noms }}</td>
                    <td>{{ $agent->telephone }}</td>
                    <td>{{ $agent->sexe }}</td>
                    <td class="d-flex">
                        <a href="{{ route('agents.edit', $agent->id)}}" class="btn btn-success">Edit</a>
                        <a href="{{ route('agents.detail', $agent->id)}}" class="btn btn-primary">Detail</a>
                        <form action="{{ route('agents.delete', $agent->id)}}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">X</button>
                        </form>
                    </td>
                </tr>
            @endforeach 
        @else
            <p class="text-center text-white">No invoice found.</p>
        @endif
      </tbody>
   </table>
   <br><br><br>
@endsection