<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Lunavera | Login</title>
        <link rel="preconnect" href="https://fonts.bunny.net" />
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */
                @layer base {
                    *,
                    :after,
                    :before,
                    ::backdrop {
                        box-sizing: border-box;
                        border: 0 solid;
                        margin: 0;
                        padding: 0;
                    }
                    html {
                        font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji';
                    }
                }
            </style>
        @endif
    </head>
    <body class="min-h-screen bg-[#f9f7f4] text-[#1b1b18]">
        <div class="relative overflow-hidden min-h-screen">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(248,184,3,0.18),_transparent_36%),radial-gradient(circle_at_bottom_right,_rgba(73,16,114,0.17),_transparent_30%)]"></div>
            <div class="relative z-10 container mx-auto px-6 py-10 lg:px-8">
                <div class="mx-auto grid max-w-5xl gap-10 lg:grid-cols-[1.2fr_1fr] items-center">
                    <section class="space-y-6">
                        <span class="inline-flex items-center rounded-full bg-[#1b1b18] px-4 py-2 text-[11px] font-semibold uppercase tracking-[0.4em] text-white shadow-sm">
                            Lunavera
                        </span>
                        <h1 class="text-4xl font-semibold leading-tight tracking-tight sm:text-5xl">
                            Login ke Lunavera
                        </h1>
                        <p class="max-w-xl text-base leading-7 text-[#706f6c] sm:text-lg">
                            Selamat datang di Lunavera — toko fashion minimalis modern yang menampilkan koleksi premium dan tampilan bersih.
                        </p>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-[28px] bg-white/90 p-6 shadow-[0_24px_80px_-40px_rgba(27,27,24,0.28)] border border-[#e8e3dd]">
                                <p class="text-sm font-semibold">Minimalis & modern</p>
                                <p class="mt-2 text-sm text-[#706f6c]">Desain ringkas agar fokus ke produk dan pengalaman belanja.</p>
                            </div>
                            <div class="rounded-[28px] bg-white/90 p-6 shadow-[0_24px_80px_-40px_rgba(27,27,24,0.28)] border border-[#e8e3dd]">
                                <p class="text-sm font-semibold">Akses cepat</p>
                                <p class="mt-2 text-sm text-[#706f6c]">Masuk dengan mudah untuk melihat koleksi terbaru dan penawaran eksklusif.</p>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-[32px] border border-[#e8e3dd] bg-white/95 p-7 shadow-[0_35px_90px_-35px_rgba(27,27,24,0.28)]">
                        <div class="mb-6">
                            <p class="text-xs uppercase tracking-[0.28em] text-[#706f6c]">Masuk</p>
                            <h2 class="mt-4 text-3xl font-semibold">Akun Lunavera</h2>
                        </div>

                        @if (session('status'))
                            <div class="mb-5 rounded-3xl border border-[#f1d4ba] bg-[#fff6ed] px-4 py-4 text-sm text-[#7a4c1b]">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mb-5 rounded-3xl border border-[#f5c2c7] bg-[#fff1f2] px-4 py-4 text-sm text-[#991b1b]">
                                <p class="font-semibold">Periksa kembali input Anda:</p>
                                <ul class="mt-2 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST" class="space-y-5">
                            @csrf
                            <label class="block text-sm font-medium text-[#1b1b18]">
                                Email
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="email@lunavera.id"
                                    class="mt-3 w-full rounded-[24px] border border-[#d8d1c8] bg-[#fbfaf8] px-4 py-3 text-sm text-[#1b1b18] outline-none transition duration-200 focus:border-[#1b1b18] focus:ring-2 focus:ring-[#f8b803]/30"
                                />
                            </label>
                            <label class="block text-sm font-medium text-[#1b1b18]">
                                Kata Sandi
                                <input
                                    type="password"
                                    name="password"
                                    required
                                    placeholder="••••••••"
                                    class="mt-3 w-full rounded-[24px] border border-[#d8d1c8] bg-[#fbfaf8] px-4 py-3 text-sm text-[#1b1b18] outline-none transition duration-200 focus:border-[#1b1b18] focus:ring-2 focus:ring-[#f8b803]/30"
                                />
                            </label>
                            <div class="flex items-center justify-between text-sm text-[#706f6c]">
                                <label class="inline-flex items-center gap-2">
                                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-[#d8d1c8] text-[#1b1b18] focus:ring-[#1b1b18]" />
                                    Ingat saya
                                </label>
                                <a href="#" class="font-semibold text-[#1b1b18] transition hover:text-[#f53003]">Lupa kata sandi?</a>
                            </div>
                            <button
                                type="submit"
                                class="w-full rounded-[24px] bg-[#1b1b18] px-5 py-3 text-sm font-semibold uppercase tracking-[0.1em] text-white transition duration-200 hover:bg-[#111]"
                            >
                                Masuk Sekarang
                            </button>
                        </form>

                        <p class="mt-6 text-center text-sm text-[#706f6c]">
                            Belum punya akun? <a href="#" class="font-semibold text-[#1b1b18] transition hover:text-[#f53003]">Daftar sekarang</a>
                        </p>
                    </section>
                </div>
            </div>
        </div>
    </body>
</html>
