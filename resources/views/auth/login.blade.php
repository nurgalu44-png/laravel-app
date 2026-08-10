<x-app-layout lang="id" title="Lunavera | Login" body-class="min-h-screen bg-[#f9f7f4] text-[#1b1b18]">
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
                        <x-feature-card title="Minimalis & modern">
                            Desain ringkas agar fokus ke produk dan pengalaman belanja.
                        </x-feature-card>
                        <x-feature-card title="Akses cepat">
                            Masuk dengan mudah untuk melihat koleksi terbaru dan penawaran eksklusif.
                        </x-feature-card>
                    </div>
                </section>

                <section class="rounded-[32px] border border-[#e8e3dd] bg-white/95 p-7 shadow-[0_35px_90px_-35px_rgba(27,27,24,0.28)]">
                    <div class="mb-6">
                        <p class="text-xs uppercase tracking-[0.28em] text-[#706f6c]">Masuk</p>
                        <h2 class="mt-4 text-3xl font-semibold">Akun Lunavera</h2>
                    </div>

                    @if (session('status'))
                        <x-alert>{{ session('status') }}</x-alert>
                    @endif

                    @if ($errors->any())
                        <x-alert variant="error">
                            <p class="font-semibold">Periksa kembali input Anda:</p>
                            <ul class="mt-2 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </x-alert>
                    @endif

                    <form action="{{ route('login') }}" method="POST" class="space-y-5">
                        @csrf
                        <x-form-field
                            label="Email"
                            name="email"
                            type="email"
                            :value="old('email')"
                            placeholder="email@lunavera.id"
                            required
                        />
                        <x-form-field
                            label="Kata Sandi"
                            name="password"
                            type="password"
                            placeholder="••••••••"
                            required
                        />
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
</x-app-layout>
