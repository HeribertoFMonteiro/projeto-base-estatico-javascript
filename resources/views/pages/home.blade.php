@extends('layouts.app')

@section('title', 'Home - Meu Site')
@section('description', 'Bem-vindo ao nosso site!')

{{-- Inclui partial SEO --}}
@include('layouts.partials.seo', [
    'title' => 'Home - Meu Site',
    'description' => 'Bem-vindo ao nosso site!',
    'image' => asset('images/og-home.jpg') // ajuste a imagem se quiser
])

@section('content')
<section class="max-w-3xl mx-auto text-gray-900 dark:text-gray-100">
    <h1 class="text-3xl font-bold mb-4">Bem-vindo ao nosso site!</h1>
    <p class="mb-4 text-lg leading-relaxed">
        Aqui você encontra informações importantes e conteúdos interessantes.
    </p>
</section>
@endsection
