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
      <h1 class="mt-2 text-3xl font-light text-gray-900 sm:text-5xl lg:text-6xl">Contact Us</h1>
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

  <!-- Contact page section -->
<section id="contact-page" class="bg-gray-50 py-12 font-['Poppins'] text-gray-700 sm:py-16">
  <div class="mx-auto max-w-6xl px-4">

    <!-- Contact details -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <div class="rounded-2xl bg-white p-6 text-center shadow-md">
        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-[#178184] text-3xl" aria-hidden="true">&#9742;&#xFE0E;</span>
        <h3 class="mt-4 text-lg font-bold text-[#178184]">Contact Us</h3>
        <div class="mt-2 space-y-1 text-sm leading-6"><p><a href="tel:+912227757686" class="hover:text-[#178184]">Hospital: (022) 2775 7686</a></p><p><a href="tel:+919323698968" class="hover:text-[#178184]">Mobile: +91 93236 98968</a></p><p><a href="tel:+919892028978" class="hover:text-[#178184]">Mobile: +91 98920 28978</a></p><p><a href="tel:+919820998968" class="hover:text-[#178184]">Emergency: +91 98209 98968</a></p></div>
      </div>
      <div class="rounded-2xl bg-white p-6 text-center shadow-md">
        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-[#178184] text-3xl" aria-hidden="true">&#127973;</span>
        <h3 class="mt-4 text-lg font-bold text-[#178184]">Address</h3>
        <div class="mt-2 space-y-1 text-sm leading-6"><p><a href="https://maps.app.goo.gl/MFhWVba6k74bfQ216" target="_blank" rel="noopener" class="hover:text-[#178184]">Ground Floor, CHS Ltd, Patel Heritage, Shop No. 3 &amp; 4, Plot No. 15 &amp; 17, Sector 7, Kharghar, Maharashtra 410210</a></p></div>
      </div>
      <div class="rounded-2xl bg-white p-6 text-center shadow-md">
        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-[#178184] text-3xl" aria-hidden="true">&#9993;&#xFE0E;</span>
        <h3 class="mt-4 text-lg font-bold text-[#178184]">Email</h3>
        <div class="mt-2 space-y-1 text-sm leading-6"><p><a href="mailto:saidrishtihospital@gmail.com" class="break-all hover:text-[#178184]">saidrishtihospital@gmail.com</a></p></div>
      </div>
      <div class="rounded-2xl bg-white p-6 text-center shadow-md">
        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-[#178184] text-3xl" aria-hidden="true">&#128172;</span>
        <h3 class="mt-4 text-lg font-bold text-[#178184]">Follow Us</h3>
        <div class="mt-2 space-y-1 text-sm leading-6"><p>Stay connected with us</p><div class="flex justify-center gap-3 pt-2"><a href="#" aria-label="Facebook" class="flex h-10 w-10 items-center justify-center rounded-full border border-gray-800 font-bold hover:bg-[#178184] hover:text-white">f</a><a href="#" aria-label="Google" class="flex h-10 w-10 items-center justify-center rounded-full border border-gray-800 font-bold hover:bg-[#178184] hover:text-white">G</a></div></div>
      </div>
    </div>

    <!-- Map and form -->
    <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-2">
      <div class="flex flex-col rounded-2xl bg-white p-4 shadow-lg sm:p-6">
        <h2 class="text-center text-2xl font-bold text-[#178184]">Our Location</h2>
        <iframe title="Sai Drishti Eye Hospital location" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.6365254206426!2d73.06199637520423!3d19.03573168216084!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c30f4037cc43%3A0xd08fe44ba859aef7!2sSai%20Drishti%20Eye%20Hospital%20%26%20Lasik%20Center%20Kharghar!5e0!3m2!1sen!2sin!4v1797241004982!5m2!1sen!2sin" class="mt-4 min-h-[320px] w-full flex-1 rounded-xl border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>

      <div class="rounded-2xl bg-white p-4 shadow-lg sm:p-6">
        <h2 class="text-center text-2xl font-bold text-[#178184]">Book an Appointment</h2>
        <form action="send-appointment.php" method="post" class="mt-6 space-y-4">
          <div>
            <label for="name" class="sr-only">Your name</label>
            <input id="name" name="name" type="text" placeholder="Your name *" required class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#178184] focus:outline-none focus:ring-2 focus:ring-[#178184]/30">
          </div>
          <div>
            <label for="email" class="sr-only">Your email address</label>
            <input id="email" name="email" type="email" placeholder="Your email address *" required class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#178184] focus:outline-none focus:ring-2 focus:ring-[#178184]/30">
          </div>
          <div>
            <label for="phone" class="sr-only">Your phone number</label>
            <input id="phone" name="phone" type="tel" placeholder="Your phone number" inputmode="tel" class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#178184] focus:outline-none focus:ring-2 focus:ring-[#178184]/30">
          </div>
          <div>
            <label for="message" class="sr-only">Message</label>
            <textarea id="message" name="message" rows="4" placeholder="Message *" required class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#178184] focus:outline-none focus:ring-2 focus:ring-[#178184]/30"></textarea>
          </div>
          <button type="submit" class="w-full rounded-full bg-[#178184] px-8 py-3 text-sm font-semibold uppercase text-white hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[#178184] focus:ring-offset-2 sm:w-auto">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>


<?php include "./footer.php"; ?>

</body>
</html>