<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Event Ditutup</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white p-10 rounded-2xl shadow-lg text-center max-w-lg w-full">
        <h1 class="text-3xl font-extrabold text-red-600 mb-6 md:text-4xl">
            Event Ditutup
        </h1>

        <p class="text-xl text-gray-700 leading-relaxed md:text-2xl">
            Mohon maaf, event <b>{{ $event->nama_event }}</b> telah selesai<br>
            dan form kunjungan sudah ditutup.
        </p>
    </div>

</body>
</html>
