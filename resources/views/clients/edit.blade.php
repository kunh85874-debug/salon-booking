@extends('layouts.salon')
@section('title', 'Edit client')

@section('content')
<h3 class="mb-3">Edit client</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('clients.update', $client) }}">
        @method('PUT')
        @include('clients._form')
    </form>
</div></div>
@endsection
