<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sai Driste</title>

  <!-- Poppins font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            poppins: ['Poppins', 'sans-serif']
          },
          colors: {
            brand: '#178184'
          }
        }
      }
    }
  </script>
</head>

<body class="font-poppins bg-gray-50 text-gray-700">

  <header class="sticky top-0 z-50 shadow-md">

    <!-- Top bar -->
    <div class="bg-brand text-white text-xs sm:text-sm">
      <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-1 px-4 py-2 sm:flex-row">
        <a href="tel:+919876543210" class="flex items-center gap-2 hover:underline">
          <span aria-hidden="true">&#128222;</span>
          +91 98765 43210
        </a>
        <a href="mailto:saidrishtihospital@gmail.com" class="flex items-center gap-2 hover:underline">
          <span aria-hidden="true">&#9993;&#65039;</span>
          saidrishtihospital@gmail.com
        </a>
      </div>
    </div>

    <!-- Main navbar -->
    <nav class="relative bg-white">
      <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4">

        <!-- Logo (left) -->
        <div class="flex lg:flex-1">
          <a href="#">
            <!-- Replace logo.png with your company logo -->
            <img src="./assets/sai-drishti-logo.png" alt="Company Logo" class="h-12 w-auto max-w-[180px] object-contain">
          </a>
        </div>

        <!-- Mobile menu button -->
        <button id="menuBtn" type="button" class="rounded-md p-2 text-brand focus:outline-none focus:ring-2 focus:ring-brand lg:hidden" aria-label="Toggle menu" aria-expanded="false" aria-controls="menu">
          <span class="text-3xl leading-none" aria-hidden="true">&#9776;</span>
        </button>

        <!-- Navigation (center) -->
        <ul id="menu" class="absolute left-0 top-full hidden max-h-[70vh] w-full flex-col overflow-y-auto border-t bg-white px-4 py-3 text-sm font-medium shadow-lg lg:static lg:flex lg:max-h-none lg:w-auto lg:flex-row lg:items-center lg:overflow-visible lg:border-0 lg:p-0 lg:shadow-none">
          <li><a href="./index.php" class="block whitespace-nowrap px-2 py-3 hover:text-brand xl:px-3">Home</a></li>
          <li><a href="./ourteam.php" class="block whitespace-nowrap px-2 py-3 hover:text-brand xl:px-3">Our Team</a></li>

          <!-- Services dropdown -->
          <li class="group relative">
            <button id="serviceBtn" type="button" class="flex w-full items-center justify-between gap-1 px-2 py-3 hover:text-brand lg:w-auto xl:px-3" aria-expanded="false" aria-controls="services">
              Services
              <span class="text-xs" aria-hidden="true">&#9662;</span>
            </button>
            <ul id="services" class="hidden rounded-lg bg-gray-50 py-2 lg:invisible lg:absolute lg:left-1/2 lg:top-full lg:grid lg:w-96 lg:-translate-x-1/2 lg:grid-cols-2 lg:border-t-4 lg:border-brand lg:bg-white lg:p-3 lg:opacity-0 lg:shadow-xl lg:transition lg:group-focus-within:visible lg:group-focus-within:opacity-100 lg:group-hover:visible lg:group-hover:opacity-100">
              <li><a href="./cataract.php" class="block rounded px-4 py-2 hover:bg-brand hover:text-white">Cataract</a></li>
              <li><a href="./keratoconus.php" class="block rounded px-4 py-2 hover:bg-brand hover:text-white">Keratoconus</a></li>
              <li><a href="./diabetic.php" class="block rounded px-4 py-2 hover:bg-brand hover:text-white">Diabetic Retinopathy</a></li>
              <li><a href="./implantableCollamerLens.php" class="block rounded px-4 py-2 hover:bg-brand hover:text-white">ICL</a></li>
              <li><a href="./retina.php" class="block rounded px-4 py-2 hover:bg-brand hover:text-white">Retina</a></li>
              <li><a href="./squint.php" class="block rounded px-4 py-2 hover:bg-brand hover:text-white">Squint</a></li>
              <li><a href="./lasik.php" class="block rounded px-4 py-2 hover:bg-brand hover:text-white">LASIK</a></li>
              <li><a href="./refractiveLensExchange.php" class="block rounded px-4 py-2 hover:bg-brand hover:text-white">REL</a></li>
              <li><a href="./glaucoma.php" class="block rounded px-4 py-2 hover:bg-brand hover:text-white">Glaucoma</a></li>
            </ul>
          </li>

          <li><a href="./lasikTech.php" class="block whitespace-nowrap px-2 py-3 hover:text-brand xl:px-3">LASIK Technology</a></li>
          <li><a href="./gallery.php" class="block whitespace-nowrap px-2 py-3 hover:text-brand xl:px-3">Gallery</a></li>
          <li><a href="./contactus.php" class="block whitespace-nowrap px-2 py-3 hover:text-brand xl:px-3">Contact Us</a></li>
        </ul>

        <!-- Empty right column keeps the menu centered -->
        <div class="hidden lg:block lg:flex-1"></div>
      </div>
    </nav>
  </header>

  <script>
    const menuBtn = document.getElementById('menuBtn');
    const menu = document.getElementById('menu');
    const serviceBtn = document.getElementById('serviceBtn');
    const services = document.getElementById('services');

    // Open / close the mobile menu
    menuBtn.addEventListener('click', () => {
      const isHidden = menu.classList.toggle('hidden');
      menu.classList.toggle('flex', !isHidden);
      menuBtn.setAttribute('aria-expanded', String(!isHidden));
    });

    // Open / close Services on mobile (desktop uses hover and keyboard focus)
    serviceBtn.addEventListener('click', () => {
      if (window.innerWidth >= 1024) {
        serviceBtn.focus();
        return;
      }
      const isHidden = services.classList.toggle('hidden');
      serviceBtn.setAttribute('aria-expanded', String(!isHidden));
    });
  </script>
</body>

</html>