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

  <!-- Cataract hero -->
  <section id="cataract" class="relative isolate flex min-h-[280px] items-center overflow-hidden bg-gray-100 sm:min-h-[340px] lg:min-h-[400px]">
    <!-- Background image -->
    <img src="./assets/cataract.png" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover object-center">

    <!-- Soft white fade so the text stays readable -->
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-white/95 via-white/75 to-white/30 md:via-white/40 md:to-transparent"></div>

    <div class="mx-auto w-full max-w-6xl px-4 py-8 sm:py-10">
      <a href="index.php" class="text-sm font-medium uppercase text-[#178184] hover:underline sm:text-base">Home</a>
      <h1 class="mt-2 text-3xl font-light text-gray-900 sm:text-5xl lg:text-6xl">Retina</h1>
      <span class="mt-4 block h-0.5 w-16 bg-[#178184]" aria-hidden="true"></span>

      <!-- Buttons -->
      <div class="mt-5 flex flex-wrap items-center gap-2 sm:mt-7 sm:gap-3">
        <a href="tel:+919323698968" class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold text-white shadow-md transition hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-offset-2 sm:gap-2 sm:px-7 sm:py-3.5 sm:text-sm sm:font-bold bg-[#f5a623] uppercase focus:ring-[#f5a623]">
          <span aria-hidden="true">&#128222;</span>
          <span class="sm:hidden">Book Free Consult</span>
          <span class="hidden sm:inline">Call &amp; Book Free Consultation</span>
        </a>
        <a href="https://wa.me/919323698968?text=Hello%2C%20I%20would%20like%20to%20book%20a%20cataract%20consultation." target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold text-white shadow-md transition hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-offset-2 sm:gap-2 sm:px-7 sm:py-3.5 sm:text-sm sm:font-bold bg-[#1e50b5] focus:ring-[#1e50b5]">
          <span aria-hidden="true">&#128172;</span>
          WhatsApp Us
        </a>
      </div>
    </div>
  </section>

  <!-- Retina section -->
<section id="retina-info" class="bg-white py-12 font-['Poppins'] text-gray-700 sm:py-16">
  <div class="mx-auto max-w-6xl px-4">

    <!-- Introduction -->
    <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-2 lg:gap-14">
      <div>
        <h2 class="text-3xl font-bold text-[#178184] sm:text-4xl">Retina</h2>
        <p class="mt-4 text-sm leading-7 sm:text-base sm:leading-8">Our team of eye care professionals at Sai Drishti provides treatment for a variety of retinal diseases that might impair your vision. Whether you have a tear, a retinal detachment or a degenerative illness, our staff can help you avoid additional vision loss and improve your overall visual quality. Our retina specialists in Navi Mumbai would like to discuss the many forms of retinal damage that a person may encounter, as well as some potential solutions for retina repair and therapy.</p>
      </div>
      <div class="rounded-3xl bg-[#178184]/10 p-3 sm:p-5">
        <img src="./assets/Retina1.png" alt="Diagram of the eye showing the retina" class="w-full rounded-2xl bg-white object-contain p-2 shadow-md">
      </div>
    </div>

    <!-- Damage types -->
    <div class="mt-12">
      <h3 class="text-center text-2xl font-bold text-[#178184] sm:text-3xl">Retinal Damage Types</h3>
      <p class="mx-auto mt-3 max-w-3xl text-center text-sm leading-7 sm:text-base">There are several types of retinal injury. However, some of the most prevalent are associated with the following conditions:</p>
      <ul class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
        <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-4 text-sm font-medium sm:text-base"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Retinal Tears and Detachment</li>
        <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-4 text-sm font-medium sm:text-base"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Macular Holes</li>
        <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-4 text-sm font-medium sm:text-base"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Age-Related Macular Degeneration (AMD)</li>
        <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-4 text-sm font-medium sm:text-base"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Vitreous Detachment</li>
      </ul>
    </div>

    <!-- Is repair possible -->
    <div class="mt-12 rounded-3xl bg-[#178184] p-6 text-white sm:p-10">
      <h3 class="text-2xl font-semibold">Is Retinal Repair a Real Possibility?</h3>
      <p class="mt-3 text-sm leading-7 sm:text-base sm:leading-8">Yes, an eye doctor can heal a damaged retina in many circumstances. While a patient’s eyesight may not be totally restored, retinal restoration can help to prevent additional vision loss and stabilize vision.</p>
      <p class="mt-3 text-sm leading-7 sm:text-base sm:leading-8">It is critical that patients receive therapy for injured retinas as soon as possible. The sooner expert therapy can be started, the better the patient’s eyesight will be.</p>
    </div>

    <!-- Repair options -->
    <div class="mt-12">
      <h3 class="text-center text-2xl font-bold text-[#178184] sm:text-3xl">Retinal Repair Options</h3>
      <p class="mx-auto mt-3 max-w-3xl text-center text-sm leading-7 sm:text-base">There are several methods for repairing injured retinas. Among these alternatives are:</p>
      <ul class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-5">
        <li class="rounded-xl bg-white p-4 text-center text-sm font-semibold text-[#178184] shadow">Laser Photocoagulation</li>
        <li class="rounded-xl bg-white p-4 text-center text-sm font-semibold text-[#178184] shadow">Cryopexy</li>
        <li class="rounded-xl bg-white p-4 text-center text-sm font-semibold text-[#178184] shadow">Pneumatic Retinopexy</li>
        <li class="rounded-xl bg-white p-4 text-center text-sm font-semibold text-[#178184] shadow">Scleral Buckling</li>
        <li class="rounded-xl bg-white p-4 text-center text-sm font-semibold text-[#178184] shadow">Vitrectomy</li>
      </ul>
      <p class="mx-auto mt-6 max-w-3xl text-center text-sm leading-7 sm:text-base">The consultation at our office will establish the best treatment protocol for you and your needs.</p>
    </div>
  </div>
</section>





<?php include "./footer.php"; ?>

</body>
</html>