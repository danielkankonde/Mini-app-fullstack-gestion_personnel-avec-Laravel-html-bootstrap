@extends('layout')

@section('content')
<br><br><br>
    <h1 class="text-capitalize text-center mx-10 bg-dark text-white">Les informations sur l'agent {{ $service->code }}</h1>
       <br><br><br>
   <table class="table table-hover table-striped-columns">
      <thead>
         <tr>
            <th scope="col">Code</th>
            <th scope="col">Libelle</th>
            <th scope="col">Actions</th>
         </tr>
      </thead>
      <tbody>
            <tr>
                    <th scope="row">{{ $service->code}}</th>
                    <td>{{ $service->libelle }}</td>
                    <td class="d-flex">
                        <form action="{{ route('agents.delete', $service->id )}}" method="post">
                            <button class="btn btn-danger"type="submit">X</button>
                        </form>
                    </td>
            </tr>
      </tbody>
   </table>
   <br><br><br>
@endsection