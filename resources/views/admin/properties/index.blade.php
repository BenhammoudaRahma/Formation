@extends('admin.admin')

@section('title', 'Biens')

@section('content')
<div class="container mt-4">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">@yield('title')</h4>
            <a href="{{ route('admin.properties.create') }}" class="btn btn-success">
                <i class="bi bi-plus-lg"></i> Ajouter
            </a>
        </div>

        <div class="card-body">

<table class="table table-striped">
    <thead>
        <tr>
            <th>Titre</th>
            <th>Description</th>
             <th>rooms</th>
             <th>bedrooms</th>
             <th>floor</th>
             <th>surface</th>
            <th>price</th>
            <th>city</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
       

        @foreach ($properties as $property)
            <tr>
                <td>{{ $property->title }}</td>
                <td>{{ $property->description }}</td>
                <td>{{ $property->rooms }}</td>
                <td>{{ $property->bedrooms }}</td>
                <td>{{ $property->floor }}</td>
                <td>{{ $property->surface }} m²</td>
                <td>{{ number_format($property->price, 0, ',', ' ') }}</td>
                <td>{{ $property->city }}</td>
                <td>
                    <div class="d-flex gap-2" justify-content-end>
                    <a href="{{ route('admin.properties.edit', $property->id) }}" class="btn btn-primary"><i class="bi bi-pencil-fill"></i></a>
                    
                    <form action="{{ route('admin.properties.destroy', $property->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
                </td> 
            </tr>
        @endforeach
    </tbody>
</table>

{{ $properties->links() }}

@endsection
