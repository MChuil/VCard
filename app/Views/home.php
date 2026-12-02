<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VCard QR · Genera tu tarjeta de contacto</title>
    <meta name="description" content="Genera gratis un código QR con tu tarjeta de contacto (vCard). Escanéalo con el móvil y guarda el contacto al instante.">
    <meta name="theme-color" content="#4f46e5">
    <link rel="icon" href="<?= base_url('favicon.ico') ?>" sizes="48x48">
    <link rel="icon" href="<?= base_url('favicon.svg') ?>" type="image/svg+xml">
    <link rel="apple-touch-icon" href="<?= base_url('apple-touch-icon.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        .field {
            @apply block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">

    <!-- Header -->
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center gap-3 px-6 py-4">
            <img src="<?= base_url('favicon.svg') ?>" alt="" width="36" height="36" class="h-9 w-9">

            <span class="text-lg font-semibold tracking-tight text-slate-900">VCard QR</span>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-10 lg:py-14">

        <!-- Intro -->
        <section class="mb-12 grid items-center gap-10 lg:mb-16 lg:grid-cols-2">
            <div>
                <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/20">
                    Gratis · Sin registro
                </span>
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl lg:text-5xl">Crea tu tarjeta de contacto en QR</h1>
                <p class="mt-4 text-base text-slate-600 sm:text-lg">
                    Completa tus datos y genera un código QR. Al escanearlo con la cámara del móvil, tu contacto se guarda en la agenda al instante.
                </p>
                <ul class="mt-6 space-y-2.5 text-sm text-slate-600">
                    <li class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 flex-none text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Compatible con iPhone y Android, sin instalar nada
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 flex-none text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Ideal para eventos, ferias y reuniones de networking
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 flex-none text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Tus datos no se guardan en ningún servidor
                    </li>
                </ul>
                <a href="#frmQRCode" class="mt-8 inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                    Crear mi QR
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                </a>
            </div>
            <div class="relative">
                <div class="absolute -inset-3 -z-10 rounded-3xl bg-gradient-to-tr from-indigo-200/60 via-violet-200/40 to-transparent blur-2xl"></div>
                <img src="<?= base_url('assets/images/hero.jpg') ?>" width="1200" height="669"
                     alt="Dos personas en un evento: una muestra en su móvil un código QR con sus datos de contacto y la otra lo escanea con la cámara"
                     class="aspect-[16/10] w-full rounded-2xl object-cover shadow-xl ring-1 ring-slate-900/10">
            </div>
        </section>

        <div class="grid gap-8 lg:grid-cols-5">

            <!-- Form -->
            <form id="frmQRCode" method="post" action="<?= base_url('qr') ?>"
                  class="scroll-mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 lg:col-span-3">

                <!-- Personal -->
                <fieldset>
                    <legend class="text-sm font-semibold uppercase tracking-wider text-slate-500">Datos personales</legend>
                    <div class="mt-4 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="firstname" class="mb-1.5 block text-sm font-medium text-slate-700">Nombre</label>
                            <input id="firstname" name="firstname" type="text" autocomplete="given-name" placeholder="Juan" class="field">
                        </div>
                        <div>
                            <label for="lastname" class="mb-1.5 block text-sm font-medium text-slate-700">Apellidos</label>
                            <input id="lastname" name="lastname" type="text" autocomplete="family-name" placeholder="Pérez García" class="field">
                        </div>
                        <div>
                            <label for="prefix" class="mb-1.5 block text-sm font-medium text-slate-700">Designación</label>
                            <input id="prefix" name="prefix" type="text" autocomplete="honorific-prefix" placeholder="Ing., Lic., Dr." class="field">
                        </div>
                        <div>
                            <label for="jobtitle" class="mb-1.5 block text-sm font-medium text-slate-700">Cargo</label>
                            <input id="jobtitle" name="jobtitle" type="text" autocomplete="organization-title" placeholder="Director comercial" class="field">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="company" class="mb-1.5 block text-sm font-medium text-slate-700">Empresa</label>
                            <input id="company" name="company" type="text" autocomplete="organization" placeholder="Empresa o negocio" class="field">
                        </div>
                    </div>
                </fieldset>

                <hr class="my-8 border-slate-100">

                <!-- Contact -->
                <fieldset>
                    <legend class="text-sm font-semibold uppercase tracking-wider text-slate-500">Contacto</legend>
                    <div class="mt-4 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="mobile" class="mb-1.5 block text-sm font-medium text-slate-700">Móvil</label>
                            <input id="mobile" name="mobile" type="tel" autocomplete="tel" placeholder="Teléfono móvil" class="field">
                        </div>
                        <div>
                            <label for="office" class="mb-1.5 block text-sm font-medium text-slate-700">Oficina</label>
                            <input id="office" name="office" type="tel" placeholder="Teléfono de oficina" class="field">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Correo electrónico</label>
                            <input id="email" name="email" type="email" autocomplete="email" placeholder="nombre@empresa.com" class="field">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="website" class="mb-1.5 block text-sm font-medium text-slate-700">Sitio web</label>
                            <input id="website" name="website" type="url" autocomplete="url" placeholder="https://misitio.com" class="field">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700">Dirección</label>
                            <input id="address" name="address" type="text" autocomplete="street-address" placeholder="Calle, número, ciudad" class="field">
                        </div>
                    </div>
                </fieldset>

                <div class="mt-8 flex items-center justify-end gap-3">
                    <button type="reset" class="rounded-lg px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                        Limpiar
                    </button>
                    <button id="btnGenerate" type="submit"
                            class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/30 disabled:cursor-not-allowed disabled:opacity-60">
                        <svg id="spinner" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        Generar QR
                    </button>
                </div>
            </form>

            <!-- QR preview -->
            <aside class="lg:col-span-2">
                <div class="sticky top-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Tu código QR</h2>

                    <div class="mt-5 flex aspect-square items-center justify-center rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 p-4" id="qrBox">
                        <div id="qrPlaceholder" class="text-center">
                            <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z"/>
                            </svg>
                            <p class="mt-3 text-sm text-slate-500">Completa el formulario y pulsa<br><span class="font-medium text-slate-700">Generar QR</span></p>
                        </div>
                        <div id="qrResult" class="hidden h-full w-full [&_img]:h-full [&_img]:w-full [&_img]:object-contain"></div>
                    </div>

                    <p id="qrError" class="mt-4 hidden rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700"></p>

                    <a id="btnDownload" href="#" download="vcard-qr.png"
                       class="mt-5 hidden w-full items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
                        </svg>
                        Descargar imagen
                    </a>

                    <ul class="mt-6 space-y-2 text-sm text-slate-500">
                        <li class="flex gap-2"><span class="text-indigo-600">1.</span> Abre la cámara de tu móvil.</li>
                        <li class="flex gap-2"><span class="text-indigo-600">2.</span> Apunta al código QR.</li>
                        <li class="flex gap-2"><span class="text-indigo-600">3.</span> Pulsa la notificación para guardar el contacto.</li>
                    </ul>
                </div>
            </aside>
        </div>
    </main>

    <footer class="border-t border-slate-200 py-6 text-center text-xs text-slate-400">
        VCard QR · Formato vCard 3.0
    </footer>

    <script>
        (function () {
            const form = document.getElementById('frmQRCode');
            const btn = document.getElementById('btnGenerate');
            const spinner = document.getElementById('spinner');
            const placeholder = document.getElementById('qrPlaceholder');
            const result = document.getElementById('qrResult');
            const box = document.getElementById('qrBox');
            const error = document.getElementById('qrError');
            const download = document.getElementById('btnDownload');

            function setLoading(loading) {
                btn.disabled = loading;
                spinner.classList.toggle('hidden', !loading);
            }

            function showError(msg) {
                error.textContent = msg;
                error.classList.remove('hidden');
            }

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                error.classList.add('hidden');

                const hasData = Array.from(new FormData(form).values()).some(v => String(v).trim() !== '');
                if (!hasData) {
                    showError('Introduce al menos un dato para generar el código.');
                    return;
                }

                setLoading(true);
                try {
                    const res = await fetch(form.action, { method: 'POST', body: new FormData(form) });
                    if (!res.ok) throw new Error('HTTP ' + res.status);

                    const html = await res.text();
                    const img = new DOMParser().parseFromString(html, 'text/html').querySelector('img');
                    if (!img) throw new Error('Respuesta inesperada');

                    result.replaceChildren(img);
                    result.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                    box.classList.remove('border-dashed', 'bg-slate-50');
                    box.classList.add('bg-white');

                    download.href = img.src;
                    download.classList.remove('hidden');
                    download.classList.add('inline-flex');
                } catch (err) {
                    showError('No se pudo generar el código QR. Inténtalo de nuevo.');
                } finally {
                    setLoading(false);
                }
            });

            form.addEventListener('reset', function () {
                result.replaceChildren();
                result.classList.add('hidden');
                placeholder.classList.remove('hidden');
                box.classList.add('border-dashed', 'bg-slate-50');
                box.classList.remove('bg-white');
                download.classList.add('hidden');
                download.classList.remove('inline-flex');
                error.classList.add('hidden');
            });
        })();
    </script>
</body>
</html>
