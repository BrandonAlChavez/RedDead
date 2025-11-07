<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Animales</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white font-sans">
  <nav class="bg-black border-b border-gray-700">
    <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-16">
      <!-- Logo -->
      <div class="flex items-center space-x-3">
        <img src="{{ asset('imagenes/rdr2.png') }}" alt="Logo" class="w-8 h-8">
        <span class="text-xl font-bold tracking-wide">
          <span class="text-white">RED DEAD REDEMPTION</span>
          <span class="text-red-600">II</span>
        </span>
      </div>

      <!-- Links -->
      <div class="flex space-x-6">
        <a href="{{route ('index')}}" class="hover:text-red-500 transition">Inicio</a>
        <a href="{{route ('animales')}}" class="hover:text-red-500 transition">Animales</a>
        <a href="{{route ('misiones')}}" class="hover:text-red-500 transition">Misiones</a>
      </div>
    </div>
  </nav>

  <header>
    <div class="bg-black bg-opacity-70 p-10 inline-block rounded-lg">
      <h1 class="text-5xl font-bold text-red-600 mb-4">Fauna del Salvaje Oeste</h1>
      <p class="text-gray-200 text-lg">Explora los animales más icónicos que puedes encontrar en Red Dead Redemption 2.</p>
    </div>
  </header>

  <!-- Sección de animales -->
  <main class="max-w-7xl mx-auto py-16 px-6 grid md:grid-cols-3 gap-8">

    <!-- Animal 1 -->
    <div class="bg-zinc-900 p-6 rounded-lg border border-red-800 hover:scale-105 transition-transform">
    <img src="{{ asset('imagenes/oso.webp') }}" alt="Oso Grizzly" class="w-full h-64 object-cover object-center rounded-lg mb-4">
      <h2 class="text-2xl font-semibold text-red-600 mb-2">Oso Grizzly</h2>
      <p class="text-gray-300 text-sm">Uno de los depredadores más peligrosos del norte. Es extremadamente agresivo y puede matar de un solo golpe.</p>
    </div>

    <!-- Animal 2 -->
    <div class="bg-zinc-900 p-6 rounded-lg border border-red-800 hover:scale-105 transition-transform">
      <img src="{{ asset('imagenes/lobo.webp') }}" alt="Lobo Gris" class="w-full h-64 object-cover object-center rounded-lg mb-4">
      <h2 class="text-2xl font-semibold text-red-600 mb-2">Lobo Gris</h2>
      <p class="text-gray-300 text-sm">Caza en manada y suele encontrarse en regiones boscosas. Es rápido, astuto y peligroso si te rodean.</p>
    </div>

    <!-- Animal 3 -->
    <div class="bg-zinc-900 p-6 rounded-lg border border-red-800 hover:scale-105 transition-transform">
      <img src="{{ asset('imagenes/ciervo.webp') }}" alt="Ciervo de cola blanca" class="w-full h-64 object-cover object-center rounded-lg mb-4">
      <h2 class="text-2xl font-semibold text-red-600 mb-2">Ciervo</h2>
      <p class="text-gray-300 text-sm">Común en las praderas y bosques. Fuente esencial de carne y piel para los cazadores.</p>
    </div>

    <!-- Animal 4 -->
    <div class="bg-zinc-900 p-6 rounded-lg border border-red-800 hover:scale-105 transition-transform">
      <img src="{{ asset('imagenes/bisonte.webp') }}" alt="Bisonte Americano" class="w-full h-64 object-cover object-center rounded-lg mb-4">
      <h2 class="text-2xl font-semibold text-red-600 mb-2">Bisonte Americano</h2>
      <p class="text-gray-300 text-sm">Gigante de las llanuras. Fue cazado casi hasta la extinción, pero aún puede verse en las grandes praderas.</p>
    </div>

    <!-- Animal 5 -->
    <div class="bg-zinc-900 p-6 rounded-lg border border-red-800 hover:scale-105 transition-transform">
      <img src="{{ asset('imagenes/caiman.webp') }}" alt="Caimán del Mississippi" class="w-full h-64 object-cover object-center rounded-lg mb-4">
      <h2 class="text-2xl font-semibold text-red-600 mb-2">Caimán</h2>
      <p class="text-gray-300 text-sm">Habita en las zonas pantanosas de Lemoyne. Es un depredador silencioso y letal.</p>
    </div>

    <!-- Animal 6 -->
    <div class="bg-zinc-900 p-6 rounded-lg border border-red-800 hover:scale-105 transition-transform">
      <img src="{{ asset('imagenes/puma.webp') }}" alt="Puma" class="w-full h-64 object-cover object-center rounded-lg mb-4">
      <h2 class="text-2xl font-semibold text-red-600 mb-2">Puma</h2>
      <p class="text-gray-300 text-sm">Depredador sigiloso que ataca por sorpresa. Uno de los animales más temidos por los jugadores.</p>
    </div>

    <!-- Animal 7 -->
    <div class="bg-zinc-900 p-6 rounded-lg border border-red-800 hover:scale-105 transition-transform">
      <img src="{{ asset('imagenes/jabali.webp') }}" alt="Jabalí Salvaje" class="w-full h-64 object-cover object-center rounded-lg mb-4">
      <h2 class="text-2xl font-semibold text-red-600 mb-2">Jabalí Salvaje</h2>
      <p class="text-gray-300 text-sm">Se encuentra en bosques y pantanos. Aunque pequeño, es muy agresivo cuando se siente amenazado.</p>
    </div>

    <!-- Animal 8 -->
    <div class="bg-zinc-900 p-6 rounded-lg border border-red-800 hover:scale-105 transition-transform">
      <img src="{{ asset('imagenes/alce.webp') }}" alt="Alce Americano" class="w-full h-64 object-cover object-center rounded-lg mb-4">
      <h2 class="text-2xl font-semibold text-red-600 mb-2">Alce Americano</h2>
      <p class="text-gray-300 text-sm">Uno de los animales más grandes del norte. Sus astas son impresionantes y muy codiciadas.</p>
    </div>

    <!-- Animal 9 -->
    <div class="bg-zinc-900 p-6 rounded-lg border border-red-800 hover:scale-105 transition-transform">
      <img src="{{ asset('imagenes/castor.webp') }}" alt="Castor Común" class="w-full h-64 object-cover object-center rounded-lg mb-4">
      <h2 class="text-2xl font-semibold text-red-600 mb-2">Castor</h2>
      <p class="text-gray-300 text-sm">Habita ríos y lagos. Famoso por sus represas, es valioso por su piel fina y resistente.</p>
    </div>

  </main>

  <footer class="bg-zinc-950 text-gray-500 text-sm text-center py-6">
    © 2025 Inspirado en Red Dead Redemption 2 | Todos los derechos reservados
  </footer>
</body>
</html>
