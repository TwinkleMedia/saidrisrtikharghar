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
      <h1 class="mt-2 text-3xl font-light text-gray-900 sm:text-5xl lg:text-6xl">Cataract</h1>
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


  <!-- Cataract information section -->
<section id="cataract-info" class="bg-white py-12 font-['Poppins'] text-gray-700 sm:py-16">
  <div class="mx-auto max-w-6xl px-4">

    <!-- Introduction -->
    <div class="mx-auto max-w-4xl text-center">
      <h2 class="text-3xl font-bold text-[#178184] sm:text-4xl">Cataract</h2>
      <p class="mt-4 text-sm leading-7 sm:text-base sm:leading-8">The natural translucent lens of the eye becomes opaque, obstructing your ability to see properly. The lens, which is a transparent component in your eye, functions similarly to a camera lens. A cataract makes it difficult to see clearly, much like a cloudy camera lens dims everything.</p>
    </div>

    <!-- Diagram and symptoms -->
    <div class="mt-12 grid grid-cols-1 items-center gap-8 lg:grid-cols-2 lg:gap-14">
      <div class="rounded-3xl bg-[#178184]/10 p-3 sm:p-5">
        <img src="./assets/Cataract1.png" alt="Healthy eye compared with an eye with cataract" class="w-full rounded-2xl bg-white object-contain p-2 shadow-md">
      </div>

      <div>
        <h3 class="text-2xl font-bold text-[#178184] sm:text-4xl">Cataract Symptoms Include</h3>
        <ul class="mt-6 grid gap-3 text-sm sm:text-base">
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Vision blurriness</li>
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Light sensitivity or glare</li>
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Changes in eyeglass prescriptions on a regular basis</li>
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Poor night vision</li>
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Needing a stronger light to read</li>
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Double vision in one eye</li>
          <li class="flex gap-3 rounded-xl bg-gray-50 px-4 py-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Fading colours</li>
        </ul>
      </div>
    </div>

    <!-- Questions -->
    <div class="mt-12 grid grid-cols-1 gap-5 md:grid-cols-2">
      <div class="rounded-2xl border-t-4 border-[#178184] bg-white p-6 shadow-lg">
        <h3 class="text-xl font-semibold text-[#178184]">How can you know if you have a cataract?</h3>
        <p class="mt-3 text-sm leading-7">An ophthalmologist can identify the existence and size of a cataract during a full eye examination. Other disorders that might impair vision, such as glaucoma or abnormalities with the cornea, retina or optic nerve, can also be discovered.</p>
      </div>
      <div class="rounded-2xl border-t-4 border-[#178184] bg-white p-6 shadow-lg">
        <h3 class="text-xl font-semibold text-[#178184]">What is the best way to deal with a cataract?</h3>
        <p class="mt-3 text-sm leading-7">A cataract can only be corrected with surgery. Neither glasses nor medications will help.</p>
      </div>
    </div>
  </div>
</section>


  <!-- Cataract surgery section -->
  <section id="cataract-surgery" class="bg-gray-50 py-12 sm:py-16">
    <div class="mx-auto max-w-6xl px-4">
      <h2 class="mx-auto max-w-4xl text-center text-2xl font-bold text-[#178184] sm:text-4xl">When It Comes to Cataract Surgery, What Should You Expect?</h2>

      <div class="mt-10 grid grid-cols-1 items-start gap-8 lg:grid-cols-2 lg:gap-14">
        <div class="rounded-3xl bg-white p-3 shadow-lg sm:p-5">
          <img src="./assets/Cataract2.jpg" alt="Steps of cataract surgery" class="w-full rounded-2xl object-contain">
        </div>

        <div>
          <p class="text-sm leading-7 sm:text-base sm:leading-8">Cataract surgery is a tiny, microscopic, day-care procedure conducted under anaesthetic eye drops or local anaesthetic. An ultrasonic handpiece is used to remove the clouded lens, and a permanent prosthetic intraocular lens is placed. With the advancement of technology and improved intraocular lenses, it is now possible to eliminate the need for glasses for both distant and close vision.</p>
          <p class="mt-4 text-sm leading-7 sm:text-base sm:leading-8">After cataract surgery, you can resume practically all of your normal activities right away. Medication must be taken according to the directions.</p>

          <h3 class="mt-6 text-xl font-semibold text-[#178184]">Advantages include:</h3>
          <ul class="mt-4 space-y-2 text-sm sm:text-base">
          <li class="flex gap-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Micro incision resulting in faster healing and quicker recovery</li>
          <li class="flex gap-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Reduced surgical time</li>
          <li class="flex gap-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Sutureless</li>
          <li class="flex gap-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Painless surgery</li>
          <li class="flex gap-3"><span class="font-bold text-[#178184]" aria-hidden="true">&#10003;</span>Can resume all normal activities from the next day</li>
          </ul>
        </div>
      </div>

      <!-- IOL types -->
      <div class="mt-12 rounded-3xl bg-[#178184] p-6 sm:p-10">
        <h3 class="text-center text-xl font-semibold text-white sm:text-2xl">The Difference Between IOL Types (Intraocular Lenses)</h3>
        <p class="mt-3 text-center text-sm text-white">All of these are types of intraocular lenses:</p>
        <ul class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
        <li class="rounded-xl bg-white p-4 text-center text-sm font-semibold text-[#178184] shadow">Monofocal IOLs</li>
        <li class="rounded-xl bg-white p-4 text-center text-sm font-semibold text-[#178184] shadow">Multifocal IOLs</li>
        <li class="rounded-xl bg-white p-4 text-center text-sm font-semibold text-[#178184] shadow">Toric IOLs</li>
        <li class="rounded-xl bg-white p-4 text-center text-sm font-semibold text-[#178184] shadow">Accommodative IOLs</li>
        <li class="rounded-xl bg-white p-4 text-center text-sm font-semibold text-[#178184] shadow">Trifocal IOLs</li>
        <li class="rounded-xl bg-white p-4 text-center text-sm font-semibold text-[#178184] shadow">EDOF IOLs</li>
        </ul>
      </div>
    </div>
  </section>
<?php include "./footer.php"; ?>

</body>
</html>