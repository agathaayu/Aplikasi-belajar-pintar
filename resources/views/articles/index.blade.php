@extends('layouts.app')

@section('title', 'Artikel Kesehatan')

@section('content')
<h2>Artikel Edukasi Kesehatan</h2>

@foreach ($articles as $article)
    <div style="margin-bottom:20px">
        <h3>{{ $article->title }}</h3>
        <p>{{ $article->content }}</p>
    </div>
@endforeach
@endsection
