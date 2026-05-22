<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Page Title' }}</title>

        @vite(['resources/css/app.css','resources/js/app.js'])
        @livewireStyles
        {{-- @googlefonts --}}

        <style>
            /* body {
                font-family: 'Roboto', sans-serif;
            }

            h1 {
                font-family: 'Roboto', serif;
            } */
        </style>
    </head>
    <body>
        {{ $slot }}

        @livewireScripts

        <script>
        document.addEventListener("DOMContentLoaded", function (event) {
            Livewire.on("swal-fired", (params) => {
                const { title, message, type } = params[0];

                Swal.fire({
                    title: title,
                    text: message,
                    icon: type,
                    confirmButtonText: "Ok",
                });
            });

            document.addEventListener("confirmation-fired", function (event) {
                const { eventName, rowId = null } = event.detail;

                Swal.fire({
                    title: "Yakin ?",
                    text: "Tekan Ya jika Anda sudah yakin.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Ya",
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.dispatch(eventName, { id: rowId });
                    }
                });
            });

            Livewire.on("toast-fired", (params) => {
                const { title, icon } = params[0];

                const Toast = Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    },
                });

                Toast.fire({
                    icon: icon,
                    title: title,
                });
            });
        });
        </script>
    </body>
</html>
