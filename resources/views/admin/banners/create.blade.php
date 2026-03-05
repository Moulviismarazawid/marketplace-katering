@extends('layouts.app')

@php
  $title = 'Admin - Create Banner';
  $pageTitle = 'Tambah Banner';
  $pageSubtitle = 'Buat banner untuk landing page.';
@endphp

@section('content')
  <div class="max-w-4xl space-y-6">
    <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" class="space-y-5">
      @csrf
      @include('admin.banners._form')
    </form>
  </div>
@endsection