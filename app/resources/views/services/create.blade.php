@extends('layouts.salon')
@section('title', 'Add service')

@section('content')
<h3 class="mb-3">Add service</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('services.store') }}">
        @include('services._form')
    </form>
</div></div>
@endsection
