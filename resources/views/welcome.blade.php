<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Innovera - Dreams to Reality</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800|fredoka:400,600,700"
        rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-display {
            font-family: 'Fredoka', sans-serif;
        }

        .blob-shape {
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            animation: morph 8s ease-in-out infinite;
        }

        @keyframes morph {

            0%,
            100% {
                border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            }

            34% {
                border-radius: 70% 30% 50% 50% / 30% 30% 70% 70%;
            }

            67% {
                border-radius: 100% 60% 60% 100% / 100% 100% 60% 60%;
            }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }
    </style>
</head>

<body
    class="bg-blue-50/50 text-slate-700 font-sans antialiased selection:bg-primary selection:text-white overflow-x-hidden">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 top-0 start-0 pt-4 px-4">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 bg-white/80 backdrop-blur-xl rounded-full shadow-lg border-2 border-primary/20">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <!-- Fun Logo -->
                    <div
                        class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white font-black text-xl shadow-[0_4px_0_0_rgba(14,165,233,1)] transform active:translate-y-1 active:shadow-none transition-all">
                        I
                    </div>
                    <span class="font-display font-bold text-2xl tracking-tight text-slate-800">Innovera</span>
                </div>
                <div class="hidden md:flex space-x-1 items-center">
                    <a href="#home"
                        class="px-4 py-2 rounded-full text-sm font-bold text-slate-600 hover:text-primary hover:bg-blue-50 transition-colors">Home</a>
                    <a href="#philosophy"
                        class="px-4 py-2 rounded-full text-sm font-bold text-slate-600 hover:text-primary hover:bg-blue-50 transition-colors">Filosofi</a>
                    <a href="#programs"
                        class="px-4 py-2 rounded-full text-sm font-bold text-slate-600 hover:text-primary hover:bg-blue-50 transition-colors">Program</a>
                    <a href="#contact"
                        class="px-4 py-2 rounded-full text-sm font-bold text-slate-600 hover:text-primary hover:bg-blue-50 transition-colors">Kontak</a>
                </div>
                <div>
                    <a href="#"
                        class="px-6 py-2.5 rounded-full bg-slate-900 text-primary font-display font-bold text-sm hover:bg-slate-800 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 hover:rotate-2">
                        Mulai Sekarang! 🚀
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <!-- Playful Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full z-0 pointer-events-none">
            <div class="absolute top-20 -left-20 w-96 h-96 bg-primary/20 blob-shape blur-2xl opacity-60"></div>
            <div
                class="absolute bottom-10 -right-20 w-80 h-80 bg-yellow-300/30 blob-shape blur-3xl opacity-60 animation-delay-2000">
            </div>
            <div
                class="absolute top-1/2 left-1/2 w-64 h-64 bg-purple-300/20 blob-shape blur-2xl opacity-50 animation-delay-4000">
            </div>

            <!-- Floating Icons/Shapes -->
            <div class="absolute top-32 left-10 md:left-32 text-4xl floating opacity-80 decoration-slice">✨</div>
            <div class="absolute bottom-32 right-10 md:right-32 text-5xl floating opacity-80"
                style="animation-delay: 1s;">🎨</div>
            <div class="absolute top-40 right-20 text-4xl floating opacity-80" style="animation-delay: 2s;">🚀</div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white border-2 border-primary/20 shadow-lg mb-8 animate-bounce hover:scale-105 transition-transform cursor-pointer">
                <span class="text-xl">👋</span>
                <span class="text-sm font-bold uppercase tracking-wide text-slate-600">Halo Calon Penemu!</span>
            </div>

            <h1
                class="font-display text-5xl md:text-7xl font-black tracking-tight text-slate-900 mb-6 leading-tight drop-shadow-sm">
                Dari <span class="text-primary relative inline-block">
                    Mimpi
                    <svg class="absolute w-full h-3 -bottom-1 left-0 text-yellow-300 -z-10" viewBox="0 0 100 10"
                        preserveAspectRatio="none">
                        <path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="8" fill="none" />
                    </svg>
                </span>,<br>
                Jadi <span class="text-purple-500 relative inline-block">
                    Karya Nyata!
                    <svg class="absolute w-full h-3 -bottom-1 left-0 text-purple-200 -z-10" viewBox="0 0 100 10"
                        preserveAspectRatio="none">
                        <path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="8" fill="none" />
                    </svg>
                </span>
            </h1>

            <p class="mt-6 text-xl md:text-2xl text-slate-600 max-w-2xl mx-auto mb-10 leading-relaxed font-medium">
                Innovera tempat kamu mengubah ide "gila" jadi kenyataan keren.
                Yuk, berhenti cuma belajar teori, saatnya kita <span
                    class="text-slate-900 font-bold bg-yellow-200 px-1 transform -rotate-1 inline-block">bikin
                    sesuatu!</span>
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#"
                    class="group relative px-8 py-4 rounded-full bg-primary text-white font-display font-black text-xl shadow-[0_6px_0_0_#0ea5e9] hover:shadow-[0_4px_0_0_#0ea5e9] hover:translate-y-0.5 transition-all">
                    <span class="relative z-10 flex items-center gap-2">
                        Mulai Petualangan 🚀
                    </span>
                </a>
                <a href="#philosophy"
                    class="px-8 py-4 rounded-full bg-white text-slate-700 font-display font-bold text-xl border-2 border-slate-200 shadow-[0_6px_0_0_#e2e8f0] hover:shadow-[0_4px_0_0_#e2e8f0] hover:translate-y-0.5 transition-all">
                    Pelajari Dulu 🤔
                </a>
            </div>

            <!-- Showcase Area -->
            <div class="mt-24 relative px-4 perspective-1000">
                <div class="relative max-w-5xl mx-auto">
                    <!-- Decoration behind -->
                    <div
                        class="absolute -inset-4 bg-gradient-to-r from-primary to-purple-400 rounded-[2.5rem] rotate-2 opacity-50 blur-lg">
                    </div>

                    <!-- Main Card -->
                    <div
                        class="relative rounded-[2rem] bg-slate-900 p-2 shadow-2xl border-4 border-white/50 transform transition-transform hover:scale-[1.01] duration-500">
                        <!-- Window Controls -->
                        <div class="h-12 bg-slate-800 rounded-t-[1.5rem] flex items-center px-6 gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-400"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                            <div class="w-3 h-3 rounded-full bg-green-400"></div>
                            <div class="mx-auto font-mono text-xs text-slate-400 opacity-50">my-awesome-project.inv
                            </div>
                        </div>

                        <div
                            class="bg-slate-900 p-8 rounded-b-[1.5rem] aspect-[16/9] md:aspect-[21/9] flex items-center justify-around relative overflow-hidden">
                            <!-- Background Grid -->
                            <div class="absolute inset-0 opacity-20"
                                style="background-image: radial-gradient(#4b5563 1px, transparent 1px); background-size: 20px 20px;">
                            </div>

                            <!-- Step 1 -->
                            <div class="relative z-10 text-center group">
                                <div
                                    class="w-24 h-24 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center text-4xl shadow-lg shadow-blue-500/30 transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                    💡
                                </div>
                                <div
                                    class="mt-4 font-display font-bold text-white text-lg bg-slate-800 px-4 py-1 rounded-full border border-slate-700">
                                    Ide Liar</div>
                            </div>

                            <!-- Arrow -->
                            <div class="hidden md:block text-slate-600 text-4xl font-black animate-pulse">➜</div>

                            <!-- Step 2 -->
                            <div class="relative z-10 text-center group">
                                <div
                                    class="w-24 h-24 bg-gradient-to-br from-primary to-cyan-400 rounded-2xl flex items-center justify-center text-4xl shadow-lg shadow-cyan-500/30 transform group-hover:scale-110 group-hover:-rotate-6 transition-all duration-300">
                                    🛠️
                                </div>
                                <div
                                    class="mt-4 font-display font-bold text-white text-lg bg-slate-800 px-4 py-1 rounded-full border border-slate-700">
                                    Ngoprek</div>
                            </div>

                            <!-- Arrow -->
                            <div class="hidden md:block text-slate-600 text-4xl font-black animate-pulse delay-100">➜
                            </div>

                            <!-- Step 3 -->
                            <div class="relative z-10 text-center group">
                                <div
                                    class="w-24 h-24 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center text-4xl shadow-lg shadow-purple-500/30 transform group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                    🚀
                                </div>
                                <div
                                    class="mt-4 font-display font-bold text-white text-lg bg-slate-800 px-4 py-1 rounded-full border border-slate-700">
                                    Jadi Nyata</div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Philosophy Section -->
    <section id="philosophy" class="py-24 relative overflow-hidden">
        <!-- Wavy Top Divider -->
        <div class="absolute top-0 left-0 w-full overflow-hidden leading-[0]">
            <svg class="relative block w-[calc(100%+1.3px)] h-[50px] text-white" data-name="Layer 1"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"
                    fill="#f8fafc"></path>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <div class="inline-block bg-yellow-100 px-4 py-1 rounded-full border border-yellow-200 rotate-2 mb-4">
                    <h2 class="text-sm font-bold text-yellow-700 tracking-wider uppercase">✨ Tentang Kami</h2>
                </div>
                <h3 class="font-display text-4xl md:text-5xl font-black text-slate-900 drop-shadow-sm">Filosofi
                    Innovera</h3>
                <p class="mt-6 text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed">
                    Innovera itu tempat asik buat <span class="text-primary font-bold">ngembangin potensi</span> kamu.
                    Kita bawa mimpi kamu lewat proses seru sampe jadi karya beneran!
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 mb-12">
                <!-- Card 1: Dream It -->
                <div
                    class="group relative bg-white p-8 rounded-[2.5rem] border-2 border-slate-100 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div
                        class="absolute top-0 right-0 p-8 opacity-10 font-black text-9xl text-blue-500 overflow-hidden pointer-events-none select-none">
                        1</div>
                    <div class="flex flex-col items-center text-center relative z-10">
                        <div
                            class="w-20 h-20 rounded-full bg-blue-100 text-blue-500 flex items-center justify-center text-4xl mb-6 shadow-inner group-hover:scale-110 group-hover:rotate-12 transition-transform duration-300">
                            💭
                        </div>
                        <h4 class="font-display text-2xl font-black text-slate-900 mb-2">Dream It</h4>
                        <div class="h-1.5 w-12 bg-blue-400 rounded-full mb-4"></div>
                        <p class="text-blue-500 font-bold mb-3 bg-blue-50 px-3 py-1 rounded-lg text-sm">Bermimpi dengan
                            bebas</p>
                        <p class="text-slate-600 leading-relaxed">
                            Kamu bebas berkhayal seliar mungkin! Di sini, ide aneh justru ide yang paling keren. Jangan
                            takut bermimpi!
                        </p>
                    </div>
                </div>

                <!-- Card 2: Build It -->
                <div
                    class="group relative bg-white p-8 rounded-[2.5rem] border-4 border-primary/30 shadow-2xl hover:shadow-primary/20 hover:-translate-y-2 transition-all duration-300 z-10 scale-105">
                    <div
                        class="absolute -top-5 left-1/2 -translate-x-1/2 bg-primary text-white text-sm font-black px-6 py-2 rounded-full shadow-lg border-4 border-white transform rotate-0 group-hover:rotate-3 transition-transform">
                        INTI PROGRAM</div>
                    <div
                        class="absolute top-0 right-0 p-8 opacity-10 font-black text-9xl text-primary overflow-hidden pointer-events-none select-none">
                        2</div>
                    <div class="flex flex-col items-center text-center relative z-10">
                        <div
                            class="w-24 h-24 rounded-full bg-primary/10 text-primary flex items-center justify-center text-5xl mb-6 shadow-inner group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-300">
                            🧱
                        </div>
                        <h4 class="font-display text-3xl font-black text-slate-900 mb-2">Build It</h4>
                        <div class="h-1.5 w-16 bg-primary rounded-full mb-4"></div>
                        <p class="text-primary font-bold mb-3 bg-blue-50 px-3 py-1 rounded-lg text-sm">Bangun ide kamu
                        </p>
                        <p class="text-slate-600 leading-relaxed font-medium">
                            Ide doang ga cukup! Yuk kita wujudkan. Belajar tekun, ngoding, rakit, dan pecahkan masalah
                            bareng mentor keren.
                        </p>
                    </div>
                </div>

                <!-- Card 3: Launch It -->
                <div
                    class="group relative bg-white p-8 rounded-[2.5rem] border-2 border-slate-100 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div
                        class="absolute top-0 right-0 p-8 opacity-10 font-black text-9xl text-purple-500 overflow-hidden pointer-events-none select-none">
                        3</div>
                    <div class="flex flex-col items-center text-center relative z-10">
                        <div
                            class="w-20 h-20 rounded-full bg-purple-100 text-purple-500 flex items-center justify-center text-4xl mb-6 shadow-inner group-hover:scale-110 group-hover:rotate-6 transition-transform duration-300">
                            🌟
                        </div>
                        <h4 class="font-display text-2xl font-black text-slate-900 mb-2">Launch It</h4>
                        <div class="h-1.5 w-12 bg-purple-400 rounded-full mb-4"></div>
                        <p class="text-purple-500 font-bold mb-3 bg-purple-50 px-3 py-1 rounded-lg text-sm">Pamerin
                            Karya Kamu</p>
                        <p class="text-slate-600 leading-relaxed">
                            Saatnya unjuk gigi! Panggung sudah siap buat kamu presentasiin karya keren kamu ke dunia.
                        </p>
                    </div>
                </div>
            </div>

            <div
                class="text-center max-w-3xl mx-auto bg-yellow-50 p-6 md:p-10 rounded-3xl border-2 border-dashed border-yellow-300 rotate-1 hover:rotate-0 transition-transform cursor-default">
                <p class="text-xl md:text-2xl font-display font-medium text-slate-800">
                    <span class="text-3xl block mb-2">❝</span>
                    Ini bukan sekadar sekolah, ini <span class="bg-primary/20 px-2 rounded font-bold">markas
                        superhero</span> masa depan. Kita siapin kamu buat terjun ke dunia nyata dengan skill yang
                    bermakna!
                </p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 relative overflow-hidden bg-slate-900">
        <!-- Fun shapes in BG -->
        <div class="absolute top-0 left-0 w-full h-full">
            <div class="absolute top-10 left-10 w-20 h-20 rounded-full border-4 border-white/10 animate-spin"
                style="animation-duration: 10s;"></div>
            <div class="absolute bottom-10 right-10 w-32 h-32 rounded-full border-4 border-primary/20 animate-bounce">
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-4 relative z-10 text-center">
            <h2 class="font-display text-4xl md:text-5xl font-black text-white mb-6">Siap Jadi Penemu Hebat? 🤩</h2>
            <p class="text-slate-300 text-xl mb-10 max-w-2xl mx-auto">Gabung sama temen-temen inovator lainnya dan ubah
                mimpi kamu jadi software atau robot keren!</p>

            <form
                class="max-w-md mx-auto flex flex-col sm:flex-row gap-4 p-2 bg-white/10 backdrop-blur-md rounded-full border border-white/10">
                <input type="email" placeholder="Masukkan email orang tua kamu..."
                    class="flex-1 px-6 py-3 rounded-full bg-transparent text-white placeholder-slate-400 focus:outline-none text-lg">
                <button type="button"
                    class="px-8 py-3 rounded-full bg-primary text-white font-display font-black text-lg hover:bg-sky-400 transition-colors shadow-lg shadow-primary/30 transform hover:scale-105 active:scale-95">
                    Kirim Info!
                </button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-12 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 font-black text-lg transform hover:rotate-180 transition-transform duration-500">
                        I
                    </div>
                    <span class="font-display font-bold text-2xl text-slate-900">Innovera</span>
                </div>
                <div class="flex gap-6">
                    <a href="#"
                        class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-primary hover:text-white transition-all">📸</a>
                    <a href="#"
                        class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-primary hover:text-white transition-all">🎥</a>
                    <a href="#"
                        class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-primary hover:text-white transition-all">🐦</a>
                </div>
                <div class="text-slate-400 text-sm font-medium">
                    &copy; {{ date('Y') }} Innovera Institute. Dibuat dengan 💖 dan 🥤.
                </div>
            </div>
        </div>
    </footer>

</body>

</html>
