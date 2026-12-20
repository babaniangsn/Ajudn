@extends('layouts.app')

@section('titre', 'Programmer une réunion')

@section('contenu')
<div class="page-heading"><div><h1><i class="bi bi-calendar-plus me-2 text-primary"></i>Programmer une réunion</h1></div></div>
@include('reunions._form', ['action' => route('reunions.store'), 'method' => 'POST', 'submitLabel' => 'Programmer la réunion', 'reunion' => null])
@endsection
