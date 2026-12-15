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
      <h1 class="mt-2 text-3xl font-light text-gray-900 sm:text-5xl lg:text-6xl">Diabetic Retinopathy</h1>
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

  <!-- Diabetic Retinopathy section -->
<section id="diabetic-retinopathy-info" class="bg-white py-12 font-['Poppins'] text-gray-700 sm:py-16">
  <div class="mx-auto max-w-6xl px-4">

    <!-- Introduction and symptoms -->
    <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-2 lg:gap-14">
      <img src="./assets/Diabetic1.jpg" alt="Retina affected by diabetic retinopathy" class="mx-auto w-full max-w-md object-contain">

      <div>
        <h2 class="text-3xl font-bold text-[#178184] sm:text-4xl">Diabetic Retinopathy</h2>
        <p class="mt-4 text-sm leading-7 sm:text-base sm:leading-8">Diabetic retinopathy is one of the leading causes of blindness in the world. It damages the blood vessels of the retina (the eye’s innermost layer), resulting in retinal damage and visual impairment.</p>

        <h3 class="mt-6 text-2xl font-bold text-[#178184]">Symptoms</h3>
        <ul class="mt-4 grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Blurred vision</li>
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Halos</li>
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Glare</li>
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Floaters</li>
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Sudden loss of vision</li>
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Headache</li>
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Blind spots in visual field</li>
        </ul>
      </div>
    </div>

    <!-- Diagnosis -->
    <div class="mt-12 rounded-3xl bg-[#178184] p-6 text-white sm:p-10">
      <h3 class="text-2xl font-semibold">How Is Diabetic Retinopathy Diagnosed?</h3>
      <p class="mt-3 text-sm leading-7 sm:text-base sm:leading-8">A complete eye examination is required for the detection of diabetic retinopathy. The retina of the eye is examined by doing a fundoscopy after dilating the pupils. If diabetic retinopathy is detected, further OCT and FFA are done to confirm the diagnosis and see the extent of the disease.</p>
    </div>

    <!-- Treatment and surgery -->
    <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2">
      <div class="rounded-2xl border-t-4 border-[#178184] bg-white p-6 shadow-lg">
        <h3 class="text-xl font-semibold text-[#178184]">Treatment</h3>
        <ul class="mt-4 space-y-2 text-sm sm:text-base">
          <li class="flex gap-3"><span class="text-[#178184]" aria-hidden="true">&#9679;</span>Green Laser</li>
          <li class="flex gap-3"><span class="text-[#178184]" aria-hidden="true">&#9679;</span>Anti-VEGF Injection</li>
        </ul>
      </div>
      <div class="rounded-2xl border-t-4 border-[#178184] bg-white p-6 shadow-lg">
        <h3 class="text-xl font-semibold text-[#178184]">Surgery</h3>
        <ul class="mt-4 space-y-2 text-sm sm:text-base">
          <li class="flex gap-3"><span class="text-[#178184]" aria-hidden="true">&#9679;</span>23/25G Sutureless Vitrectomy</li>
        </ul>
      </div>
    </div>

    <!-- Diagram -->
    <img src="./assets/Diabetic2.jpg" alt="Normal eye compared with an eye with diabetic retinopathy" class="mx-auto mt-12 w-full max-w-2xl object-contain">
  </div>
</section>




<?php include "./footer.php"; ?>

</body>
</html>