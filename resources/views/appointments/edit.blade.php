@extends('layouts.salon')
@section('title', 'Edit appointment')

@section('content')
<h3 class="mb-3">Edit appointment</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('appointments.update', $appointment) }}">
        @method('PUT')
        @include('appointments._form')
    </form>
</div></div>
@endsection
