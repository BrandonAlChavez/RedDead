<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inicio </title>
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
        <a href="{{route ('animales')}}" class="hover:text-red-500 transition">Animales</a>
        <a href="{{route ('misiones')}}" class="hover:text-red-500 transition">Misiones</a>
      </div>
    </div>
  </nav>

  <main class="min-h-screen flex flex-col justify-center items-center bg-[url('https://cdn.wallpapersafari.com/81/44/BzQdLZ.jpg')] bg-cover bg-center">
    <div class="bg-black bg-opacity-70 p-10 rounded-lg text-center">
      <h1 class="text-5xl font-bold text-red-600 mb-4">Bienvenido al Oeste</h1>
      <p class="text-gray-200 text-lg">Explora, comercia y sobrevive en el salvaje oeste.</p>
      <a href="#banda" class="mt-6 inline-block bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition">Conocer la Banda</a>
    </div>
  </main>

  <!-- Banda De Dutch-->
  <section id="banda" class="py-20 bg-black border-t border-gray-700">
    <div class="max-w-7xl mx-auto px-6">
      <h2 class="text-4xl font-bold text-center text-red-600 mb-10">La Banda de Dutch van der Linde</h2>
      <p class="text-gray-400 text-center max-w-3xl mx-auto mb-14">
        La banda de Dutch Van der Linde está formada por forajidos, rebeldes y soñadores que buscan libertad en un mundo que se vuelve cada vez más moderno y despiadado. Cada miembro tiene su historia, su lealtad y su destino.
      </p>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">

        <!-- Dutch -->
        <div class="bg-red-700 rounded-lg overflow-hidden shadow-lg hover:scale-105 transition-transform">
          <img src="{{ asset('imagenes/dutch.jpeg') }}" alt="Dutch Van der Linde" class="w-full h-52 object-cover">
          <div class="p-4">
            <h3 class="text-xl font-semibold mb-1">Dutch Van der Linde</h3>
            <p class="text-sm text-gray-100">Líder carismático que sueña con un mundo sin leyes. Su idealismo lo lleva al borde de la locura.</p>
          </div>
        </div>

        <!-- Arthur -->
        <div class="bg-red-700 rounded-lg overflow-hidden shadow-lg hover:scale-105 transition-transform">
          <img src="{{ asset('imagenes/arthur.jpeg') }}" alt="Arthur Morgan" class="w-full h-52 object-cover">
          <div class="p-4">
            <h3 class="text-xl font-semibold mb-1">Arthur Morgan</h3>
            <p class="text-sm text-gray-100">El hombre de confianza de Dutch. Fuerte, sabio y con un corazón dividido entre la lealtad y la redención.</p>
          </div>
        </div>

        <!-- John -->
        <div class="bg-red-700 rounded-lg overflow-hidden shadow-lg hover:scale-105 transition-transform">
          <img src="{{ asset('imagenes/john.jpeg') }}" alt="John Marston" class="w-full h-52 object-cover">
          <div class="p-4">
            <h3 class="text-xl font-semibold mb-1">John Marston</h3>
            <p class="text-sm text-gray-100">Pistolero decidido a dejar atrás la vida criminal. Lucha por su familia y una segunda oportunidad.</p>
          </div>
        </div>

        <!-- Hosea -->
        <div class="bg-red-700 rounded-lg overflow-hidden shadow-lg hover:scale-105 transition-transform">
          <img src="{{ asset('imagenes/hosea.jpeg') }}" alt="Hosea Matthews" class="w-full h-52 object-cover">
          <div class="p-4">
            <h3 class="text-xl font-semibold mb-1">Hosea Matthews</h3>
            <p class="text-sm text-gray-100">Co-fundador de la banda. Inteligente, pacífico y con un gran sentido de la moral.</p>
          </div>
        </div>

        <!-- Micah -->
        <div class="bg-red-700 rounded-lg overflow-hidden shadow-lg hover:scale-105 transition-transform">
          <img src="{{ asset('imagenes/micah.jpeg') }}" alt="Micah Bell" class="w-full h-52 object-cover">
          <div class="p-4">
            <h3 class="text-xl font-semibold mb-1">Micah Bell</h3>
            <p class="text-sm text-gray-100">Ambicioso, violento y traicionero. Busca poder a cualquier costo, incluso la lealtad.</p>
          </div>
        </div>

        <!-- Molly -->
        <div class="bg-red-700 rounded-lg overflow-hidden shadow-lg hover:scale-105 transition-transform">
          <img src="{{ asset('imagenes/molly.jpeg') }}" alt="Molly O'Shea" class="w-full h-52 object-cover">
          <div class="p-4">
            <h3 class="text-xl font-semibold mb-1">Molly O'Shea</h3>
            <p class="text-sm text-gray-100">Amante de Dutch, atrapada entre el amor y la desesperación por la vida fuera de la ley.</p>
          </div>
        </div>

        <!-- Abigail -->
        <div class="bg-red-700 rounded-lg overflow-hidden shadow-lg hover:scale-105 transition-transform">
          <img src="{{ asset('imagenes/abigail.jpeg') }}" alt="Abigail Roberts" class="w-full h-52 object-cover">
          <div class="p-4">
            <h3 class="text-xl font-semibold mb-1">Abigail Roberts</h3>
            <p class="text-sm text-gray-100">Esposa de John y madre de Jack. Protectora, valiente y dispuesta a todo por su familia.</p>
          </div>
        </div>

        <!-- Sadie -->
        <div class="bg-red-700 rounded-lg overflow-hidden shadow-lg hover:scale-105 transition-transform">
          <img src="{{ asset('imagenes/sadie.jpeg') }}" alt="Sadie Adler" class="w-full h-52 object-cover">
          <div class="p-4">
            <h3 class="text-xl font-semibold mb-1">Sadie Adler</h3>
            <p class="text-sm text-gray-100">Viuda convertida en cazarrecompensas. Fuerte, decidida y temida en todo el oeste.</p>
          </div>
        </div>

        <!-- Pearson -->
        <div class="bg-red-700 rounded-lg overflow-hidden shadow-lg hover:scale-105 transition-transform">
          <img src="{{ asset('imagenes/pearson.jpeg') }}" alt="Pearson" class="w-full h-52 object-cover">
          <div class="p-4">
            <h3 class="text-xl font-semibold mb-1">Pearson</h3>
            <p class="text-sm text-gray-100">Ex marinero y cocinero de la banda. Alegre, bromista y esencial en el campamento.</p>
          </div>
        </div>

      </div>
    </div>
  </section>

   <!-- Formulario de contacto -->
  <section id="contacto" class="py-20 bg-zinc-950 border-t border-gray-700">
    <h2 class="text-4xl font-bold text-center text-red-600 mb-10">Únete al Oeste</h2>
    <form class="max-w-lg mx-auto bg-black p-8 rounded-lg border border-red-800 shadow-lg">
      <div class="mb-4">
        <label for="nombre" class="block text-gray-300 mb-2">Nombre</label>
        <input type="text" id="nombre" class="w-full p-3 rounded bg-zinc-900 border border-gray-700 text-white" placeholder="Tu nombre">
      </div>
      <div class="mb-4">
        <label for="email" class="block text-gray-300 mb-2">Correo electrónico</label>
        <input type="email" id="email" class="w-full p-3 rounded bg-zinc-900 border border-gray-700 text-white" placeholder="tucorreo@example.com">
      </div>
      <div class="mb-4">
        <label for="mensaje" class="block text-gray-300 mb-2">Mensaje</label>
        <textarea id="mensaje" rows="4" class="w-full p-3 rounded bg-zinc-900 border border-gray-700 text-white" placeholder="Escribe tu mensaje..."></textarea>
      </div>
      <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg w-full transition">Enviar</button>
    </form>
  </section>

  <!-- Footer -->
  <footer class="bg-zinc-950 text-gray-500 text-sm text-center py-6">
    © 2025 Mi Página Inspirada en Red Dead Redemption 2 | Todos los derechos reservados
  </footer>

</body>
</html>
