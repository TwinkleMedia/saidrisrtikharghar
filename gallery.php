<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lasik Technology | Sai Drishti</title>

  <!-- Poppins font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { poppins: ['Poppins', 'sans-serif'] },
          colors: { brand: '#178184' }
        }
      }
    }
  </script>
</head>
<body class="overflow-x-clip bg-white font-poppins text-gray-700">

<?php include "./navbar.php"; ?>

  <!-- Lasik Technology hero -->
  <section id="lasik-technology" class="relative isolate flex min-h-[220px] items-center overflow-hidden bg-gray-100 sm:min-h-[280px] lg:min-h-[346px]">
    <!-- Background image -->
    <img src="./assets/gallery.png" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover object-center">

    <!-- Soft white fade so the text stays readable -->
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-white/95 via-white/70 to-white/20 md:via-white/30 md:to-transparent"></div>

    <div class="mx-auto w-full max-w-6xl px-4 py-10">
      <a href="index.php" class="text-sm font-medium uppercase text-[#178184] hover:underline sm:text-base">Home</a>
      <h1 class="mt-2 text-3xl font-light text-gray-900 sm:text-5xl lg:text-6xl">Gallery</h1>
      <span class="mt-5 block h-0.5 w-16 bg-[#178184]" aria-hidden="true"></span>
    </div>
  </section>



  <section id="gallery" class="py-12 sm:py-16">
    <div class="mx-auto max-w-6xl px-4">
      <div class="text-center">
        <span class="inline-block rounded-full bg-[#178184] px-4 py-1.5 text-sm font-semibold text-white">Gallery</span>
        <h1 class="mt-3 text-3xl font-bold text-[#178184] sm:text-4xl">A Look Inside Sai Drishti</h1>
      </div>

      <!-- Mobile: carousel. Tablet and up: grid -->
      <div id="galleryTrack" class="mt-10 flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:grid sm:auto-rows-[220px] sm:grid-flow-dense sm:grid-cols-2 sm:overflow-visible lg:grid-cols-4">
        <figure class="group h-72 w-[85%] shrink-0 snap-center overflow-hidden rounded-2xl bg-gray-200 shadow-md sm:h-auto sm:w-auto lg:col-span-2 lg:row-span-2">
          <img src="./assets/g1.webp" alt="Sai Drishti Eye Hospital photo 1" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
        </figure>
        <figure class="group h-72 w-[85%] shrink-0 snap-center overflow-hidden rounded-2xl bg-gray-200 shadow-md sm:h-auto sm:w-auto">
          <img src="./assets/g2.webp" alt="Sai Drishti Eye Hospital photo 2" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
        </figure>
        <figure class="group h-72 w-[85%] shrink-0 snap-center overflow-hidden rounded-2xl bg-gray-200 shadow-md sm:h-auto sm:w-auto">
          <img src="./assets/g3.webp" alt="Sai Drishti Eye Hospital photo 3" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
        </figure>
        <figure class="group h-72 w-[85%] shrink-0 snap-center overflow-hidden rounded-2xl bg-gray-200 shadow-md sm:h-auto sm:w-auto">
          <img src="./assets/g4.webp" alt="Sai Drishti Eye Hospital photo 4" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
        </figure>
        <figure class="group h-72 w-[85%] shrink-0 snap-center overflow-hidden rounded-2xl bg-gray-200 shadow-md sm:h-auto sm:w-auto">
          <img src="./assets/g5.webp" alt="Sai Drishti Eye Hospital photo 5" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
        </figure>
        <figure class="group h-72 w-[85%] shrink-0 snap-center overflow-hidden rounded-2xl bg-gray-200 shadow-md sm:h-auto sm:w-auto lg:col-span-2 lg:row-span-2">
          <img src="./assets/a4.webp" alt="Sai Drishti Eye Hospital photo 6" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
        </figure>
        <figure class="group h-72 w-[85%] shrink-0 snap-center overflow-hidden rounded-2xl bg-gray-200 shadow-md sm:h-auto sm:w-auto">
          <img src="./assets/a1.webp" alt="Sai Drishti Eye Hospital photo 7" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
        </figure>
        <figure class="group h-72 w-[85%] shrink-0 snap-center overflow-hidden rounded-2xl bg-gray-200 shadow-md sm:h-auto sm:w-auto">
          <img src="./assets/a2.webp" alt="Sai Drishti Eye Hospital photo 8" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
        </figure>
      </div>

      <!-- Carousel arrows (mobile only) -->
      <div class="mt-4 flex justify-center gap-3 sm:hidden">
        <button type="button" data-slide="-1" aria-label="Previous photo" class="h-11 w-11 rounded-full border border-[#178184] text-2xl text-[#178184] active:bg-[#178184] active:text-white">‹</button>
        <button type="button" data-slide="1" aria-label="Next photo" class="h-11 w-11 rounded-full border border-[#178184] text-2xl text-[#178184] active:bg-[#178184] active:text-white">›</button>
      </div>
    </div>
  </section>

<?php include "./footer.php"; ?>

  <script>
    document.querySelectorAll('#gallery [data-slide]').forEach((button) => {
      button.addEventListener('click', () => {
        const track = document.getElementById('galleryTrack');
        const step = track.firstElementChild.offsetWidth + 16;
        track.scrollBy({ left: step * Number(button.dataset.slide), behavior: 'smooth' });
      });
    });
  </script>


<?php include "./footer.php"; ?>

</body>
</html>