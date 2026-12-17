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
      <h1 class="mt-2 text-3xl font-light text-gray-900 sm:text-5xl lg:text-6xl">LASIK </h1>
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


  <!-- LASIK information section -->
<section id="lasik-info" class="bg-white py-12 font-['Poppins'] text-gray-700 sm:py-16">
  <div class="mx-auto max-w-6xl px-4">

    <!-- What is LASIK -->
    <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-2 lg:gap-14">
      <div class="rounded-3xl bg-[#178184]/10 p-3 sm:p-5">
        <img src="./assets/LASIK1.jpg" alt="Laser vision correction" class="aspect-[4/3] w-full rounded-2xl object-cover shadow-md">
      </div>
      <div>
        <h2 class="text-3xl font-bold text-[#178184] sm:text-4xl">What Is LASIK?</h2>
        <p class="mt-4 text-sm leading-7 sm:text-base sm:leading-8">LASIK (Laser-Assisted in Situ Keratomileusis) is an optical, vision correction surgery that corrects a person’s eyesight using a particular ultraviolet laser called an excimer laser. The cornea, the transparent front “window” of the eye, is reshaped in this form of laser eye surgery so that light focuses exactly on the retina, the back region of the eye. LASIK is a vision correction treatment that reduces or eliminates the need for glasses or contact lenses for refractive abnormalities such as myopia (nearsightedness), hyperopia (farsightedness) and astigmatism.</p>
      </div>
    </div>

    <!-- Screening -->
    <div class="mt-14 rounded-3xl bg-[#178184] p-6 text-white sm:p-10">
      <h3 class="text-center text-2xl font-bold sm:text-3xl">The Goal of LASIK Screening Is to See If You Are a Good Candidate for the Procedure</h3>
      <div class="mt-8 grid grid-cols-1 items-center gap-8 lg:grid-cols-2 lg:gap-12">
        <div class="space-y-4 text-sm leading-7 sm:text-base sm:leading-8">
          <p>If you want to be able to see well without using glasses or contact lenses, LASIK is a fantastic alternative. Our team of skilled LASIK specialists and doctors will do a few basic eye tests to evaluate and establish your candidacy for LASIK. They’ll look at things like your eye prescription, corneal density and the general health of your eyes.</p>
          <p>What effect does cornea thickness have on LASIK candidacy? We will explore other safe and acceptable choices if it is decided that you are not eligible for LASIK. If the screening suggests that LASIK will be useful, the next step will be a full eye exam.</p>
          <p class="rounded-xl bg-white/15 p-4">You must wait three months after giving birth or breastfeeding to be deemed a candidate if you are pregnant or nursing.</p>
        </div>
        <img src="./assets/LASIK2.jpg" alt="Cornea before and after LASIK" class="w-full rounded-2xl shadow-lg">
      </div>
    </div>

    <!-- Exam and cost -->
    <div class="mt-10 grid grid-cols-1 gap-5 md:grid-cols-2">
      <div class="rounded-2xl border-t-4 border-[#178184] bg-white p-6 shadow-lg">
        <h3 class="text-xl font-semibold text-[#178184]">Comprehensive LASIK Eye Exam</h3>
        <p class="mt-3 text-sm leading-7 sm:text-base sm:leading-8">Once you’ve decided to move forward, one of our specialists will conduct an advanced ocular evaluation, which will involve in-depth corneal measures to generate a full vision profile. A tailored vision therapy plan is created for you after careful calculations.</p>
      </div>
      <div class="rounded-2xl border-t-4 border-[#178184] bg-white p-6 shadow-lg">
        <h3 class="text-xl font-semibold text-[#178184]">How Much Does a LASIK Surgery Cost?</h3>
        <p class="mt-3 text-sm leadin;5.'2r.'2r+./g-7 sm:text-base sm:leading-8">Our LASIK eye surgery services at Sai Drishti Eye Hospital are reasonably priced. Our pricing is comparable to that of other LASIK facilities in Mumbai, but what sets us apart from the competition is our decades of research, skilled surgeons and team, and use of the most sophisticated LASIK equipment.</p>
      </div>
    </div>
  </div>
</section>


<!-- LASIK procedure section -->
<section id="lasik-procedure" class="bg-gray-50 py-12 font-['Poppins'] text-gray-700 sm:py-16">
  <div class="mx-auto max-w-6xl px-4">

    <!-- Procedure -->
    <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-2 lg:gap-14">
      <div>
        <h2 class="text-3xl font-bold text-[#178184] sm:text-4xl">LASIK Procedure</h2>
        <p class="mt-4 text-sm leading-7 sm:text-base sm:leading-8">You will be asked to attend dressed comfortably and with someone to transport you home on the day of the treatment. After the treatment, you will be instructed to relax for a few hours so that your eye(s) can begin the healing process appropriately.</p>
        <p class="mt-4 rounded-xl border-l-4 border-[#178184] bg-white p-4 text-sm font-semibold text-[#178184] sm:text-base">Within minutes, you’ll have complete visual independence.</p>
        <p class="mt-4 text-sm leading-7 sm:text-base sm:leading-8">The LASIK procedure at Sai Drishti Eye Hospital takes less than 10 minutes, and the majority of our patients have instant results. Patients are usually able to resume normal activities the next day.</p>
      </div>
      <div class="rounded-3xl bg-white p-3 shadow-lg sm:p-5">
        <img src="./assets/LASIK3.png" alt="Laser eye surgery procedure in five steps" class="w-full rounded-2xl object-contain">
      </div>
    </div>

    <!-- Can change your life -->
    <div class="mt-14 rounded-3xl bg-[#178184] p-6 text-white sm:p-10">
      <h3 class="text-center text-2xl font-bold sm:text-3xl">LASIK Can Change Your Life!</h3>
      <div class="mt-5 space-y-4 text-sm leading-7 sm:text-base sm:leading-8">
        <p>For each patient, having LASIK implies something different. For some people, this means being free of the inconvenience of managing contacts and glasses, especially because many activities, such as swimming, are incompatible with either.</p>
        <p>For other patients with high levels of astigmatism who must purchase pricey contacts on a regular basis, this represents a significant lifetime financial saving. For many others, it’s simply a means of assisting them in looking and seeing their finest.</p>
        <p>Let us assist you in enjoying something better, whatever LASIK means to you. Please contact us right away.</p>
      </div>
      <div class="mt-6 text-center">
        <a href="tel:+919323698968" class="inline-block rounded-full bg-white px-7 py-3 text-sm font-semibold text-[#178184] hover:bg-gray-100">Call to Book a Free Consultation</a>
      </div>
    </div>

    <!-- Well-known provider -->
    <div class="mx-auto mt-14 max-w-4xl text-center">
      <h3 class="text-2xl font-bold text-[#178184] sm:text-3xl">Sai Drishti Eye Hospital Is a Well-Known LASIK Provider</h3>
      <p class="mt-4 text-sm leading-7 sm:text-base sm:leading-8">We don’t cut shortcuts when it comes to your vision, and neither should you. We establish a level of quality that is rarely matched, from our experienced specialists to our cutting-edge lasers.</p>
    </div>
  </div>
</section>

<?php include "./footer.php"; ?>

</body>
</html>