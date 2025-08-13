@extends('layouts.app')

@section('title', 'Política de Cookies - Meu Site')
@section('description', 'Entenda como usamos cookies em nosso site.')

{{-- Inclui partial SEO --}}
@include('layouts.partials.seo', [
    'title' => 'Política de Cookies - Meu Site',
    'description' => 'Entenda como usamos cookies em nosso site.',
    'image' => asset('images/og-cookies.jpg') // ajuste a imagem se quiser
])

@section('content')
<h1 class="text-3xl font-bold mb-4">Política de Cookies</h1>
<p class="mb-4">Explicamos quais cookies usamos e como eles impactam sua experiência.</p>
<!-- Adicione o texto completo da política de cookies aqui -->
@endsection
