<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sai Drishti Footer</title>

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

  <footer class="bg-[#178184] text-white">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 py-12 sm:grid-cols-2 lg:grid-cols-4">

      <!-- Logo and about -->
      <div>
        <a href="#home" class="inline-block rounded-lg bg-white p-3">
          <img src="./assets/sai-drishti-logo.png" alt="Sai Drishti Eye Hospital" class="h-16 w-auto max-w-full object-contain">
        </a>
        <h2 class="mt-5 text-xl font-medium">About Sai Drishti Eye</h2>
        <p class="mt-3 text-sm leading-7">Sai Drishti Advance Center for Perfect Vision is a multi-specialty daycare, full-fledged ophthalmic hospital with advanced, top-of-the-line equipment and highly experienced doctors to treat any eye disease with world-class treatment.</p>
      </div>

      <!-- Contact -->
      <div>
        <h2 class="text-xl font-medium">Contact Us</h2>
        <ul class="mt-4 space-y-3 text-sm">
          <li><a href="tel:+912227757686" class="flex items-center gap-3 hover:underline">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-2 border-white" aria-hidden="true">&#9742;&#xFE0E;</span>
            <span class="min-w-0 break-all sm:break-words">Hospital: (022) 2775 7686</span></a></li>
          <li><a href="tel:+919323698968" class="flex items-center gap-3 hover:underline">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-2 border-white" aria-hidden="true">&#9742;&#xFE0E;</span>
            <span class="min-w-0 break-all sm:break-words">Mobile: +91 93236 98968</span></a></li>
          <li><a href="tel:+919892028978" class="flex items-center gap-3 hover:underline">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-2 border-white" aria-hidden="true">&#9742;&#xFE0E;</span>
            <span class="min-w-0 break-all sm:break-words">Mobile: +91 98920 28978</span></a></li>
          <li><a href="tel:+919820998968" class="flex items-center gap-3 hover:underline">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-2 border-white" aria-hidden="true">&#9742;&#xFE0E;</span>
            <span class="min-w-0 break-all sm:break-words">Emergency: +91 98209 98968</span></a></li>
          <li><a href="mailto:saidrishtihospital@gmail.com" class="flex items-center gap-3 hover:underline">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-2 border-white" aria-hidden="true">&#9993;&#xFE0E;</span>
            <span class="min-w-0 break-all sm:break-words">saidrishtihospital@gmail.com</span></a></li>
          <li><a href="https://maps.app.goo.gl/MFhWVba6k74bfQ216" target="_blank" rel="noopener" class="flex items-start gap-3 hover:underline">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-2 border-white" aria-hidden="true">&#8982;</span>
            <address class="min-w-0 not-italic leading-6">Ground Floor, CHS Ltd, Patel Heritage, Shop No. 3 &amp; 4, Plot No. 15 &amp; 17, Sector 7, Kharghar, Maharashtra 410210</address></a></li>
        </ul>
      </div>

      <!-- Services -->
      <div>
        <h2 class="text-xl font-medium">Services</h2>
        <ul class="mt-4 space-y-2.5 text-sm">
          <li><a href="https://saidrishtieye.care/cataract/" class="hover:underline">Cataract</a></li>
          <li><a href="https://saidrishtieye.care/implantable-collamer-lens/" class="hover:underline">Implantable Collamer Lens</a></li>
          <li><a href="https://saidrishtieye.care/lasik/" class="hover:underline">Lasik</a></li>
          <li><a href="https://saidrishtieye.care/keratoconus/" class="hover:underline">Keratoconus</a></li>
          <li><a href="https://saidrishtieye.care/retina/" class="hover:underline">Retina</a></li>
          <li><a href="https://saidrishtieye.care/refractive-lens-exchange/" class="hover:underline">Refractive Lens Exchange</a></li>
          <li><a href="https://saidrishtieye.care/glaucoma/" class="hover:underline">Glaucoma</a></li>
          <li><a href="https://saidrishtieye.care/squint/" class="hover:underline">Squint</a></li>
          <li><a href="https://saidrishtieye.care/diabetic-retinopathy/" class="hover:underline">Diabetic Retinopathy</a></li>
        </ul>
      </div>

      <!-- Quick links -->
      <div>
        <h2 class="text-xl font-medium">Quick Links</h2>
        <ul class="mt-4 space-y-2.5 text-sm">
          <li><a href="#home" class="hover:underline">Home</a></li>
          <li><a href="#lasik-technology" class="hover:underline">Lasik Technology</a></li>
          <li><a href="#services-section" class="hover:underline">Services</a></li>
          <li><a href="#our-team" class="hover:underline">Our Team</a></li>
          <li><a href="#gallery" class="hover:underline">Gallery</a></li>
          <li><a href="#contact" class="hover:underline">Contact Us</a></li>
        </ul>
      </div>
    </div>

    <p class="border-t border-white/20 px-4 py-4 text-center text-xs">&copy; 2026 Sai Drishti Eye Hospital. All rights reserved.</p>
  </footer>

</body>
</html>