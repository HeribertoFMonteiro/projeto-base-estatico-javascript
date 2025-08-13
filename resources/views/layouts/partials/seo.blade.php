{{-- resources/views/layouts/partials/seo.blade.php --}}
{{-- Partial para tags SEO dinâmicas e padrão --}}

<title>{{ $title ?? config('app.name', 'MinhaMarca') }}</title>

{{-- Meta descrição para SEO --}}
<meta name="description" content="{{ $description ?? 'Descrição padrão do site' }}" />

{{-- Meta viewport (importante para responsividade) --}}
<meta name="viewport" content="width=device-width, initial-scale=1" />

{{-- Open Graph Tags para redes sociais (Facebook, LinkedIn, etc) --}}
<meta property="og:title" content="{{ $title ?? config('app.name', 'MinhaMarca') }}" />
<meta property="og:description" content="{{ $description ?? 'Descrição padrão do site' }}" />
<meta property="og:type" content="website" />
<meta property="og:url" content="{{ url()->current() }}" />
<meta property="og:image" content="{{ $image ?? asset('images/og-default.jpg') }}" />

{{-- Twitter Cards (caso use Twitter) --}}
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $title ?? config('app.name', 'MinhaMarca') }}" />
<meta name="twitter:description" content="{{ $description ?? 'Descrição padrão do site' }}" />
<meta name="twitter:image" content="{{ $image ?? asset('images/og-default.jpg') }}" />

{{-- Meta robots para SEO básico --}}
<meta name="robots" content="index, follow" />

{{-- Canonical URL para evitar conteúdo duplicado --}}
<link rel="canonical" href="{{ url()->current() }}" />
