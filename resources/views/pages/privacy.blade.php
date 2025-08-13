@extends('layouts.app')

@section('title', 'Política de Privacidade - Meu Site')
@section('description', 'Leia nossa política de privacidade e uso de dados.')

{{-- Inclui partial SEO --}}
@include('layouts.partials.seo', [
    'title' => 'Política de Privacidade - Meu Site',
    'description' => 'Leia nossa política de privacidade e uso de dados.',
    'image' => asset('images/og-privacy.jpg')
])

@section('content')
<h1 class="text-3xl font-bold mb-4">Política de Privacidade</h1>
<p class="mb-4">Aqui explicamos como tratamos os seus dados pessoais e sua privacidade.</p>
<!-- Adicione o texto completo da política aqui -->
@endsection
