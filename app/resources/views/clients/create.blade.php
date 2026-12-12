@extends('layouts.salon')
@section('title', 'Add client')

@section('content')
<h3 class="mb-3">Add client</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('clients.store') }}">
        @include('clients._form')
    </form>
</div></div>
@endsection
