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

<body class="bg-sky-50 text-slate-700 font-sans antialiased selection:bg-primary selection:text-white overflow-x-hidden">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 top-0 start-0 pt-4 px-4">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 bg-white/90 backdrop-blur-xl rounded-full shadow-lg border-2 border-primary/10">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <!-- Fun Logo -->
                    <div
                        class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white font-black text-xl shadow-[0_4px_0_0_rgba(2,61,93,0.5)] transform active:translate-y-1 active:shadow-none transition-all">
                        I
                    </div>
                    <span class="font-display font-bold text-2xl tracking-tight text-primary">Innovera</span>
                </div>
                <div class="hidden md:flex space-x-1 items-center">
                    <a href="#home"
                        class="px-4 py-2 rounded-full text-sm font-bold text-primary/70 hover:text-primary hover:bg-sky-100 transition-colors">Home</a>
                    <a href="#philosophy"
                        class="px-4 py-2 rounded-full text-sm font-bold text-primary/70 hover:text-primary hover:bg-sky-100 transition-colors">Filosofi</a>
                    <a href="#programs"
                        class="px-4 py-2 rounded-full text-sm font-bold text-primary/70 hover:text-primary hover:bg-sky-100 transition-colors">Program</a>
                    <a href="#contact"
                        class="px-4 py-2 rounded-full text-sm font-bold text-primary/70 hover:text-primary hover:bg-sky-100 transition-colors">Kontak</a>
                </div>
                <div>
                    <a href="#"
                        class="px-6 py-2.5 rounded-full bg-primary text-white font-display font-bold text-sm hover:bg-sky-900 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 hover:rotate-2">
                        Mulai Sekarang! 🚀
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home"
        class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden bg-gradient-to-b from-sky-100 to-sky-50">
        <!-- Playful Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full z-0 pointer-events-none">
            <div class="absolute top-20 -left-20 w-96 h-96 bg-blue-200/40 blob-shape blur-3xl opacity-60"></div>
            <div
                class="absolute bottom-10 -right-20 w-80 h-80 bg-cyan-200/40 blob-shape blur-3xl opacity-60 animation-delay-2000">
            </div>
            <div
                class="absolute top-1/2 left-1/2 w-64 h-64 bg-indigo-200/40 blob-shape blur-2xl opacity-50 animation-delay-4000">
            </div>

            <!-- Floating Icons/Shapes -->
            <div class="absolute top-32 left-10 md:left-32 text-4xl floating opacity-80 decoration-slice">✨</div>
            <div class="absolute bottom-32 right-10 md:right-32 text-5xl floating opacity-80"
                style="animation-delay: 1s;">🎨</div>
            <div class="absolute top-40 right-20 text-4xl floating opacity-80" style="animation-delay: 2s;">🚀</div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white border-2 border-blue-200 shadow-lg mb-8 animate-bounce hover:scale-105 transition-transform cursor-pointer">
                <span class="text-xl">👋</span>
                <span class="text-sm font-bold uppercase tracking-wide text-primary">Halo Calon Penemu!</span>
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
                Jadi <span class="text-indigo-600 relative inline-block">
                    Karya Nyata!
                    <svg class="absolute w-full h-3 -bottom-1 left-0 text-indigo-200 -z-10" viewBox="0 0 100 10"
                        preserveAspectRatio="none">
                        <path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="8" fill="none" />
                    </svg>
                </span>
            </h1>

            <p class="mt-6 text-xl md:text-2xl text-slate-700 max-w-2xl mx-auto mb-10 leading-relaxed font-medium">
                Innovera tempat kamu mengubah ide "gila" jadi kenyataan keren.
                Yuk, berhenti cuma belajar teori, saatnya kita <span
                    class="text-primary font-bold bg-white border border-blue-200 px-2 rounded-lg transform -rotate-1 inline-block shadow-sm">bikin
                    sesuatu!</span>
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#"
                    class="group relative px-8 py-4 rounded-full bg-primary text-white font-display font-black text-xl shadow-[0_6px_0_0_#022a40] hover:shadow-[0_4px_0_0_#022a40] hover:translate-y-0.5 transition-all">
                    <span class="relative z-10 flex items-center gap-2">
                        Mulai Petualangan 🚀
                    </span>
                </a>
                <a href="#philosophy"
                    class="px-8 py-4 rounded-full bg-white text-primary font-display font-bold text-xl border-2 border-blue-100 shadow-[0_6px_0_0_#bfdbfe] hover:shadow-[0_4px_0_0_#bfdbfe] hover:translate-y-0.5 transition-all">
                    Pelajari Dulu 🤔
                </a>
            </div>

            <!-- Showcase Area -->
            <div class="mt-24 relative px-4 perspective-1000">
                <div class="relative max-w-5xl mx-auto">
                    <!-- Decoration behind -->
                    <div
                        class="absolute -inset-4 bg-gradient-to-r from-blue-400 to-indigo-400 rounded-[2.5rem] rotate-2 opacity-30 blur-lg">
                    </div>

                    <!-- Main Card -->
                    <div
                        class="relative rounded-[2rem] bg-indigo-950 p-2 shadow-2xl border-4 border-blue-200/50 transform transition-transform hover:scale-[1.01] duration-500">
                        <!-- Window Controls -->
                        <div class="h-12 bg-indigo-900 rounded-t-[1.5rem] flex items-center px-6 gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-400"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                            <div class="w-3 h-3 rounded-full bg-green-400"></div>
                            <div class="mx-auto font-mono text-xs text-blue-200 opacity-70">my-awesome-project.inv</div>
                        </div>

                        <div
                            class="bg-indigo-950 p-8 rounded-b-[1.5rem] aspect-[16/9] md:aspect-[21/9] flex items-center justify-around relative overflow-hidden">
                            <!-- Background Grid -->
                            <div class="absolute inset-0 opacity-10"
                                style="background-image: radial-gradient(#93c5fd 1px, transparent 1px); background-size: 20px 20px;">
                            </div>

                            <!-- Step 1 -->
                            <div class="relative z-10 text-center group">
                                <div
                                    class="w-24 h-24 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center text-4xl shadow-lg shadow-indigo-500/30 transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 border-2 border-white/10">
                                    💡
                                </div>
                                <div
                                    class="mt-4 font-display font-bold text-white text-lg bg-white/10 px-4 py-1 rounded-full border border-white/20 backdrop-blur-sm">
                                    Dream It</div>
                            </div>

                            <!-- Arrow -->
                            <div class="hidden md:block text-blue-400 text-4xl font-black animate-pulse">➜</div>

                            <!-- Step 2 -->
                            <div class="relative z-10 text-center group">
                                <div
                                    class="w-24 h-24 bg-gradient-to-br from-cyan-400 to-blue-500 rounded-2xl flex items-center justify-center text-4xl shadow-lg shadow-blue-500/30 transform group-hover:scale-110 group-hover:-rotate-6 transition-all duration-300 border-2 border-white/10">
                                    🛠️
                                </div>
                                <div
                                    class="mt-4 font-display font-bold text-white text-lg bg-white/10 px-4 py-1 rounded-full border border-white/20 backdrop-blur-sm">
                                    Build It</div>
                            </div>

                            <!-- Arrow -->
                            <div class="hidden md:block text-blue-400 text-4xl font-black animate-pulse delay-100">➜
                            </div>

                            <!-- Step 3 -->
                            <div class="relative z-10 text-center group">
                                <div
                                    class="w-24 h-24 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-2xl flex items-center justify-center text-4xl shadow-lg shadow-purple-500/30 transform group-hover:scale-110 group-hover:rotate-3 transition-all duration-300 border-2 border-white/10">
                                    🚀
                                </div>
                                <div
                                    class="mt-4 font-display font-bold text-white text-lg bg-white/10 px-4 py-1 rounded-full border border-white/20 backdrop-blur-sm">
                                    Launch It</div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Philosophy Section -->
    <section id="philosophy" class="py-24 relative overflow-hidden bg-white">
        <!-- Wavy Top Divider with Blue tint -->
        <div class="absolute top-0 left-0 w-full overflow-hidden leading-[0]">
            <svg class="relative block w-[calc(100%+1.3px)] h-[50px] text-sky-50" data-name="Layer 1"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"
                    fill="currentColor"></path>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <div class="inline-block bg-blue-50 px-4 py-1 rounded-full border border-blue-100 rotate-2 mb-4">
                    <h2 class="text-sm font-bold text-primary tracking-wider uppercase">✨ Tentang Kami</h2>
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
                    class="group relative bg-sky-50 p-8 rounded-[2.5rem] border-2 border-sky-100 shadow-xl hover:shadow-2xl hover:bg-white hover:-translate-y-2 transition-all duration-300">
                    <div
                        class="absolute top-0 right-0 p-8 opacity-10 font-black text-9xl text-blue-500 overflow-hidden pointer-events-none select-none">
                        1</div>
                    <div class="flex flex-col items-center text-center relative z-10">
                        <div
                            class="w-20 h-20 rounded-full bg-white text-blue-500 flex items-center justify-center text-4xl mb-6 shadow-md group-hover:scale-110 group-hover:rotate-12 transition-transform duration-300">
                            💭
                        </div>
                        <h4 class="font-display text-2xl font-black text-slate-900 mb-2">Dream It</h4>
                        <div class="h-1.5 w-12 bg-blue-300 rounded-full mb-4"></div>
                        <p
                            class="text-blue-600 font-bold mb-3 bg-white border border-blue-100 px-3 py-1 rounded-lg text-sm">
                            Bermimpi dengan bebas</p>
                        <p class="text-slate-600 leading-relaxed">
                            Kamu bebas berkhayal seliar mungkin! Di sini, ide aneh justru ide yang paling keren. Jangan
                            takut bermimpi!
                        </p>
                    </div>
                </div>

                <!-- Card 2: Build It -->
                <div
                    class="group relative bg-primary/5 p-8 rounded-[2.5rem] border-4 border-primary/20 shadow-2xl hover:shadow-primary/20 hover:bg-white hover:-translate-y-2 transition-all duration-300 z-10 scale-105">
                    <div
                        class="absolute -top-5 left-1/2 -translate-x-1/2 bg-primary text-white text-sm font-black px-6 py-2 rounded-full shadow-lg border-4 border-white transform rotate-0 group-hover:rotate-3 transition-transform">
                        INTI PROGRAM</div>
                    <div
                        class="absolute top-0 right-0 p-8 opacity-10 font-black text-9xl text-primary overflow-hidden pointer-events-none select-none">
                        2</div>
                    <div class="flex flex-col items-center text-center relative z-10">
                        <div
                            class="w-24 h-24 rounded-full bg-white text-primary flex items-center justify-center text-5xl mb-6 shadow-md group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-300">
                            🧱
                        </div>
                        <h4 class="font-display text-3xl font-black text-slate-900 mb-2">Build It</h4>
                        <div class="h-1.5 w-16 bg-primary rounded-full mb-4"></div>
                        <p
                            class="text-primary font-bold mb-3 bg-white border-2 border-primary/10 px-3 py-1 rounded-lg text-sm">
                            Bangun ide kamu</p>
                        <p class="text-slate-700 leading-relaxed font-medium">
                            Ide doang ga cukup! Yuk kita wujudkan. Belajar tekun, ngoding, rakit, dan pecahkan masalah
                            bareng mentor keren.
                        </p>
                    </div>
                </div>

                <!-- Card 3: Launch It -->
                <div
                    class="group relative bg-indigo-50 p-8 rounded-[2.5rem] border-2 border-indigo-100 shadow-xl hover:shadow-2xl hover:bg-white hover:-translate-y-2 transition-all duration-300">
                    <div
                        class="absolute top-0 right-0 p-8 opacity-10 font-black text-9xl text-indigo-500 overflow-hidden pointer-events-none select-none">
                        3</div>
                    <div class="flex flex-col items-center text-center relative z-10">
                        <div
                            class="w-20 h-20 rounded-full bg-white text-indigo-500 flex items-center justify-center text-4xl mb-6 shadow-md group-hover:scale-110 group-hover:rotate-6 transition-transform duration-300">
                            🌟
                        </div>
                        <h4 class="font-display text-2xl font-black text-slate-900 mb-2">Launch It</h4>
                        <div class="h-1.5 w-12 bg-indigo-400 rounded-full mb-4"></div>
                        <p
                            class="text-indigo-600 font-bold mb-3 bg-white border border-indigo-100 px-3 py-1 rounded-lg text-sm">
                            Pamerin Karya Kamu</p>
                        <p class="text-slate-600 leading-relaxed">
                            Saatnya unjuk gigi! Panggung sudah siap buat kamu presentasiin karya keren kamu ke dunia.
                        </p>
                    </div>
                </div>
            </div>

            <div
                class="text-center max-w-3xl mx-auto bg-gradient-to-r from-blue-50 to-indigo-50 p-6 md:p-10 rounded-3xl border-2 border-dashed border-primary/20 rotate-1 hover:rotate-0 transition-transform cursor-default">
                <p class="text-xl md:text-2xl font-display font-medium text-primary">
                    <span class="text-3xl block mb-2 opacity-50">❝</span>
                    Ini bukan sekadar sekolah, ini <span class="bg-white/50 px-2 rounded font-bold shadow-sm">markas
                        superhero</span> masa depan. Kita siapin kamu buat terjun ke dunia nyata dengan skill yang
                    bermakna!
                </p>
            </div>
        </div>
    </section>

    <!-- Vision & Mission Section -->
    <section id="vision-mission" class="py-24 relative overflow-hidden bg-sky-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <!-- Visi -->
            <div class="text-center mb-20 relative">
                <div
                    class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-yellow-200/40 rounded-full blur-3xl -z-10">
                </div>
                <h2
                    class="inline-block px-6 py-2 rounded-full bg-primary text-white font-display font-bold text-lg mb-6 shadow-lg rotate-1">
                    🚀 Visi Kami
                </h2>
                <h3
                    class="font-display text-3xl md:text-5xl font-black text-slate-900 leading-tight max-w-4xl mx-auto drop-shadow-sm">
                    "Mewujudkan <span class="text-primary relative inline-block">Indonesia Emas<svg
                            class="absolute w-full h-3 -bottom-1 left-0 text-yellow-300 -z-10" viewBox="0 0 100 10"
                            preserveAspectRatio="none">
                            <path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="8" fill="none" />
                        </svg></span> melalui pembangunan anak-anak Indonesia yang <span class="text-indigo-600">cakap
                        dan terampil</span> dalam mencipta."
                </h3>
            </div>

            <!-- Misi -->
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Text / Intro Column (Left on Desktop) -->
                <div class="text-center md:text-left relative z-10">
                    <div
                        class="inline-block bg-white px-6 py-2 rounded-full border border-slate-200 mb-6 shadow-sm rotate-2">
                        <h2 class="text-sm font-bold text-slate-600 tracking-wider uppercase">✨ Misi Kami</h2>
                    </div>
                    <h3 class="font-display text-4xl font-black text-slate-900 mb-6">Langkah Kecil untuk <br><span
                            class="text-primary">Dampak Besar</span></h3>
                    <p class="text-lg text-slate-600 mb-8 leading-relaxed">
                        Kami percaya bahwa setiap langkah dalam mendidik anak adalah investasi untuk masa depan bangsa.
                        Ini cara kami mainkan peran!
                    </p>
                    <div class="hidden md:block relative group cursor-pointer inline-block">
                        <div
                            class="absolute -inset-1 bg-gradient-to-r from-primary to-purple-600 rounded-2xl blur opacity-25 group-hover:opacity-75 transition duration-200">
                        </div>
                        <div class="relative bg-white rounded-2xl p-6 border border-slate-100 text-center">
                            <div class="text-5xl mb-2">🎯</div>
                            <div class="font-display font-bold text-slate-900">Fokus Pada Tujuan</div>
                        </div>
                    </div>
                </div>

                <!-- List Column (Right on Desktop) -->
                <div class="relative">
                    <!-- Decorative blobs -->
                    <div
                        class="absolute top-10 -left-10 w-40 h-40 bg-purple-200 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob">
                    </div>
                    <div
                        class="absolute bottom-10 -right-10 w-40 h-40 bg-yellow-200 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000">
                    </div>

                    <div
                        class="bg-white/50 backdrop-blur-sm rounded-3xl p-2 md:p-6 border border-white/50 shadow-xl space-y-4">
                        <!-- Clearly Label the List -->
                        <div class="md:hidden text-center mb-4">
                            <span
                                class="font-display font-bold text-slate-400 text-sm uppercase tracking-widest">Poin-Poin
                                Misi</span>
                        </div>

                        <!-- Misi Items -->
                        <div
                            class="flex gap-4 items-center group p-4 rounded-2xl bg-white border border-slate-100 shadow-sm hover:border-primary/30 hover:shadow-md transition-all duration-300">
                            <div
                                class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 text-primary flex items-center justify-center text-xl font-black group-hover:scale-110 transition-transform">
                                1
                            </div>
                            <div>
                                <h4 class="font-display font-bold text-base text-slate-800">Potensi & Mimpi</h4>
                                <p class="text-slate-500 text-sm">Mengakui & menumbuhkan potensi serta mimpi anak.</p>
                            </div>
                        </div>

                        <div
                            class="flex gap-4 items-center group p-4 rounded-2xl bg-white border border-slate-100 shadow-sm hover:border-purple-200 hover:shadow-md transition-all duration-300">
                            <div
                                class="flex-shrink-0 w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-xl font-black group-hover:scale-110 transition-transform">
                                2
                            </div>
                            <div>
                                <h4 class="font-display font-bold text-base text-slate-800">Belajar Bermakna</h4>
                                <p class="text-slate-500 text-sm">Proses belajar yang aplikatif & berbasis pengalaman.
                                </p>
                            </div>
                        </div>

                        <div
                            class="flex gap-4 items-center group p-4 rounded-2xl bg-white border border-slate-100 shadow-sm hover:border-green-200 hover:shadow-md transition-all duration-300">
                            <div
                                class="flex-shrink-0 w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xl font-black group-hover:scale-110 transition-transform">
                                3
                            </div>
                            <div>
                                <h4 class="font-display font-bold text-base text-slate-800">Karya Nyata</h4>
                                <p class="text-slate-500 text-sm">Menghubungkan teori dengan karya nyata.</p>
                            </div>
                        </div>

                        <div
                            class="flex gap-4 items-center group p-4 rounded-2xl bg-white border border-slate-100 shadow-sm hover:border-orange-200 hover:shadow-md transition-all duration-300">
                            <div
                                class="flex-shrink-0 w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-xl font-black group-hover:scale-110 transition-transform">
                                4
                            </div>
                            <div>
                                <h4 class="font-display font-bold text-base text-slate-800">Peran Orang Tua</h4>
                                <p class="text-slate-500 text-sm">Melibatkan ayah bunda dalam perjalanan anak.</p>
                            </div>
                        </div>

                        <div
                            class="flex gap-4 items-center group p-4 rounded-2xl bg-white border border-slate-100 shadow-sm hover:border-pink-200 hover:shadow-md transition-all duration-300">
                            <div
                                class="flex-shrink-0 w-10 h-10 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center text-xl font-black group-hover:scale-110 transition-transform">
                                5
                            </div>
                            <div>
                                <h4 class="font-display font-bold text-base text-slate-800">Storytelling & Imaginasi
                                </h4>
                                <p class="text-slate-500 text-sm">Storytelling sebagai pendorong daya imaginasi.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
    </section>

    <!-- Who We Serve Section -->
    <section id="who-we-serve" class="py-24 relative overflow-hidden bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <div
                    class="inline-block bg-pink-100 px-6 py-2 rounded-full border border-pink-200 mb-6 shadow-sm -rotate-2">
                    <h2 class="text-sm font-bold text-pink-700 tracking-wider uppercase">👶 Who We Serve</h2>
                </div>
                <h3 class="font-display text-4xl md:text-5xl font-black text-slate-900 mb-6 drop-shadow-sm">Tumbuh
                    Sesuai <span class="text-primary italic">Masanya</span></h3>
                <p class="mt-4 text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed">
                    Innovera dirancang untuk anak usia <span class="font-bold text-slate-800">5–15 tahun</span>, dengan
                    pendekatan yang disesuaikan dengan tahap perkembangan masing-masing.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 mb-16">
                <!-- Age 5-7 -->
                <div
                    class="group relative bg-yellow-50 rounded-[2.5rem] p-8 border-2 border-yellow-200 hover:scale-105 hover:bg-yellow-100 transition-all duration-300">
                    <div
                        class="absolute -top-6 left-8 w-16 h-16 bg-yellow-400 rounded-2xl flex items-center justify-center text-3xl shadow-lg border-4 border-white rotate-3 group-hover:rotate-12 transition-transform">
                        🐣
                    </div>
                    <h4 class="font-display font-black text-2xl text-slate-800 mt-8 mb-2">Usia 5–7 Tahun</h4>
                    <div class="h-1 w-12 bg-yellow-400 rounded-full mb-6"></div>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3 text-slate-700 font-medium">
                            <span class="text-yellow-500 font-bold">✓</span> Eksplorasi
                        </li>
                        <li class="flex items-start gap-3 text-slate-700 font-medium">
                            <span class="text-yellow-500 font-bold">✓</span> Imajinasi
                        </li>
                        <li class="flex items-start gap-3 text-slate-700 font-medium">
                            <span class="text-yellow-500 font-bold">✓</span> Keberanian Mencoba
                        </li>
                    </ul>
                </div>

                <!-- Age 8-11 -->
                <div
                    class="group relative bg-blue-50 rounded-[2.5rem] p-8 border-2 border-blue-200 hover:scale-105 hover:bg-blue-100 transition-all duration-300">
                    <div
                        class="absolute -top-6 left-8 w-16 h-16 bg-blue-400 rounded-2xl flex items-center justify-center text-3xl shadow-lg border-4 border-white -rotate-3 group-hover:-rotate-12 transition-transform">
                        🧩
                    </div>
                    <h4 class="font-display font-black text-2xl text-slate-800 mt-8 mb-2">Usia 8–11 Tahun</h4>
                    <div class="h-1 w-12 bg-blue-400 rounded-full mb-6"></div>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3 text-slate-700 font-medium">
                            <span class="text-blue-500 font-bold">✓</span> Membangun Ide
                        </li>
                        <li class="flex items-start gap-3 text-slate-700 font-medium">
                            <span class="text-blue-500 font-bold">✓</span> Kolaborasi
                        </li>
                        <li class="flex items-start gap-3 text-slate-700 font-medium">
                            <span class="text-blue-500 font-bold">✓</span> Problem Solving
                        </li>
                    </ul>
                </div>

                <!-- Age 12-15 -->
                <div
                    class="group relative bg-indigo-50 rounded-[2.5rem] p-8 border-2 border-indigo-200 hover:scale-105 hover:bg-indigo-100 transition-all duration-300">
                    <div
                        class="absolute -top-6 left-8 w-16 h-16 bg-indigo-400 rounded-2xl flex items-center justify-center text-3xl shadow-lg border-4 border-white rotate-6 group-hover:rotate-0 transition-transform">
                        🚀
                    </div>
                    <h4 class="font-display font-black text-2xl text-slate-800 mt-8 mb-2">Usia 12–15 Tahun</h4>
                    <div class="h-1 w-12 bg-indigo-400 rounded-full mb-6"></div>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3 text-slate-700 font-medium">
                            <span class="text-indigo-500 font-bold">✓</span> Mengasah Kepemimpinan
                        </li>
                        <li class="flex items-start gap-3 text-slate-700 font-medium">
                            <span class="text-indigo-500 font-bold">✓</span> Presentasi
                        </li>
                        <li class="flex items-start gap-3 text-slate-700 font-medium">
                            <span class="text-indigo-500 font-bold">✓</span> Karya Bermakna
                        </li>
                    </ul>
                </div>
            </div>

            <div
                class="bg-gradient-to-r from-primary to-blue-600 rounded-3xl p-8 md:p-12 text-center text-white relative overflow-hidden shadow-2xl">
                <div
                    class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/3">
                </div>
                <div
                    class="absolute bottom-0 left-0 w-40 h-40 bg-white opacity-5 rounded-full translate-y-1/3 -translate-x-1/3">
                </div>

                <p class="font-display font-medium text-2xl md:text-3xl relative z-10 leading-relaxed">
                    "Setiap tahap dirancang untuk membantu anak tumbuh dengan ritme yang <span
                        class="text-yellow-300 font-black">sehat</span>, <span
                        class="text-yellow-300 font-black">menyenangkan</span>, dan <span
                        class="text-yellow-300 font-black">bermakna</span>."
                </p>
            </div>
        </div>
    </section>

    <!-- Our Impact Section -->
    <section id="our-impact" class="py-24 relative overflow-hidden bg-indigo-50">
        <!-- Background Texture -->
        <div
            class="absolute inset-0 opacity-40 bg-[radial-gradient(#4f46e5_1px,transparent_1px)] [background-size:16px_16px]">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <div
                    class="inline-block bg-indigo-100 px-6 py-2 rounded-full border border-indigo-200 mb-6 shadow-sm rotate-2">
                    <h2 class="text-sm font-bold text-indigo-700 tracking-wider uppercase">✨ Our Impact</h2>
                </div>
                <h3 class="font-display text-4xl md:text-5xl font-black text-slate-900 mb-6 drop-shadow-sm">Dampak
                    Nyata pada <span class="text-primary">Anak</span></h3>
                <p class="mt-4 text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed">
                    Melalui pendekatan <span class="font-bold text-slate-800">Dream It – Build It – Launch It</span>,
                    anak-anak di Innovera akan tumbuh menjadi pribadi yang:
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
                <!-- Impact 1 -->
                <div
                    class="bg-white p-8 rounded-3xl shadow-lg border-2 border-slate-100 hover:border-primary/50 hover:shadow-xl transition-all duration-300 group">
                    <div
                        class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center text-3xl mb-4 group-hover:rotate-12 transition-transform">
                        🗣️</div>
                    <h4 class="font-display font-bold text-xl text-slate-800 mb-2">Berani Bersuara</h4>
                    <p class="text-slate-600">Berani menyampaikan ide dan pendapat mereka dengan percaya diri.</p>
                </div>

                <!-- Impact 2 -->
                <div
                    class="bg-white p-8 rounded-3xl shadow-lg border-2 border-slate-100 hover:border-primary/50 hover:shadow-xl transition-all duration-300 group">
                    <div
                        class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center text-3xl mb-4 group-hover:rotate-12 transition-transform">
                        🔄</div>
                    <h4 class="font-display font-bold text-xl text-slate-800 mb-2">Proses > Hasil</h4>
                    <p class="text-slate-600">Terbiasa menyelesaikan proses dan belajar dari kegagalan, bukan hanya
                        mengejar hasil instan.</p>
                </div>

                <!-- Impact 3 -->
                <div
                    class="bg-white p-8 rounded-3xl shadow-lg border-2 border-slate-100 hover:border-primary/50 hover:shadow-xl transition-all duration-300 group">
                    <div
                        class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center text-3xl mb-4 group-hover:rotate-12 transition-transform">
                        🤝</div>
                    <h4 class="font-display font-bold text-xl text-slate-800 mb-2">Kolaborasi</h4>
                    <p class="text-slate-600">Mampu bekerja sama dalam tim dan menghargai perbedaan pendapat teman.</p>
                </div>

                <!-- Impact 4 -->
                <div
                    class="bg-white p-8 rounded-3xl shadow-lg border-2 border-slate-100 hover:border-primary/50 hover:shadow-xl transition-all duration-300 group lg:col-span-1.5">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center text-3xl mb-4 group-hover:rotate-12 transition-transform">
                        🦁</div>
                    <h4 class="font-display font-bold text-xl text-slate-800 mb-2">Percaya Diri</h4>
                    <p class="text-slate-600">Memiliki rasa percaya diri yang kuat terhadap karya dan kemampuan diri
                        sendiri.</p>
                </div>

                <!-- Impact 5 -->
                <div
                    class="bg-white p-8 rounded-3xl shadow-lg border-2 border-slate-100 hover:border-primary/50 hover:shadow-xl transition-all duration-300 group lg:col-span-1.5 md:col-span-2">
                    <div
                        class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center text-3xl mb-4 group-hover:rotate-12 transition-transform">
                        🌟</div>
                    <h4 class="font-display font-bold text-xl text-slate-800 mb-2">Mental Sukses</h4>
                    <p class="text-slate-600">Memahami bahwa usaha, proses, dan keberanian adalah bagian tak
                        terpisahkan dari kesuksesan.</p>
                </div>
            </div>

            <div class="text-center relative">
                <div
                    class="inline-block relative z-10 px-8 py-6 bg-slate-900 rounded-3xl shadow-2xl transform rotate-1 hover:rotate-0 transition-transform duration-300 cursor-default">
                    <div class="absolute -top-3 -left-3 text-4xl animate-bounce">✨</div>
                    <p class="font-display font-medium text-xl md:text-2xl text-white leading-relaxed">
                        "Inilah dampak yang ingin kami hadirkan—<br>
                        anak yang siap hadir di dunia nyata dengan <span
                            class="text-yellow-400 font-black">makna</span>,
                        <span class="text-yellow-400 font-black">karakter</span>, dan <span
                            class="text-yellow-400 font-black">keberanian berkarya</span>."
                    </p>
                    <div class="absolute -bottom-3 -right-3 text-4xl animate-bounce delay-700">🚀</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Role of Parents Section -->
    <section id="parents-role" class="py-24 relative overflow-hidden bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div
                class="bg-orange-50 rounded-[3rem] p-8 md:p-16 relative overflow-hidden border-4 border-orange-100 shadow-xl">
                <!-- Decor -->
                <div
                    class="absolute top-0 right-0 w-80 h-80 bg-orange-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30">
                </div>
                <div
                    class="absolute bottom-0 left-0 w-80 h-80 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30">
                </div>

                <div class="grid lg:grid-cols-2 gap-12 items-center relative z-10">
                    <div>
                        <div
                            class="inline-block bg-orange-100 px-6 py-2 rounded-full border border-orange-200 mb-6 shadow-sm -rotate-1">
                            <h2 class="text-sm font-bold text-orange-700 tracking-wider uppercase">🧡 Super Parents
                            </h2>
                        </div>
                        <h3 class="font-display text-4xl md:text-5xl font-black text-slate-900 mb-6 leading-tight">
                            Orang Tua Bukan Sekadar <span class="text-orange-500">Pengamat</span>
                        </h3>
                        <p class="text-lg text-slate-700 mb-8 leading-relaxed">
                            Di Innovera, kami mengajak ayah bunda menjadi bagian utuh dari perjalanan seru ini. Karena
                            kolaborasi sekolah dan rumah adalah kunci!
                        </p>

                        <div class="space-y-4">
                            <div
                                class="flex items-center gap-4 bg-white p-4 rounded-2xl shadow-sm border border-orange-100 hover:scale-[1.02] transition-transform">
                                <div
                                    class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-xl">
                                    👀</div>
                                <p class="font-medium text-slate-700">Memahami proses belajar, bukan hanya hasil akhir
                                </p>
                            </div>
                            <div
                                class="flex items-center gap-4 bg-white p-4 rounded-2xl shadow-sm border border-orange-100 hover:scale-[1.02] transition-transform">
                                <div
                                    class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-xl">
                                    💬</div>
                                <p class="font-medium text-slate-700">Terlibat dalam momen refleksi & apresiasi karya
                                </p>
                            </div>
                            <div
                                class="flex items-center gap-4 bg-white p-4 rounded-2xl shadow-sm border border-orange-100 hover:scale-[1.02] transition-transform">
                                <div
                                    class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-xl">
                                    🤝</div>
                                <p class="font-medium text-slate-700">Partner dalam membangun kepercayaan diri anak</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center relative">
                        <div
                            class="bg-white p-8 rounded-[2rem] shadow-2xl border-2 border-slate-50 rotate-2 hover:rotate-0 transition-all duration-500">
                            <div class="text-6xl mb-4 animate-bounce">🏡 + 🏫</div>
                            <p class="font-display font-bold text-2xl text-slate-800 leading-normal">
                                "Kami percaya, anak tumbuh paling kuat ketika <span class="text-primary">sekolah</span>
                                dan <span class="text-orange-500">orang tua</span> berjalan bersama."
                            </p>
                        </div>
                        <!-- Floating hearts -->
                        <div class="absolute -top-10 -right-10 text-4xl animate-pulse">💖</div>
                        <div class="absolute bottom-10 -left-10 text-4xl animate-pulse delay-300">🧡</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 relative overflow-hidden bg-primary">
        <!-- Fun shapes in BG -->
        <div class="absolute top-0 left-0 w-full h-full">
            <div
                class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10">
            </div>
            <div class="absolute top-10 left-10 w-20 h-20 rounded-full border-4 border-white/10 animate-spin" <div
                class="absolute bottom-10 right-10 w-32 h-32 rounded-full border-4 border-white/20 animate-bounce">
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-4 relative z-10 text-center">

            <!-- Main Slogan -->
            <h2
                class="font-display font-black text-4xl md:text-6xl text-white mb-6 tracking-tight leading-tight drop-shadow-lg">
                Dream it, Build it, <br>Launch it Together
            </h2>

            <!-- Succinct Subtext -->
            <p class="text-blue-100 text-lg md:text-xl mb-10 max-w-2xl mx-auto font-medium leading-relaxed">
                Kami mengundang <span class="text-yellow-300 font-bold">Orang tua</span>, <span
                    class="text-yellow-300 font-bold">Pendidik</span>, dan <span
                    class="text-yellow-300 font-bold">Mitra</span> untuk menjadi bagian dalam perjalanan berharga ini.
            </p>

            <!-- Form -->
            <form
                class="max-w-md mx-auto flex flex-col sm:flex-row gap-4 p-2 bg-white/10 backdrop-blur-md rounded-full border border-white/10 shadow-2xl">
                <input type="email" placeholder="Masukkan email Anda..."
                    class="flex-1 px-6 py-3 rounded-full bg-white/90 text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-yellow-300 text-lg border-2 border-transparent focus:border-yellow-300">
                <button type="button"
                    class="px-8 py-3 rounded-full bg-yellow-400 text-yellow-900 font-display font-black text-lg hover:bg-yellow-300 transition-colors shadow-lg hover:shadow-xl transform hover:scale-105 active:scale-95 border-2 border-yellow-300 whitespace-nowrap">
                    Join Us!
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
                <div class="flex gap-4">
                    <a href="https://instagram.com/innovera.kidpreneur" target="_blank"
                        class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-pink-500 hover:text-white transition-all transform hover:scale-110"
                        aria-label="Instagram">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg>
                    </a>
                    <a href="https://tiktok.com/@innovera.kidpreneur" target="_blank"
                        class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-black hover:text-white transition-all transform hover:scale-110"
                        aria-label="TikTok">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path
                                d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.49-3.35-3.98-5.6-1.11-5.09 2.06-10.25 7.21-11.22 1.09-.21 2.21-.24 3.32-.08v4.08c-1.14-.38-2.39-.31-3.52.19-1.5.66-2.58 2.02-2.89 3.63-.55 2.85 1.34 5.76 4.19 6.46 2.01.5 4.17-.37 5.25-2.06.66-1.04.98-2.27.93-3.49 0-3.65 0-7.3 0-10.96-.01 0-.01 0-.02 0z" />
                        </svg>
                    </a>
                    <a href="https://youtube.com/@innovera.kidpreneur" target="_blank"
                        class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-red-600 hover:text-white transition-all transform hover:scale-110"
                        aria-label="YouTube">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path
                                d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z" />
                        </svg>
                    </a>
                </div>
                <div class="text-slate-400 text-sm font-medium">
                    &copy; {{ date('Y') }} Innovera Institute. Dibuat dengan 💖 dan 🥤.
                </div>
            </div>
        </div>
    </footer>

</body>

</html>
