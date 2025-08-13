<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'title' => 'Página Inicial - MinhaMarca',
            'description' => 'Bem-vindo à MinhaMarca, sua solução digital confiável.',
            'image' => asset('images/og-home.jpg'),
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'title' => 'Sobre Nós - MinhaMarca',
            'description' => 'Conheça a história e missão da MinhaMarca.',
            'image' => asset('images/og-about.jpg'),
        ]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'title' => 'Contato - MinhaMarca',
            'description' => 'Fale conosco para tirar suas dúvidas ou solicitar um orçamento.',
            'image' => asset('images/og-contact.jpg'),
        ]);
    }

    public function privacy()
    {
        return view('pages.privacy', [
            'title' => 'Política de Privacidade - MinhaMarca',
            'description' => 'Entenda como protegemos seus dados pessoais.',
            'image' => asset('images/og-privacy.jpg'),
        ]);
    }

    public function terms()
    {
        return view('pages.terms', [
            'title' => 'Termos de Uso - MinhaMarca',
            'description' => 'Confira os termos e condições para utilização do nosso site.',
            'image' => asset('images/og-terms.jpg'),
        ]);
    }

    public function cookies()
    {
        return view('pages.cookies', [
            'title' => 'Política de Cookies - MinhaMarca',
            'description' => 'Saiba como usamos cookies para melhorar sua experiência.',
            'image' => asset('images/og-cookies.jpg'),
        ]);
    }
}
