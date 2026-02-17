@extends('admin.admin')

@section('title', $property->exists ? 'Modifier un bien' : 'Ajouter un bien')

@section('content')

<div class="container mt-4">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">@yield('title')</h4>
            
        </div>

        <div class="card-body">

<form action="{{ $property->exists ? route('admin.properties.update', $property->id) : route('admin.properties.store') }}" method="POST">
    @csrf
    @method($property->exists ? 'PUT' : 'POST')

    <div class="row g-3">

        <div class="col-md-6">
            @include('shared.input', [
            'label' => 'Titre',
            'name' => 'title',
            'value' => old('title', $property->title)
            ])
        </div>

        <div class="col-md-6">
            @include('shared.input', [
            'label' => 'Description',
            'type' => 'textarea',
            'name' => 'description',
            'value' => old('description', $property->description)
            ])
        </div>

        <div class="col-md-6">
            @include('shared.input', [
            'label' => 'Surface',
            'name' => 'surface',
            'value' => old('surface', $property->surface)
            ])
        </div>

        <div class="col-md-6">
            @include('shared.input', [
            'label' => 'Rooms',
            'name' => 'rooms',
            'value' => old('rooms', $property->rooms)
            ])
        </div>

        <div class="col-md-6">
            @include('shared.input', [
            'label' => 'bedrooms',
            'name' => 'bedrooms',
            'value' => old('bedrooms', $property->bedrooms)
            ])
        </div>

        <div class="col-md-6">
            @include('shared.input', [
            'label' => 'Floor',
            'name' => 'floor',
            'value' => old('floor', $property->floor)
            ])
        </div>

        <div class="col-md-6">
            @include('shared.input', [
            'label' => 'Prix',
            'name' => 'price',
            'value' => old('price', $property->price)
            ])
        </div>

        <div class="col-md-6">
            @include('shared.input', [
            'label' => 'Ville',
            'name' => 'city',
            'value' => old('city', $property->city)
            ])
        </div>

        <div class="col-md-6">
            @include('shared.input', [
            'label' => 'Adresse',
            'name' => 'address',
            'value' => old('address', $property->address)
            ])
        </div>

        <div class="col-md-6">
            @include('shared.input', [
            'label' => 'Code postal',
            'name' => 'postal_code',
            'value' => old('postal_code', $property->postal_code)
            ])
        </div>

        <div class="col-12">
            @include('shared.checkbox', [
            'label' => 'Vendu',
            'name' => 'sold',
            'value' => old('sold', $property->sold)
            ])
        </div>

    </div>

    <div class="text-end mt-4">
        <button type="submit" class="btn btn-primary px-4">
            {{ $property->exists ? 'Modifier' : 'Ajouter' }}
        </button>
    </div>

</form>

        </div>
    </div>

</div>

@endsection
