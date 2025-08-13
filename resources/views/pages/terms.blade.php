@extends('layouts.app')

@section('title', 'Termos de Uso - Meu Site')
@section('description', 'Conheça os termos e condições para usar nosso site.')

{{-- Inclui partial SEO --}}
@include('layouts.partials.seo', [
    'title' => 'Termos de Uso - Meu Site',
    'description' => 'Conheça os termos e condições para usar nosso site.',
    'image' => asset('images/og-terms.jpg')
])

@section('content')
<h1 class="text-3xl font-bold mb-4">Termos de Uso</h1>
<p class="mb-4">Leia atentamente os termos e condições de uso do nosso site.</p>
<!-- Adicione o texto completo dos termos aqui -->
@endsection
