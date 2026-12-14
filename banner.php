<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eye Care Banner</title>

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
<body class="font-poppins">

  <!-- Banner -->
  <section id="home" class="relative isolate flex min-h-[600px] items-center overflow-hidden bg-slate-900">
    <!-- Replace banner.jpg with your background image -->
    <img src="./assets/close-up-of-a-vibrant-blue-eye-with-long-eyelashes-on-a-soft-colorful-background-free-photo.jpeg" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover object-center">
    <div class="absolute inset-0 -z-10 bg-slate-900/75 md:bg-transparent md:bg-gradient-to-r md:from-slate-900/95 md:via-slate-900/75 md:to-transparent"></div>

    <div class="mx-auto w-full max-w-7xl px-4 py-12 sm:py-16">
      <div class="max-w-2xl text-white">
        <h1 class="text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">Freedom From Glasses with No-Touch Lasik</h1>
        <p class="mt-5 text-sm leading-relaxed text-gray-200 sm:text-base">Painless 10-minute procedure using German Schwind AMARIS 500 technology. No blade, no flap, no fear. Walk in with glasses — walk out seeing clearly.</p>

        <ul class="mt-6 space-y-3 text-sm sm:text-base">
          <li class="flex items-start gap-3">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand text-sm" aria-hidden="true">&#10003;</span>
            <span>SmartSurfACE &amp; TransPRK — truly blade-free &amp; touch-free</span>
          </li>
          <li class="flex items-start gap-3">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand text-sm" aria-hidden="true">&#10003;</span>
            <span>500+ successful Lasik surgeries by Dr. Rajpal Usnale</span>
          </li>
          <li class="flex items-start gap-3">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand text-sm" aria-hidden="true">&#10003;</span>
            <span>Free eligibility check — know if you qualify in minutes</span>
          </li>
          <li class="flex items-start gap-3">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand text-sm" aria-hidden="true">&#10003;</span>
            <span>Right next to Sanpada Railway Station, Navi Mumbai</span>
          </li>
        </ul>

        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
          <a href="tel:+919323698968" class="rounded-full bg-brand px-6 py-3 text-center font-semibold hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-white">&#10003; Book Appointment — Free</a>
          <a href="tel:+919323698968" class="rounded-full border-2 border-white px-6 py-3 text-center font-semibold hover:bg-white hover:text-brand focus:outline-none focus:ring-2 focus:ring-white">&#128222; Call: +91 93236 98968</a>
        </div>
      </div>
    </div>
  </section>


  
</body>
</html>