<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanctum API</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-gray-900 text-white">

    <div class="min-h-screen flex flex-col justify-center items-center text-center px-6">

        <h1 class="text-5xl md:text-6xl font-bold mb-6" data-aos="fade-down">
            Welcome to <span class="text-indigo-500">My Laravel API </span>
        </h1>


        <p class="text-lg md:text-xl text-gray-300 max-w-2xl mb-10" data-aos="fade-up">
            This API project was built to demonstrate my expertise in backend development using Laravel. It serves as a
            practical showcase of clean architecture, secure authentication, and scalable API design, while also
            providing a ready-to-use foundation for developers.
        </p>

        <div class="flex gap-6" data-aos="zoom-in">
            <a href="https://github.com/faizkhanafridi" target="_blank"
                class="bg-gray-800 hover:bg-indigo-600 transition px-6 py-3 rounded-xl shadow-lg">
                <i class="fa-brands fa-github"></i>
                GitHub
            </a>

            <a href="https://linkedin.com/in/faiz-khan-afridi" target="_blank"
                class="bg-gray-800 hover:bg-indigo-600 transition px-6 py-3 rounded-xl shadow-lg">
                <i class="fa-brands fa-linkedin"></i>
                LinkedIn
            </a>

            <a href="https://m-faiz.web.app/" target="_blank"
                class="bg-gray-800 hover:bg-indigo-600 transition px-6 py-3 rounded-xl shadow-lg">
                <i class="fa-solid fa-address-card"></i>
                Portfolio
            </a>
        </div>

        <div class="mt-16" data-aos="fade-up">
            <p class="text-gray-500">© 2026 Faiz Khan. All rights reserved.</p>
        </div>

    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>

</body>

</html>
