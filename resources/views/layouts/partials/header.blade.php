<header class="sticky top-0 z-50 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 text-white shadow-lg transition-colors duration-500 overflow-hidden">
  <div class="container mx-auto flex items-center justify-between p-4 perspective-1000">
    <a href="{{ url('/') }}"
       class="text-3xl font-extrabold tracking-wide text-white hover:text-indigo-500 transition duration-500 drop-shadow-[0_0_6px_rgba(99,102,241,0.8)] hover:drop-shadow-[0_0_15px_rgba(99,102,241,1)] transform-gpu hover:-translate-y-1 hover:scale-105">
      MinhaMarca
    </a>

    <!-- Botão hambúrguer para mobile -->
    <button id="menu-btn" aria-label="Abrir menu" aria-expanded="false"
      class="block md:hidden focus:outline-none focus:ring-2 focus:ring-indigo-500 rounded relative w-10 h-10 perspective-500 transition-transform duration-500 will-change-transform">
      <span class="sr-only">Abrir menu</span>
      <div class="hamburger-line absolute top-4 left-2 w-6 h-0.5 bg-white rounded transition-transform duration-300"></div>
      <div class="hamburger-line absolute top-6 left-2 w-6 h-0.5 bg-white rounded transition-opacity duration-300"></div>
      <div class="hamburger-line absolute top-8 left-2 w-6 h-0.5 bg-white rounded transition-transform duration-300"></div>
    </button>

    <!-- Menu desktop -->
    <nav id="menu" class="hidden md:flex space-x-10 text-lg font-semibold">
      <a href="{{ url('/') }}"
         class="relative group text-gray-300 hover:text-indigo-500 transition duration-300 transform-gpu hover:rotate-3 hover:scale-110 will-change-transform">
        Home
        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-500 transition-all group-hover:w-full rounded"></span>
      </a>
      <a href="{{ url('/about') }}"
         class="relative group text-gray-300 hover:text-indigo-500 transition duration-300 transform-gpu hover:-rotate-3 hover:scale-110 will-change-transform">
        Sobre
        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-500 transition-all group-hover:w-full rounded"></span>
      </a>
      <a href="{{ url('/contact') }}"
         class="relative group text-gray-300 hover:text-indigo-500 transition duration-300 transform-gpu hover:rotate-3 hover:scale-110 will-change-transform">
        Contato
        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-500 transition-all group-hover:w-full rounded"></span>
      </a>
      <a href="{{ url('/privacy') }}"
         class="relative group text-gray-300 hover:text-indigo-500 transition duration-300 transform-gpu hover:-rotate-3 hover:scale-110 will-change-transform">
        Política de Privacidade
        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-500 transition-all group-hover:w-full rounded"></span>
      </a>
      <a href="{{ url('/terms') }}"
         class="relative group text-gray-300 hover:text-indigo-500 transition duration-300 transform-gpu hover:rotate-3 hover:scale-110 will-change-transform">
        Termos de Uso
        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-500 transition-all group-hover:w-full rounded"></span>
      </a>
    </nav>
  </div>

  <!-- Menu mobile -->
  <nav id="mobile-menu" class="hidden md:hidden bg-gray-800 dark:bg-gray-700 overflow-hidden transition-max-height duration-500 ease-in-out rounded-b-lg shadow-lg">
    <a href="{{ url('/') }}" class="block px-6 py-4 border-b border-gray-700 hover:bg-gray-700 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors duration-200">Home</a>
    <a href="{{ url('/about') }}" class="block px-6 py-4 border-b border-gray-700 hover:bg-gray-700 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors duration-200">Sobre</a>
    <a href="{{ url('/contact') }}" class="block px-6 py-4 border-b border-gray-700 hover:bg-gray-700 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors duration-200">Contato</a>
    <a href="{{ url('/privacy') }}" class="block px-6 py-4 border-b border-gray-700 hover:bg-gray-700 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors duration-200">Política de Privacidade</a>
    <a href="{{ url('/terms') }}" class="block px-6 py-4 border-b border-gray-700 hover:bg-gray-700 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors duration-200">Termos de Uso</a>
  </nav>

  <script>
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    menuBtn.addEventListener('click', () => {
      const expanded = menuBtn.getAttribute('aria-expanded') === 'true';
      menuBtn.setAttribute('aria-expanded', !expanded);

      // Toggle mobile menu visibility
      if (mobileMenu.classList.contains('hidden')) {
        mobileMenu.classList.remove('hidden');
        mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
      } else {
        mobileMenu.style.maxHeight = '0px';
        setTimeout(() => {
          mobileMenu.classList.add('hidden');
        }, 300);
      }

      // Animate hamburger icon lines
      menuBtn.classList.toggle('open');

      // Adiciona animação 3D rotacionando o botão
      if(menuBtn.classList.contains('open')){
        menuBtn.style.transform = 'rotateY(180deg)';
      } else {
        menuBtn.style.transform = 'rotateY(0deg)';
      }
    });
  </script>

  <style>
    /* Hamburger lines */
    #menu-btn {
      position: relative;
      width: 40px;
      height: 40px;
      cursor: pointer;
      transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
      transform-style: preserve-3d;
      perspective: 800px;
    }

    #menu-btn .hamburger-line {
      position: absolute;
      left: 10px;
      width: 20px;
      height: 2px;
      background-color: white;
      border-radius: 2px;
      transition: all 0.3s ease;
      transform-origin: center;
    }

    #menu-btn .hamburger-line:nth-child(1) {
      top: 12px;
    }

    #menu-btn .hamburger-line:nth-child(2) {
      top: 18px;
    }

    #menu-btn .hamburger-line:nth-child(3) {
      top: 24px;
    }

    /* Quando aberto */
    #menu-btn.open .hamburger-line:nth-child(1) {
      transform: translateY(6px) rotate(45deg);
    }

    #menu-btn.open .hamburger-line:nth-child(2) {
      opacity: 0;
    }

    #menu-btn.open .hamburger-line:nth-child(3) {
      transform: translateY(-6px) rotate(-45deg);
    }

    /* Animação para menu mobile */
    #mobile-menu {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease-in-out;
      border-radius: 0 0 10px 10px;
    }
  </style>
</header>
