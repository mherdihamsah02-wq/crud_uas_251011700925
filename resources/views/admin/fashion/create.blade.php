@extends('layouts.admin')
@section('title', 'Tambah item')
@section('eyebrow', 'Koleksi Fashion')
@section('heading', 'Tambah item baru')
@section('content')
  @include('admin.fashion._form', ['action' => route('fashion.store')])
@endsection
