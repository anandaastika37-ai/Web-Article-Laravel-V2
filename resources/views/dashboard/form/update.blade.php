@extends('dashboard.form.manage-layout')
@section('title', 'Edit article')

@section('content')
    <header class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Edit article</h1>
        <p class="mt-1 truncate text-sm text-gray-500">{{ $article->headline }}</p>
    </header>

    <form action="{{ route('article.update', $article) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        @include('dashboard.form._form')
    </form>
@endsection
