<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sai Drishti</title>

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
<body class="overflow-x-clip bg-gray-50 font-poppins text-gray-700">

<?php include "./navbar.php"; ?>
<?php include "./banner.php"; ?>

  <section id="about" class="py-12 sm:py-16 lg:py-24">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 lg:grid-cols-2 lg:gap-14">

      <!-- Left: photo collage (replace about-1.jpg to about-4.jpg) -->
      <div class="mx-auto grid w-full max-w-xl grid-cols-2 gap-3 sm:gap-5">
        <div class="flex flex-col items-end gap-3 pt-8 sm:gap-5">
          <img src="./assets/a2.webp" alt="Hospital reception" class="aspect-square rounded-xl object-cover shadow-md w-[70%]">
          <img src="./assets/a1.webp" alt="Sai Drishti hospital team" class="aspect-square rounded-xl object-cover shadow-md w-full">
        </div>
        <div class="flex flex-col items-start gap-3 sm:gap-5">
          <img src="./assets/a3.webp" alt="Eye specialist in the consultation room" class="aspect-square rounded-xl object-cover shadow-md w-full">
          <img src="./assets/a4.webp" alt="Patient having an eye examination" class="aspect-square rounded-xl object-cover shadow-md w-[70%]">
        </div>
      </div>

      <!-- Right: content -->
      <div>
        <p class="text-2xl font-bold uppercase text-gray-900 sm:text-3xl">Sai Drishti</p>
        <h2 class="mt-2 text-3xl font-bold leading-tight text-brand sm:text-4xl">About Sai Drishti Eye Hospital</h2>
        <p class="mt-5 text-sm font-semibold text-gray-900 sm:text-base">Sai Drishti Advance Center for Perfect Vision</p>
        <p class="mt-2 text-sm leading-7 sm:text-base sm:leading-8">A multi-specialty daycare, full-fledged ophthalmic hospital with the most advanced, top-of-the-line equipment and highly experienced doctors to treat any eye disease with world-class treatment. The hospital has 3 beds to take care of postoperative patients, and it is the most sophisticated daycare center for your ophthalmic care needs.</p>

        <h3 class="mt-6 font-semibold text-brand">Our Vision</h3>
        <p class="mt-2 text-sm leading-7 sm:text-base sm:leading-8">To make Sai Drishti the center of excellence in delivering advanced eye care, and to become the leading center in preserving and restoring vision.</p>

        <ul class="mt-6 grid gap-2 text-sm font-medium text-gray-900 sm:grid-cols-2">
          <li class="flex items-start gap-3">
            <span class="font-bold text-brand" aria-hidden="true">&#10003;</span>
            <span>Advanced, top-of-the-line equipment</span>
          </li>
          <li class="flex items-start gap-3">
            <span class="font-bold text-brand" aria-hidden="true">&#10003;</span>
            <span>Highly experienced doctors</span>
          </li>
          <li class="flex items-start gap-3">
            <span class="font-bold text-brand" aria-hidden="true">&#10003;</span>
            <span>Multi-specialty daycare eye hospital</span>
          </li>
          <li class="flex items-start gap-3">
            <span class="font-bold text-brand" aria-hidden="true">&#10003;</span>
            <span>3 beds for postoperative patients</span>
          </li>
        </ul>

        <a href="#contact" class="mt-8 inline-block rounded-full bg-brand px-7 py-3 font-semibold text-white hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2">Contact Us</a>
      </div>
    </div>
  </section>


<!-- Founder section -->
<section id="founder" class="bg-white py-12 font-['Poppins'] sm:py-16 lg:py-20">
  <div class="mx-auto grid max-w-6xl items-center grid-cols-1 gap-12 px-4 lg:grid-cols-5">

    <!-- Left: photo and name card -->
    <div class="mx-auto w-full max-w-md lg:col-span-2">
      <img src="./assets/founder.webp" alt="Dr. Rajpal Usnale" class="aspect-[4/5] w-full rounded-xl bg-gray-200 object-cover object-top">
      <div class="relative mx-5 -mt-10 rounded-lg bg-[#178184] p-4 text-center text-white shadow-lg">
        <p class="text-lg">Dr. Rajpal Usnale - Founder</p>
        <p class="mt-1 text-sm font-semibold">MBBS, DOMS | Refractive Surgeon</p>
        <a href="#" class="mt-3 inline-block rounded-full bg-white px-5 py-1.5 text-sm font-semibold text-[#178184] hover:bg-gray-100">View Profile</a>
      </div>
    </div>

    <!-- Right: content -->
    <div class="lg:col-span-3">
      <span class="inline-block rounded-full bg-[#178184] px-4 py-1.5 text-sm font-semibold text-white">Our Founder</span>
      <h2 class="mt-3 text-3xl font-bold text-[#178184] sm:text-4xl">Dr. Rajpal Usnale</h2>

      <div class="mt-5 space-y-4 text-sm leading-7 text-gray-700 sm:text-base sm:leading-8">
        <p>Dr. Rajpal Usnale is the founder of Sai Drishti Advanced Centre for Perfect Vision. He started this hospital with the blessings of Dr. Prakash Kankaria, with the objective of providing 360-degree, world-class ophthalmic treatment to the patients of Navi Mumbai.</p>
        <p>He completed his MBBS at Bharati Vidyapeeth Medical College, Pune University, and his DOMS at Terna Medical College, Navi Mumbai.</p>
        <p>With 19 years of experience, Dr. Usnale has performed more than 35,000 cataract surgeries. He is a highly trained refractive surgeon, and with the latest addition of top-of-the-line LASIK, more than 500 LASIK surgeries have been done to give patients freedom from wearing spectacles.</p>
      </div>

      <div class="mt-7 grid grid-cols-3 gap-3 sm:gap-4">
          <div class="rounded-xl border border-[#178184] p-3 text-center sm:p-4">
            <p class="text-base font-bold text-[#178184] sm:text-2xl">19</p>
            <p class="mt-1 text-xs text-gray-600 sm:text-sm">Years of experience</p>
          </div>
          <div class="rounded-xl border border-[#178184] p-3 text-center sm:p-4">
            <p class="text-base font-bold text-[#178184] sm:text-2xl">35,000+</p>
            <p class="mt-1 text-xs text-gray-600 sm:text-sm">Cataract surgeries</p>
          </div>
          <div class="rounded-xl border border-[#178184] p-3 text-center sm:p-4">
            <p class="text-base font-bold text-[#178184] sm:text-2xl">500+</p>
            <p class="mt-1 text-xs text-gray-600 sm:text-sm">LASIK surgeries</p>
          </div>
      </div>
    </div>
  </div>
</section>

<!-- Our Services section -->
<section id="services-section" class="bg-white py-12 font-['Poppins'] sm:py-16">
  <div class="mx-auto max-w-6xl px-4">
    <div class="text-center">
      <span class="inline-block rounded-full bg-[#178184] px-4 py-1.5 text-sm font-semibold text-white">Our Services</span>
      <h2 class="mt-3 text-3xl font-bold text-[#178184] sm:text-4xl">Eye Treatments at Sai Drishti</h2>
    </div>

    <div class="mt-16 grid gap-x-5 gap-y-16 sm:grid-cols-2 lg:grid-cols-3">
      <article class="relative flex flex-col rounded-2xl border border-[#178184] bg-white p-5 transition hover:-translate-y-1 hover:shadow-xl">
        <img src="./assets/s1.webp" alt="Cataract" class="-mt-10 h-20 w-20 rounded-full border-4 border-white bg-gray-100 object-cover">
        <span class="absolute right-5 top-6 text-lg font-semibold italic text-[#178184]" aria-hidden="true">01</span>
        <h3 class="mt-5 text-xl font-semibold text-[#178184]">Cataract</h3>
        <p class="mb-5 mt-3 text-sm leading-6 text-gray-700">Removal of the cloudy natural lens and replacement with a clear artificial lens.</p>
        <a href="https://saidrishtieye.care/cataract/" aria-label="Know more about Cataract" class="mt-auto self-start rounded-full bg-[#178184] px-5 py-2.5 text-sm font-semibold text-white hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[#178184] focus:ring-offset-2">Know More</a>
      </article>

      <article class="relative flex flex-col rounded-2xl border border-[#178184] bg-white p-5 transition hover:-translate-y-1 hover:shadow-xl">
        <img src="./assets/s2.webp" alt="Keratoconus" class="-mt-10 h-20 w-20 rounded-full border-4 border-white bg-gray-100 object-cover">
        <span class="absolute right-5 top-6 text-lg font-semibold italic text-[#178184]" aria-hidden="true">02</span>
        <h3 class="mt-5 text-xl font-semibold text-[#178184]">Keratoconus</h3>
        <p class="mb-5 mt-3 text-sm leading-6 text-gray-700">Care for a thinning, cone-shaped cornea, with monitoring and treatment options.</p>
        <a href="https://saidrishtieye.care/keratoconus/" aria-label="Know more about Keratoconus" class="mt-auto self-start rounded-full bg-[#178184] px-5 py-2.5 text-sm font-semibold text-white hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[#178184] focus:ring-offset-2">Know More</a>
      </article>

      <article class="relative flex flex-col rounded-2xl border border-[#178184] bg-white p-5 transition hover:-translate-y-1 hover:shadow-xl">
        <img src="./assets/s3.jpg" alt="Diabetic Retinopathy" class="-mt-10 h-20 w-20 rounded-full border-4 border-white bg-gray-100 object-cover">
        <span class="absolute right-5 top-6 text-lg font-semibold italic text-[#178184]" aria-hidden="true">03</span>
        <h3 class="mt-5 text-xl font-semibold text-[#178184]">Diabetic Retinopathy</h3>
        <p class="mb-5 mt-3 text-sm leading-6 text-gray-700">Screening and treatment for retinal damage caused by diabetes.</p>
        <a href="https://saidrishtieye.care/diabetic-retinopathy/" aria-label="Know more about Diabetic Retinopathy" class="mt-auto self-start rounded-full bg-[#178184] px-5 py-2.5 text-sm font-semibold text-white hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[#178184] focus:ring-offset-2">Know More</a>
      </article>

      <article class="relative flex flex-col rounded-2xl border border-[#178184] bg-white p-5 transition hover:-translate-y-1 hover:shadow-xl">
        <img src="./assets/s4.jpg" alt="ICL" class="-mt-10 h-20 w-20 rounded-full border-4 border-white bg-gray-100 object-cover">
        <span class="absolute right-5 top-6 text-lg font-semibold italic text-[#178184]" aria-hidden="true">04</span>
        <h3 class="mt-5 text-xl font-semibold text-[#178184]">ICL</h3>
        <p class="mb-5 mt-3 text-sm leading-6 text-gray-700">An implantable lens placed inside the eye to correct refractive errors.</p>
        <a href="https://saidrishtieye.care/implantable-collamer-lens/" aria-label="Know more about ICL" class="mt-auto self-start rounded-full bg-[#178184] px-5 py-2.5 text-sm font-semibold text-white hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[#178184] focus:ring-offset-2">Know More</a>
      </article>

      <article class="relative flex flex-col rounded-2xl border border-[#178184] bg-white p-5 transition hover:-translate-y-1 hover:shadow-xl">
        <img src="./assets/s5.jpg" alt="Retina" class="-mt-10 h-20 w-20 rounded-full border-4 border-white bg-gray-100 object-cover">
        <span class="absolute right-5 top-6 text-lg font-semibold italic text-[#178184]" aria-hidden="true">05</span>
        <h3 class="mt-5 text-xl font-semibold text-[#178184]">Retina</h3>
        <p class="mb-5 mt-3 text-sm leading-6 text-gray-700">Diagnosis and treatment of conditions affecting the retina.</p>
        <a href="https://saidrishtieye.care/retina/" aria-label="Know more about Retina" class="mt-auto self-start rounded-full bg-[#178184] px-5 py-2.5 text-sm font-semibold text-white hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[#178184] focus:ring-offset-2">Know More</a>
      </article>

      <article class="relative flex flex-col rounded-2xl border border-[#178184] bg-white p-5 transition hover:-translate-y-1 hover:shadow-xl">
        <img src="./assets/s6.jpg" alt="Squint" class="-mt-10 h-20 w-20 rounded-full border-4 border-white bg-gray-100 object-cover">
        <span class="absolute right-5 top-6 text-lg font-semibold italic text-[#178184]" aria-hidden="true">06</span>
        <h3 class="mt-5 text-xl font-semibold text-[#178184]">Squint</h3>
        <p class="mb-5 mt-3 text-sm leading-6 text-gray-700">Evaluation and treatment for misaligned eyes in children and adults.</p>
        <a href="https://saidrishtieye.care/squint/" aria-label="Know more about Squint" class="mt-auto self-start rounded-full bg-[#178184] px-5 py-2.5 text-sm font-semibold text-white hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[#178184] focus:ring-offset-2">Know More</a>
      </article>

      <article class="relative flex flex-col rounded-2xl border border-[#178184] bg-white p-5 transition hover:-translate-y-1 hover:shadow-xl">
        <img src="./assets/s7.jpg" alt="LASIK" class="-mt-10 h-20 w-20 rounded-full border-4 border-white bg-gray-100 object-cover">
        <span class="absolute right-5 top-6 text-lg font-semibold italic text-[#178184]" aria-hidden="true">07</span>
        <h3 class="mt-5 text-xl font-semibold text-[#178184]">LASIK</h3>
        <p class="mb-5 mt-3 text-sm leading-6 text-gray-700">Laser vision correction to reduce dependence on glasses or contact lenses.</p>
        <a href="https://saidrishtieye.care/lasik/" aria-label="Know more about LASIK" class="mt-auto self-start rounded-full bg-[#178184] px-5 py-2.5 text-sm font-semibold text-white hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[#178184] focus:ring-offset-2">Know More</a>
      </article>

      <article class="relative flex flex-col rounded-2xl border border-[#178184] bg-white p-5 transition hover:-translate-y-1 hover:shadow-xl">
        <img src="./assets/s8.jpg" alt="REL" class="-mt-10 h-20 w-20 rounded-full border-4 border-white bg-gray-100 object-cover">
        <span class="absolute right-5 top-6 text-lg font-semibold italic text-[#178184]" aria-hidden="true">08</span>
        <h3 class="mt-5 text-xl font-semibold text-[#178184]">REL</h3>
        <p class="mb-5 mt-3 text-sm leading-6 text-gray-700">Refractive lens exchange replaces the natural lens to correct vision.</p>
        <a href="https://saidrishtieye.care/refractive-lens-exchange/" aria-label="Know more about REL" class="mt-auto self-start rounded-full bg-[#178184] px-5 py-2.5 text-sm font-semibold text-white hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[#178184] focus:ring-offset-2">Know More</a>
      </article>

      <article class="relative flex flex-col rounded-2xl border border-[#178184] bg-white p-5 transition hover:-translate-y-1 hover:shadow-xl">
        <img src="./assets/s9.webp" alt="Glaucoma" class="-mt-10 h-20 w-20 rounded-full border-4 border-white bg-gray-100 object-cover">
        <span class="absolute right-5 top-6 text-lg font-semibold italic text-[#178184]" aria-hidden="true">09</span>
        <h3 class="mt-5 text-xl font-semibold text-[#178184]">Glaucoma</h3>
        <p class="mb-5 mt-3 text-sm leading-6 text-gray-700">Early detection and management to help protect against vision loss.</p>
        <a href="https://saidrishtieye.care/glaucoma/" aria-label="Know more about Glaucoma" class="mt-auto self-start rounded-full bg-[#178184] px-5 py-2.5 text-sm font-semibold text-white hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[#178184] focus:ring-offset-2">Know More</a>
      </article>
    </div>
  </div>
</section>

<!-- At a Glance section -->
<section id="at-a-glance" class="bg-white py-12 font-['Poppins'] sm:py-16">
  <div class="mx-auto max-w-7xl px-4">
    <h2 class="text-center text-2xl font-bold text-[#217a9a] sm:text-4xl">Sai Drishti Eye Hospital At a Glance</h2>
    <img src="./assets/sai-drishti-logo.png" alt="Dr. Rajpal Usnale's Sai Drishti Advance Center for Perfect Vision, Navi Mumbai" class="mx-auto mt-6 h-20 w-auto max-w-full object-contain">

    <ol class="mx-auto mt-8 flex max-w-sm flex-col lg:max-w-none lg:flex-row">
      <li class="bg-[#00bfae] text-white -mt-4 flex min-h-[200px] flex-col items-center justify-center px-6 py-10 text-center first:mt-0 lg:-ml-4 lg:mt-0 lg:min-h-[230px] lg:flex-1 lg:px-8 lg:py-6 lg:first:ml-0 [clip-path:polygon(0_0,50%_28px,100%_0,100%_calc(100%-28px),50%_100%,0_calc(100%-28px))] lg:[clip-path:polygon(0_0,calc(100%-28px)_0,100%_50%,calc(100%-28px)_100%,0_100%,28px_50%)]">
        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-white text-3xl" aria-hidden="true">&#128065;&#65039;</span>
        <p class="mt-3 text-sm font-semibold leading-6 lg:text-base">Leading as an eye care provider</p>
      </li>
      <li class="bg-[#ffc845] text-gray-900 -mt-4 flex min-h-[200px] flex-col items-center justify-center px-6 py-10 text-center first:mt-0 lg:-ml-4 lg:mt-0 lg:min-h-[230px] lg:flex-1 lg:px-8 lg:py-6 lg:first:ml-0 [clip-path:polygon(0_0,50%_28px,100%_0,100%_calc(100%-28px),50%_100%,0_calc(100%-28px))] lg:[clip-path:polygon(0_0,calc(100%-28px)_0,100%_50%,calc(100%-28px)_100%,0_100%,28px_50%)]">
        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-white text-3xl" aria-hidden="true">&#127973;</span>
        <p class="mt-3 text-sm font-semibold leading-6 lg:text-base">35000 Surgeries</p>
      </li>
      <li class="bg-[#0080d6] text-white -mt-4 flex min-h-[200px] flex-col items-center justify-center px-6 py-10 text-center first:mt-0 lg:-ml-4 lg:mt-0 lg:min-h-[230px] lg:flex-1 lg:px-8 lg:py-6 lg:first:ml-0 [clip-path:polygon(0_0,50%_28px,100%_0,100%_calc(100%-28px),50%_100%,0_calc(100%-28px))] lg:[clip-path:polygon(0_0,calc(100%-28px)_0,100%_50%,calc(100%-28px)_100%,0_100%,28px_50%)]">
        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-white text-3xl" aria-hidden="true">&#128106;</span>
        <p class="mt-3 text-sm font-semibold leading-6 lg:text-base">3 lakh patients</p>
      </li>
      <li class="bg-[#8b5a2b] text-white -mt-4 flex min-h-[200px] flex-col items-center justify-center px-6 py-10 text-center first:mt-0 lg:-ml-4 lg:mt-0 lg:min-h-[230px] lg:flex-1 lg:px-8 lg:py-6 lg:first:ml-0 [clip-path:polygon(0_0,50%_28px,100%_0,100%_calc(100%-28px),50%_100%,0_calc(100%-28px))] lg:[clip-path:polygon(0_0,calc(100%-28px)_0,100%_50%,calc(100%-28px)_100%,0_100%,28px_50%)]">
        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-white text-3xl" aria-hidden="true">&#127942;</span>
        <p class="mt-3 text-sm font-semibold leading-6 lg:text-base">17 years of eye care</p>
      </li>
      <li class="bg-[#ff1e8c] text-white -mt-4 flex min-h-[200px] flex-col items-center justify-center px-6 py-10 text-center first:mt-0 lg:-ml-4 lg:mt-0 lg:min-h-[230px] lg:flex-1 lg:px-8 lg:py-6 lg:first:ml-0 [clip-path:polygon(0_0,50%_28px,100%_0,100%_calc(100%-28px),50%_100%,0_calc(100%-28px))] lg:[clip-path:polygon(0_0,calc(100%-28px)_0,100%_50%,calc(100%-28px)_100%,0_100%,28px_50%)]">
        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-white text-3xl" aria-hidden="true">&#9989;</span>
        <p class="mt-3 text-sm font-semibold leading-6 lg:text-base">We achieve the best possible quality of vision</p>
      </li>
    </ol>
  </div>
</section>

<!-- Promotion banner -->
<section id="promo" class="relative isolate overflow-hidden bg-blue-100 font-['Poppins']">
  <!-- Background image: replace promo.jpg with your photo -->
  <img src="./assets/promoabanner.png" alt="" class="block h-56 w-full object-cover object-left sm:h-72 md:absolute md:inset-0 md:-z-20 md:h-full">

  <!-- Soft fade behind the text (tablet and desktop) -->
  <div class="absolute inset-0 -z-10 hidden bg-gradient-to-r from-transparent from-35% via-blue-50/90 via-60% to-blue-200/90 md:block"></div>

  <div class="mx-auto flex max-w-7xl justify-end px-4 py-10 md:min-h-[440px] md:items-center">
    <div class="w-full text-center md:w-1/2">
      <h2 class="text-xl font-bold leading-loose text-black sm:text-2xl sm:leading-loose lg:text-3xl lg:leading-loose">
        <span class="block">From Our Experienced Doctor</span>
        <span class="block">To Our Cutting-Edge Lasers.</span>
        <span class="block">Visit Us For A Clearer Vision</span>
      </h2>
      <a href="tel:+919323698968" class="mt-6 inline-block rounded border border-black px-7 py-3 text-sm font-medium text-black transition hover:bg-black hover:text-white focus:outline-none focus:ring-2 focus:ring-[#178184] focus:ring-offset-2">Book An Appointment</a>
    </div>
  </div>
</section>

<!-- Testimonials section -->
<section id="testimonials" class="bg-white py-12 font-['Poppins'] sm:py-16">
  <div class="mx-auto max-w-6xl px-4">
    <div class="text-center">
      <span class="inline-block rounded-full bg-[#178184] px-4 py-1.5 text-sm font-semibold text-white">What Patients Say?</span>
      <h2 class="mt-3 text-3xl font-bold sm:text-4xl">Google <span class="text-[#178184]">Reviews</span></h2>
    </div>

    <div class="mt-10 grid grid-cols-1 items-center gap-8 lg:grid-cols-4">
      <!-- Summary: add your real review count and links -->
      <div class="text-center lg:text-left">
        <img src="./assets/a2.webp" alt="Sai Drishti Eye Hospital" class="mx-auto h-14 w-14 object-cover lg:mx-0">
        <p class="mt-3 text-sm font-semibold text-gray-900">Sai Drishti Eye hospital and Lasik center kharghar</p>
        <p class="mt-2 text-xl text-yellow-400" aria-label="Star rating">★★★★★</p>
        <p class="text-sm text-gray-600">1.5K Google reviews</p>
        <a href="https://maps.app.goo.gl/MFhWVba6k74bfQ216" class="mt-3 inline-block rounded border border-gray-500 px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-100">Write a review</a>
      </div>

      <!-- Review slider -->
      <div class="min-w-0 lg:col-span-3">
        <div id="reviewTrack" class="flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
          <article class="w-full shrink-0 snap-start rounded-xl border border-gray-300 bg-white p-5 sm:w-[calc((100%-1rem)/2)] xl:w-[calc((100%-2rem)/3)]">
            <div class="flex items-center gap-3">
              <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#178184] font-semibold text-white">1</span>
              <div class="flex-1">
                <h3 class="text-sm font-semibold text-gray-900">ganesh borade</h3>
                <p class="text-xs text-gray-500">Review date</p>
              </div>
              <span class="text-xl font-bold text-blue-500" aria-label="Google review">G</span>
            </div>
            <p class="mt-3 text-lg text-yellow-400" aria-label="5 out of 5 stars">★★★★★</p>
            <p class="mt-2 text-sm leading-6 text-gray-700">I am incredibly grateful for the outstanding care I received from Dr. Usnale sir and team at Sai Drishti eye clinic. From my very first appointment, they demonstrated a rare combination of profound medical expertise and genuine compassion</p>
          </article>
          <article class="w-full shrink-0 snap-start rounded-xl border border-gray-300 bg-white p-5 sm:w-[calc((100%-1rem)/2)] xl:w-[calc((100%-2rem)/3)]">
            <div class="flex items-center gap-3">
              <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#178184] font-semibold text-white">2</span>
              <div class="flex-1">
                <h3 class="text-sm font-semibold text-gray-900">
Juily Vispute</h3>
                <p class="text-xs text-gray-500">Review date</p>
              </div>
              <span class="text-xl font-bold text-blue-500" aria-label="Google review">G</span>
            </div>
            <p class="mt-3 text-lg text-yellow-400" aria-label="5 out of 5 stars">★★★★★</p>
            <p class="mt-2 text-sm leading-6 text-gray-700">I have experienced best service at hoapital throughtout the journey. Mrs Anuja Mali helped us for the entire treatment of our eye surgery.</p>
          </article>
          <article class="w-full shrink-0 snap-start rounded-xl border border-gray-300 bg-white p-5 sm:w-[calc((100%-1rem)/2)] xl:w-[calc((100%-2rem)/3)]">
            <div class="flex items-center gap-3">
              <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#178184] font-semibold text-white">3</span>
              <div class="flex-1">
                <h3 class="text-sm font-semibold text-gray-900">Maqsood Potrick</h3>
                <p class="text-xs text-gray-500">Review date</p>
              </div>
              <span class="text-xl font-bold text-blue-500" aria-label="Google review">G</span>
            </div>
            <p class="mt-3 text-lg text-yellow-400" aria-label="5 out of 5 stars">★★★★★</p>
            <p class="mt-2 text-sm leading-6 text-gray-700">It's so helpful co operative and it's so experienced
it's just like a wow</p>
          </article>
          <article class="w-full shrink-0 snap-start rounded-xl border border-gray-300 bg-white p-5 sm:w-[calc((100%-1rem)/2)] xl:w-[calc((100%-2rem)/3)]">
            <div class="flex items-center gap-3">
              <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#178184] font-semibold text-white">4</span>
              <div class="flex-1">
                <h3 class="text-sm font-semibold text-gray-900">Vikas Khade</h3>
                <p class="text-xs text-gray-500">Review date</p>
              </div>
              <span class="text-xl font-bold text-blue-500" aria-label="Google review">G</span>
            </div>
            <p class="mt-3 text-lg text-yellow-400" aria-label="5 out of 5 stars">★★★★★</p>
            <p class="mt-2 text-sm leading-6 text-gray-700">Had a wonderful experience at Sai Drishti Eye Hospital. The staff is extremely supportive, courteous, and helpful throughout the process. The service is quick and well-organised, with minimal waiting time. The doctors and hospital team are professional, attentive, and ensure that patients feel comfortable and well cared for.

The overall experience was smooth, from registration to consultation. Special appreciation to the entire team for their dedication, friendly approach, and excellent patient service.</p>
          </article>
          <article class="w-full shrink-0 snap-start rounded-xl border border-gray-300 bg-white p-5 sm:w-[calc((100%-1rem)/2)] xl:w-[calc((100%-2rem)/3)]">
            <div class="flex items-center gap-3">
              <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#178184] font-semibold text-white">5</span>
              <div class="flex-1">
                <h3 class="text-sm font-semibold text-gray-900">Dilipkumar Joshi</h3>
                <p class="text-xs text-gray-500">Review date</p>
              </div>
              <span class="text-xl font-bold text-blue-500" aria-label="Google review">G</span>
            </div>
            <p class="mt-3 text-lg text-yellow-400" aria-label="5 out of 5 stars">★★★★★</p>
            <p class="mt-2 text-sm leading-6 text-gray-700">Had a great experience at Sai Drishti Eye Hospital, Kharghar. The team listened patiently as I explained my eye concerns from the past couple of years and did a thorough checkup. Special thanks to Dr. Janhavi, Krisha Madam, and Anuja Madam for being so kind, cooperative, and welcoming.</p>
          </article>
        </div>
        <div class="mt-5 flex justify-center gap-3">
          <button type="button" data-slide="-1" aria-label="Previous review" class="h-10 w-10 rounded-full border border-gray-300 text-xl hover:bg-[#178184] hover:text-white">‹</button>
          <button type="button" data-slide="1" aria-label="Next review" class="h-10 w-10 rounded-full border border-gray-300 text-xl hover:bg-[#178184] hover:text-white">›</button>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  document.querySelectorAll('#testimonials [data-slide]').forEach((button) => {
    button.addEventListener('click', () => {
      const track = document.getElementById('reviewTrack');
      const step = track.firstElementChild.offsetWidth + 16;
      track.scrollBy({ left: step * Number(button.dataset.slide), behavior: 'smooth' });
    });
  });
</script>
<script>
  const track = document.getElementById('reviewTrack');

  // Slider arrows
  document.querySelectorAll('#testimonials [data-slide]').forEach((button) => {
    button.addEventListener('click', () => {
      const step = track.firstElementChild.offsetWidth + 16;
      track.scrollBy({ left: step * Number(button.dataset.slide), behavior: 'smooth' });
    });
  });

  // Equal cards with Read more
  track.querySelectorAll('article').forEach((card) => {
    const text = card.lastElementChild; // the review paragraph
    card.classList.add('flex', 'flex-col');
    text.classList.add('line-clamp-4', 'min-h-[6rem]');

    const more = document.createElement('button');
    more.type = 'button';
    more.textContent = 'Read more';
    more.setAttribute('aria-expanded', 'false');
    more.className = 'invisible mt-auto self-start pt-3 text-sm font-semibold text-[#178184] hover:underline';
    card.appendChild(more);

    more.addEventListener('click', () => {
      const expanded = more.getAttribute('aria-expanded') !== 'true';
      text.classList.toggle('line-clamp-4', !expanded);
      more.setAttribute('aria-expanded', String(expanded));
      more.textContent = expanded ? 'Read less' : 'Read more';
    });

    // Show the button only when the review is actually cut off
    new ResizeObserver(() => {
      if (more.getAttribute('aria-expanded') === 'true') return;
      more.classList.toggle('invisible', text.scrollHeight <= text.clientHeight + 1);
    }).observe(text);
  });
</script>

<!-- Contact section -->
<section id="contact" class="bg-gray-50 py-12 font-['Poppins'] sm:py-16">
  <div class="mx-auto max-w-6xl px-4">
    <div class="text-center">
      <span class="inline-block rounded-full bg-[#178184] px-4 py-1.5 text-sm font-semibold text-white">Contact Us</span>
      <h2 class="mt-3 text-3xl font-bold text-[#178184] sm:text-4xl">Visit Sai Drishti</h2>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-2">
      <div class="rounded-2xl bg-white p-5 shadow-lg sm:p-7">
        <!-- Working hours -->
        <div class="rounded-xl bg-[#178184] p-5 text-white">
          <h3 class="text-lg font-semibold">&#128338; Working Hours</h3>
          <dl class="mt-3 divide-y divide-white/20 text-sm">
            <div class="flex flex-wrap justify-between gap-2 py-2"><dt>Monday – Saturday</dt><dd class="font-semibold">10:00 AM – 9:00 PM</dd></div>
            <div class="flex flex-wrap justify-between gap-2 py-2"><dt>Sunday</dt><dd class="font-semibold">10:00 AM – 12:00 PM</dd></div>
          </dl>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
          <a href="tel:+912227757686" class="flex items-center gap-4 rounded-xl border border-gray-200 p-4 transition hover:border-[#178184] hover:shadow-md">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#178184]/10 text-xl" aria-hidden="true">&#9742;&#65039;</span>
            <span class="min-w-0"><span class="block text-xs text-gray-500">Hospital</span><span class="block break-words text-sm font-semibold text-gray-900">022 2775 7686</span></span>
          </a>
          <a href="tel:+919323698968" class="flex items-center gap-4 rounded-xl border border-gray-200 p-4 transition hover:border-[#178184] hover:shadow-md">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#178184]/10 text-xl" aria-hidden="true">&#128241;</span>
            <span class="min-w-0"><span class="block text-xs text-gray-500">Hospital Mobile</span><span class="block break-words text-sm font-semibold text-gray-900">+91 93236 98968</span></span>
          </a>
          <a href="tel:+919820998968" class="flex items-center gap-4 rounded-xl border border-gray-200 p-4 transition hover:border-[#178184] hover:shadow-md">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#178184]/10 text-xl" aria-hidden="true">&#128680;</span>
            <span class="min-w-0"><span class="block text-xs text-gray-500">Emergency</span><span class="block break-words text-sm font-semibold text-gray-900">+91 98209 98968</span></span>
          </a>
          <a href="mailto:saidrishtihospital@gmail.com" class="flex items-center gap-4 rounded-xl border border-gray-200 p-4 transition hover:border-[#178184] hover:shadow-md">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#178184]/10 text-xl" aria-hidden="true">&#9993;&#65039;</span>
            <span class="min-w-0"><span class="block text-xs text-gray-500">Email</span><span class="block break-all text-sm font-semibold text-gray-900">saidrishtihospital@gmail.com</span></span>
          </a>
        </div>

        <p class="mt-5 text-sm leading-6 text-gray-700">&#128205; 11, Natraj Co-operative Society, Sector-04, near Sanpada Railway Station, Sanpada, Navi Mumbai, Maharashtra 400705, India</p>
        <a href="https://www.google.com/maps/dir/?api=1&destination=Sai+Drishti+Eye+Hospital+and+Lasik+Center%2C+Sector+4%2C+Sanpada%2C+Navi+Mumbai+400705" target="_blank" rel="noopener" class="mt-5 block rounded-full bg-[#178184] px-6 py-3 text-center font-semibold text-white hover:brightness-110">Get Directions</a>
      </div>

      <!-- Map -->
      <div class="min-h-[320px] overflow-hidden rounded-2xl shadow-lg">
        <iframe title="Sai Drishti Eye Hospital location" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.6365254206426!2d73.06199637520423!3d19.03573168216084!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c30f4037cc43%3A0xd08fe44ba859aef7!2sSai%20Drishti%20Eye%20Hospital%20%26%20Lasik%20Center%20Kharghar!5e0!3m2!1sen!2sin!4v1797241004982!5m2!1sen!2sin" class="h-full min-h-[320px] w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </div>
</section>


<?php 
include "./footer.php"
?>
</body>
</html>