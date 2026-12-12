@extends('layouts.salon')
@section('title', 'Edit service')

@section('content')
<h3 class="mb-3">Edit service</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('services.update', $service) }}">
        @method('PUT')
        @include('services._form')
    </form>
</div></div>
@endsection
