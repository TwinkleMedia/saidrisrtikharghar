<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Team | Sai Drishti</title>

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
<body class="bg-gray-50 font-poppins text-gray-700">

<?php include "./navbar.php"; ?>

  <main id="our-team" class="py-12 sm:py-16">
    <div class="mx-auto max-w-6xl px-4">

      <!-- Founder -->
      <section class="grid grid-cols-1 overflow-hidden rounded-3xl bg-white shadow-lg md:grid-cols-5">
        <img src="./assets/founder.webp" alt="Dr. Rajpal Usnale" class="h-96 w-full object-cover object-top md:col-span-2 md:h-full">
        <div class="p-6 sm:p-10 md:col-span-3">
          <span class="inline-block rounded-full bg-[#178184] px-4 py-1.5 text-sm font-semibold text-white">Founder</span>
          <h1 class="mt-3 text-3xl font-bold text-[#178184] sm:text-4xl">Dr. Rajpal Usnale</h1>
          <p class="mt-5 text-sm leading-7">Dr. Rajpal Usnale is the founder of Sai Drishti Advanced Centre for Perfect Vision. He started this hospital with the blessings of Dr. Prakash Kankaria, with the objective of providing 360-degree, world-class ophthalmic treatment to the patients of Navi Mumbai.</p>
          <p class="mt-3 text-sm leading-7">He completed his MBBS at Bharati Vidyapeeth Medical College, Pune University, and his DOMS at Terna Medical College, Navi Mumbai. He has 19 years of experience and has performed more than 35,000 cataract surgeries. He is a highly trained refractive surgeon, and with the latest addition of top-of-the-line LASIK, more than 500 LASIK surgeries have been done to give patients freedom from spectacles.</p>
        </div>
      </section>

      <!-- Panel of doctors -->
      <section class="mt-16">
        <div class="mx-auto max-w-3xl text-center">
          <h2 class="text-3xl font-bold text-[#178184] sm:text-4xl">Panel of Doctors</h2>
          <p class="mt-4 text-sm leading-7">Sai Drishti Eye Hospital has an excellent panel of doctors to treat various diseases. We have all the facilities to treat complicated cases, including glaucoma, diabetic retinopathy, oculoplasty, squint and paediatric ophthalmology.</p>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <article class="group overflow-hidden rounded-2xl bg-white text-center shadow-md transition hover:-translate-y-2 hover:shadow-xl">
          <div class="h-20 bg-gradient-to-br from-[#178184] to-[#2bb3b6]"></div>
          <img src="./assets/t1.jpg" alt="Dr. Siddhesh Bapat" class="relative mx-auto -mt-14 h-32 w-32 rounded-full border-4 border-white bg-gray-200 object-cover object-top shadow transition group-hover:scale-105">
          <div class="p-5">
            <h3 class="text-lg font-semibold text-gray-900">Dr. Siddhesh Bapat</h3>
            <p class="mt-2 text-sm font-medium text-[#178184]">Vitreo Retina Surgeon</p>
            <p class="mt-3 border-t border-gray-100 pt-3 text-xs leading-5 text-gray-500">M.S. OPTH, FVRS, FAICO (Retina)</p>
          </div>
        </article>
        <article class="group overflow-hidden rounded-2xl bg-white text-center shadow-md transition hover:-translate-y-2 hover:shadow-xl">
          <div class="h-20 bg-gradient-to-br from-[#178184] to-[#2bb3b6]"></div>
          <img src="./assets/t2.jpg" alt="Dr. Charmy Dedhiya" class="relative mx-auto -mt-14 h-32 w-32 rounded-full border-4 border-white bg-gray-200 object-cover object-top shadow transition group-hover:scale-105">
          <div class="p-5">
            <h3 class="text-lg font-semibold text-gray-900">Dr. Charmy Dedhiya</h3>
            <p class="mt-2 text-sm font-medium text-[#178184]">Fellowship in Cornea &amp; Refractive Surgery</p>
            <p class="mt-3 border-t border-gray-100 pt-3 text-xs leading-5 text-gray-500">MBBS, DNB, FICO</p>
          </div>
        </article>
        <article class="group overflow-hidden rounded-2xl bg-white text-center shadow-md transition hover:-translate-y-2 hover:shadow-xl">
          <div class="h-20 bg-gradient-to-br from-[#178184] to-[#2bb3b6]"></div>
          <img src="./assets/t3.jpg" alt="Dr. Nikita More" class="relative mx-auto -mt-14 h-32 w-32 rounded-full border-4 border-white bg-gray-200 object-cover object-top shadow transition group-hover:scale-105">
          <div class="p-5">
            <h3 class="text-lg font-semibold text-gray-900">Dr. Nikita More</h3>
            <p class="mt-2 text-sm font-medium text-[#178184]">General Ophthalmologist</p>
            <p class="mt-3 border-t border-gray-100 pt-3 text-xs leading-5 text-gray-500">M.S.</p>
          </div>
        </article>
        <article class="group overflow-hidden rounded-2xl bg-white text-center shadow-md transition hover:-translate-y-2 hover:shadow-xl">
          <div class="h-20 bg-gradient-to-br from-[#178184] to-[#2bb3b6]"></div>
          <img src="./assets/t4.jpg" alt="Dr. Devanshi Shah" class="relative mx-auto -mt-14 h-32 w-32 rounded-full border-4 border-white bg-gray-200 object-cover object-top shadow transition group-hover:scale-105">
          <div class="p-5">
            <h3 class="text-lg font-semibold text-gray-900">Dr. Devanshi Shah</h3>
            <p class="mt-2 text-sm font-medium text-[#178184]">Consultant Ophthalmologist, Eye Plastic Surgeon &amp; Aesthetics</p>
            <p class="mt-3 border-t border-gray-100 pt-3 text-xs leading-5 text-gray-500">M.S. (Gold Medalist), D.N.B., F.N.E.R.F., F.R.C.S. (Glasgow, U.K.)</p>
          </div>
        </article>
        <article class="group overflow-hidden rounded-2xl bg-white text-center shadow-md transition hover:-translate-y-2 hover:shadow-xl">
          <div class="h-20 bg-gradient-to-br from-[#178184] to-[#2bb3b6]"></div>
          <img src="./assets/t5.jpg" alt="Dr. Harish Pathak" class="relative mx-auto -mt-14 h-32 w-32 rounded-full border-4 border-white bg-gray-200 object-cover object-top shadow transition group-hover:scale-105">
          <div class="p-5">
            <h3 class="text-lg font-semibold text-gray-900">Dr. Harish Pathak</h3>
            <p class="mt-2 text-sm font-medium text-[#178184]">Oculoplasty, Orbit &amp; Squint Specialist</p>
            <p class="mt-3 border-t border-gray-100 pt-3 text-xs leading-5 text-gray-500">M.D. AIIMS, DNB, FRCS, FICO (UK)</p>
          </div>
        </article>
        <article class="group overflow-hidden rounded-2xl bg-white text-center shadow-md transition hover:-translate-y-2 hover:shadow-xl">
          <div class="h-20 bg-gradient-to-br from-[#178184] to-[#2bb3b6]"></div>
          <img src="./assets" alt="Dr. Seema Pallawkar" class="relative mx-auto -mt-14 h-32 w-32 rounded-full border-4 border-white bg-gray-200 object-cover object-top shadow transition group-hover:scale-105">
          <div class="p-5">
            <h3 class="text-lg font-semibold text-gray-900">Dr. Seema Pallawkar</h3>
            <p class="mt-2 text-sm font-medium text-[#178184]">Fellowship in Paediatric Ophthalmology &amp; Strabismology</p>
            <p class="mt-3 border-t border-gray-100 pt-3 text-xs leading-5 text-gray-500">MBBS, DNB, FICO (UK)</p>
          </div>
        </article>
        <article class="group overflow-hidden rounded-2xl bg-white text-center shadow-md transition hover:-translate-y-2 hover:shadow-xl">
          <div class="h-20 bg-gradient-to-br from-[#178184] to-[#2bb3b6]"></div>
          <img src="./assets/t8.jpg" alt="Dr. Hemvati Potdar" class="relative mx-auto -mt-14 h-32 w-32 rounded-full border-4 border-white bg-gray-200 object-cover object-top shadow transition group-hover:scale-105">
          <div class="p-5">
            <h3 class="text-lg font-semibold text-gray-900">Dr. Hemvati Potdar</h3>
            <p class="mt-2 text-sm font-medium text-[#178184]">General Ophthalmologist</p>
            <p class="mt-3 border-t border-gray-100 pt-3 text-xs leading-5 text-gray-500">M.S.</p>
          </div>
        </article>
        <article class="group overflow-hidden rounded-2xl bg-white text-center shadow-md transition hover:-translate-y-2 hover:shadow-xl">
          <div class="h-20 bg-gradient-to-br from-[#178184] to-[#2bb3b6]"></div>
          <img src="./assets/t9.png" alt="Dr. Karishma Bhate-Chavan" class="relative mx-auto -mt-14 h-32 w-32 rounded-full border-4 border-white bg-gray-200 object-cover object-top shadow transition group-hover:scale-105">
          <div class="p-5">
            <h3 class="text-lg font-semibold text-gray-900">Dr. Karishma Bhate-Chavan</h3>
            <p class="mt-2 text-sm font-medium text-[#178184]">Glaucoma Surgeon</p>
            <p class="mt-3 border-t border-gray-100 pt-3 text-xs leading-5 text-gray-500">DNB (Ophthal), FLEH (Glaucoma)</p>
          </div>
        </article>
        </div>
      </section>
    </div>
  </main>

<?php include "./footer.php"; ?>

</body>
</html>