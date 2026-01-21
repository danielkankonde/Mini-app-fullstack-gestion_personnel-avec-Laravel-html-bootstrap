@extends('layout')

@section('content')
<br><br>
    <h1 class="text-capitalize text-center mx-10 bg-dark text-white">Listes des Services</h1>
    <a href="{{ route('services.create')}}" class="btn col-md-4 btn-primary text-white">
        Ajouter un nouveau service <span class="badge text-bg-primary-custom"></span>
   </a>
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
        @if ($services)
            @foreach ($services as $service)
                <tr>
                    <th scope="row">{{ $service->code}}</th>
                    <td>{{ $service->libelle }}</td>
                    <td class="d-flex">
                        <a href="{{ route('services.edit', $service->id )}}" class="btn btn-success">Edit</a>
                        <a href="{{ route('services.detail', $service->id )}}" class="btn btn-primary">Detail</a>
                        <form action="{{ route('services.delete', $service->id )}}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger"type="submit">X</button>
                        </form>
                    </td>
                </tr>
            @endforeach 
        @else
            <p class="text-center text-white">Aucun service trouvé</p>
        @endif
      </tbody>
   </table>
   <br><br><br>
@endsection
