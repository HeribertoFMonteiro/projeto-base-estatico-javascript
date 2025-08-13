@extends('layouts.app')

@section('title', 'Contato - Meu Site')
@section('description', 'Fale conosco através do nosso formulário de contato.')

{{-- Inclui partial SEO --}}
@include('layouts.partials.seo', [
    'title' => 'Contato - Meu Site',
    'description' => 'Fale conosco através do nosso formulário de contato.',
    'image' => asset('images/og-contact.jpg') // ajuste a imagem se quiser
])

@section('content')
<h1 class="text-3xl font-bold mb-4">Contato</h1>
<p class="mb-4">Você pode nos enviar uma mensagem pelo formulário abaixo.</p>

<form action="#" method="POST" class="max-w-md">
    @csrf
    <div class="mb-4">
        <label for="name" class="block font-semibold mb-1">Nome</label>
        <input type="text" name="name" id="name" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label for="email" class="block font-semibold mb-1">E-mail</label>
        <input type="email" name="email" id="email" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label for="message" class="block font-semibold mb-1">Mensagem</label>
        <textarea name="message" id="message" rows="4" class="w-full border rounded px-3 py-2" required></textarea>
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Enviar</button>
</form>
@endsection
