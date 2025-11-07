<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Misiones</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white font-sans">

  <!-- NAVBAR -->
  <nav class="bg-black border-b border-gray-800 fixed top-0 left-0 w-full z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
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


  <!-- CONTENIDO PRINCIPAL -->
  <main class="pt-24 pb-20 max-w-6xl mx-auto px-6">
    <h2 class="text-4xl font-bold mb-8 text-red-600 text-center">Misiones Principales</h2>
    <p class="text-gray-300 text-center mb-10">
      Explora todas las misiones principales del juego. Lista completa basada en la guía oficial.
    </p>

    <!-- BLOQUE DE MISIONES -->
    <div class="space-y-6">

      <!-- CAPÍTULO 1 -->
      <section class="bg-gray-900 rounded-lg p-6">
        <h3 class="text-2xl font-semibold mb-2 text-red-500">Capítulo 1: Colter</h3>
        <p class="text-gray-300 mb-4">
          Tras un asalto fallido en Blackwater, la banda de Dutch se refugia en las montañas de Grizzlies. 
          El frío y la nieve dificultan la supervivencia, obligándolos a esconderse en la ciudad minera abandonada 
          de Colter mientras esperan mejores condiciones.
        </p>
        <ul class="list-disc list-inside text-gray-200 space-y-1">
          <li>Forajidos del oeste</li>
          <li>Entra, perseguido por un recuerdo</li>
          <li>La consecuencia del Génesis</li>
          <li>Viejos amigos</li>
          <li>¿Quién diablos es Leviticus Cornwall?</li>
          <li>Hacia el este</li>
        </ul>
      </section>

      <!-- CAPÍTULO 2 -->
      <section class="bg-gray-900 rounded-lg p-6">
        <h3 class="text-2xl font-semibold mb-2 text-red-500">Capítulo 2: Mirador de la Herradura</h3>
        <p class="text-gray-300 mb-4">
          La banda se asienta en un campamento cerca de Valentine. Arthur puede explorar libremente el mundo abierto, 
          conocer personajes, realizar trabajos menores y prepararse para futuros robos y conflictos dentro y fuera 
          de la ciudad.
        </p>
        <ul class="list-disc list-inside text-gray-200 space-y-1">
          <li>Americano descansando</li>
          <li>Sociedad educada, estilo Valentine</li>
          <li>Prestar dinero y otros pecados</li>
          <li>El que esté libre de pecado…</li>
          <li>Los primeros serán los últimos</li>
          <li>Tiempos de desasosiego</li>
          <li>Sale, perseguido por un orgullo herido</li>
          <li>¿Bienaventurados los mansos?</li>
          <li>Amor único y verdadero (I, II, III)</li>
          <li>Aceite de serpiente bueno y auténtico</li>
          <li>Las columnas de América</li>
          <li>Derramando petróleo (I, II, III, IV)</li>
          <li>Una escena pastoral americana</li>
        </ul>
      </section>

      <!-- CAPÍTULO 3 -->
      <section class="bg-gray-900 rounded-lg p-6">
        <h3 class="text-2xl font-semibold mb-2 text-red-500">Capítulo 3: Clemens Point</h3>
        <p class="text-gray-300 mb-4">
          La banda se traslada al sur, en Lemoyne, y se ve atrapada en la guerra familiar entre los Gray y los Braithwaite. 
          Arthur realiza misiones para la banda mientras intenta sobrevivir a los conflictos de poder y mantener a la banda unida.
        </p>
        <ul class="list-disc list-inside text-gray-200 space-y-1">
          <li>El nuevo Sur</li>
          <li>Más cuestiones del sufragio femenino</li>
          <li>Destilación americana</li>
          <li>El camino del amor verdadero (I, II, III)</li>
          <li>Un error sin mala intención</li>
          <li>Amigos en los bajos fondos</li>
          <li>¿Sodoma? De vuelta a Gomorra</li>
          <li>Bienaventurados los pacificadores</li>
          <li>Breve paso en una bonita ciudad</li>
          <li>Disputas familiares pasadas y presentes</li>
          <li>La batalla de Shady Belle</li>
        </ul>
      </section>

      <!-- CAPÍTULO 4 -->
      <section class="bg-gray-900 rounded-lg p-6">
        <h3 class="text-2xl font-semibold mb-2 text-red-500">Capítulo 4: Shady Belle</h3>
        <p class="text-gray-300 mb-4">
          La banda se establece en una mansión abandonada cerca de Saint Denis. Surgen nuevos conflictos internos y externos, 
          mientras Dutch continúa con sus planes y Arthur empieza a cuestionar sus decisiones y lealtades.
        </p>
        <ul class="list-disc list-inside text-gray-200 space-y-1">
          <li>Bienvenido a la nueva era</li>
          <li>La joya de Lemoyne</li>
          <li>Visitas amistosas</li>
          <li>Una buena noche, caballeros</li>
          <li>Crímenes honorables</li>
          <li>La ayuda del banco</li>
          <li>Pesadilla americana</li>
          <li>El asalto a la oficina del banco de Saint Denis</li>
          <li>Sombras y susurros</li>
          <li>Caballeros en apuros</li>
          <li>La ayuda de un amigo</li>
          <li>El paraíso mercenario</li>
          <li>El fin de la inocencia</li>
        </ul>
      </section>

      <!-- CAPÍTULO 5 -->
      <section class="bg-gray-900 rounded-lg p-6">
        <h3 class="text-2xl font-semibold mb-2 text-red-500">Capítulo 5: Guarma</h3>
        <p class="text-gray-300 mb-4">
          Tras el desastre en Saint Denis, Arthur y algunos miembros de la banda quedan varados en la isla tropical de Guarma. 
          Allí deben adaptarse al clima, enfrentarse a enemigos locales y buscar la forma de regresar a casa.
        </p>
        <ul class="list-disc list-inside text-gray-200 space-y-1">
          <li>Bienvenidos al paraíso</li>
          <li>Savagery Unleashed</li>
          <li>El asesino de fusiles</li>
          <li>La balacera del fuerte</li>
          <li>Un destino compartido</li>
          <li>Fuera del paraíso</li>
          <li>Hasta que la muerte nos separe</li>
          <li>En busca de una salida</li>
          <li>Un mundo mejor</li>
        </ul>
      </section>

      <!-- CAPÍTULO 6 -->
      <section class="bg-gray-900 rounded-lg p-6">
        <h3 class="text-2xl font-semibold mb-2 text-red-500">Capítulo 6: Beaver Hollow</h3>
        <p class="text-gray-300 mb-4">
          La banda se derrumba. Arthur empieza a sufrir la enfermedad que definirá su destino, mientras los enfrentamientos con enemigos y la lealtad a Dutch se tornan cada vez más complejos. 
          Este capítulo es el clímax de la historia de Arthur.
        </p>
        <ul class="list-disc list-inside text-gray-200 space-y-1">
          <li>Esto no terminará bien</li>
          <li>Una nueva Jerusalén</li>
          <li>El final de los débiles</li>
          <li>Redención americana</li>
          <li>Que el fuego de la redención te purifique</li>
          <li>El curso natural</li>
          <li>Lecciones de vida</li>
          <li>La fe del hombre moderno</li>
          <li>¿Qué es la vida sin honor?</li>
          <li>Nosotros somos más que ellos</li>
          <li>El sonido del ocaso</li>
          <li>La última oportunidad</li>
          <li>El hombre de poca fe</li>
          <li>Mi último hijo</li>
          <li>De la tierra al paraíso</li>
          <li>Querido hermano</li>
          <li>Una amistad traicionada</li>
          <li>Hermanos hasta el final</li>
          <li>Un adiós digno</li>
        </ul>
      </section>

      <!-- EPÍLOGO 1 -->
      <section class="bg-gray-900 rounded-lg p-6">
        <h3 class="text-2xl font-semibold mb-2 text-red-500">Epílogo, Parte 1: Rancho Pronghorn</h3>
        <p class="text-gray-300 mb-4">
          John Marston retoma la vida familiar mientras la banda se disuelve. El jugador experimenta la reconstrucción de la granja y nuevas tareas relacionadas con la vida civil.
        </p>
        <ul class="list-disc list-inside text-gray-200 space-y-1">
          <li>El principio del fin</li>
          <li>Hacer un nuevo hogar</li>
          <li>Un lugar para trabajar</li>
          <li>Una mujer del pasado</li>
          <li>La familia está creciendo</li>
          <li>El regreso del viejo amigo</li>
          <li>Un nuevo propósito</li>
          <li>Reparar lo que se rompió</li>
          <li>La tierra prometida</li>
          <li>El nuevo día</li>
        </ul>
      </section>

      <!-- EPÍLOGO 2 -->
      <section class="bg-gray-900 rounded-lg p-6">
        <h3 class="text-2xl font-semibold mb-2 text-red-500">Epílogo, Parte 2: Beecher’s Hope</h3>
        <p class="text-gray-300 mb-4">
          John consolida su vida familiar en Beecher’s Hope. Enfrenta los últimos desafíos de su pasado, asegurando la seguridad de su familia y cerrando el ciclo de su historia.
        </p>
        <ul class="list-disc list-inside text-gray-200 space-y-1">
          <li>Un nuevo comienzo</li>
          <li>El regreso de Sadie</li>
          <li>Viejos enemigos</li>
          <li>Reencuentro</li>
          <li>Reparaciones finales</li>
          <li>Una casa terminada</li>
          <li>Una reunión con Charles</li>
          <li>Un paso más allá</li>
          <li>El cazador de recompensas</li>
          <li>Revancha</li>
          <li>Últimos recuerdos</li>
          <li>Un viejo problema</li>
          <li>El último enfrentamiento</li>
          <li>Un nuevo amanecer</li>
          <li>Fin del viaje</li>
          <li>Un nuevo horizonte</li>
        </ul>
      </section>

    </div>
  </main>

  <!-- FOOTER -->
  <footer class="bg-zinc-950 text-gray-500 text-sm text-center py-6">
    © 2025 Inspirado en Red Dead Redemption 2 | Todos los derechos reservados
  </footer>

</body>
</html>
