@extends('layouts.app')

@php
  $title = 'Admin - Edit Banner';
  $pageTitle = 'Edit Banner';
  $pageSubtitle = 'Ubah detail banner landing page.';
@endphp

@section('content')
  <div class="max-w-4xl space-y-6">
    <form method="POST" action="{{ route('admin.banners.update', $banner) }}" enctype="multipart/form-data" class="space-y-5">
      @csrf
      @method('PUT')
      @include('admin.banners._form', ['banner' => $banner])
    </form>
  </div>
@endsection