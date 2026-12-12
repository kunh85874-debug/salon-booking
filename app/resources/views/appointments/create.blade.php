@extends('layouts.salon')
@section('title', 'Book appointment')

@section('content')
<h3 class="mb-3">Book appointment</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('appointments.store') }}">
        @include('appointments._form')
    </form>
</div></div>
@endsection
