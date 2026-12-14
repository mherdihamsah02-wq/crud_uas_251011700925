@extends('layouts.admin')
@section('title', 'Edit item')
@section('eyebrow', $fashion->kode)
@section('heading', 'Edit item')
@section('content')
  @include('admin.fashion._form', ['action' => route('fashion.update', $fashion)])
@endsection
