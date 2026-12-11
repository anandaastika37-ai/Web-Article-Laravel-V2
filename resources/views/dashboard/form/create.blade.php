@extends('dashboard.form.manage-layout')
@section('title', 'New article')

@section('content')
    <header class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">New article</h1>
        <p class="mt-1 text-sm text-gray-500">Save it as a draft first, or make it public right away.</p>
    </header>

    <form action="{{ route('article.store') }}" method="POST" class="space-y-6">
        @csrf
        @include('dashboard.form._form')
    </form>
@endsection
