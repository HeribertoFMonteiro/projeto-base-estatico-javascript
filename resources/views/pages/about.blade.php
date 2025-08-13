@extends('layouts.app')

@section('title', $title ?? 'Sobre - MinhaMarca')

@section('content')
    {{-- Inclui o partial SEO com caminho correto --}}
    @include('layouts.partials.seo', [
        'title' => $title ?? 'Sobre - MinhaMarca',
        'description' => $description ?? 'Conheça a história e missão da MinhaMarca.',
        'image' => $image ?? asset('images/og-about.jpg')
    ])

    <section class="max-w-3xl mx-auto text-gray-800">
        <h1 class="text-4xl font-bold mb-6">Sobre Nós</h1>
        <p class="mb-4 text-lg leading-relaxed">
            Esta é a página sobre a nossa empresa, missão e valores. Trabalhamos para oferecer soluções de qualidade para nossos clientes, focando em inovação e atendimento personalizado.
        </p>
        <p class="text-lg leading-relaxed">
            Nossa equipe é formada por profissionais experientes e dedicados, comprometidos com a excelência em cada projeto.
        </p>
    </section>
@endsection
