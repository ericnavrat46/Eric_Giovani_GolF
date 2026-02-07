@extends('layouts.app')

@section('title', 'Portofolio - Eric Giovani Navrata')

@section('content')
<!-- Header/Navbar -->
<nav class="bg-white/95 backdrop-blur-sm shadow-sm fixed w-full top-0 z-50 border-b border-blue-100">
    <div class="max-w-7xl mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-400 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-lg">EG</span>
                </div>
                <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-blue-400 bg-clip-text text-transparent">Eric Giovani</span>
            </div>
            <div class="hidden md:flex space-x-8">
                <a href="#about" class="text-gray-700 hover:text-blue-600 transition font-medium">Tentang</a>
                <a href="#projects" class="text-gray-700 hover:text-blue-600 transition font-medium">Proyek</a>
                <a href="#skills" class="text-gray-700 hover:text-blue-600 transition font-medium">Keahlian</a>
                <a href="#contact" class="text-gray-700 hover:text-blue-600 transition font-medium">Kontak</a>
            </div>
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="md:hidden text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden pt-4 pb-2 space-y-2">
            <a href="#about" class="block py-2 text-gray-700 hover:text-blue-600 transition">Tentang</a>
            <a href="#projects" class="block py-2 text-gray-700 hover:text-blue-600 transition">Proyek</a>
            <a href="#skills" class="block py-2 text-gray-700 hover:text-blue-600 transition">Keahlian</a>
            <a href="#contact" class="block py-2 text-gray-700 hover:text-blue-600 transition">Kontak</a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="relative pt-32 pb-24 px-4 overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-blue-50">
        <div class="absolute inset-0 opacity-30">
            <div class="absolute top-0 left-0 w-96 h-96 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl animate-blob"></div>
            <div class="absolute top-0 right-0 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
            <div class="absolute bottom-0 left-1/2 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
        </div>
    </div>
    
    <div class="max-w-7xl mx-auto text-center relative z-10">
        <!-- Profile Image -->
        <div class="mb-8 relative inline-block">
            <div class="w-40 h-40 bg-gradient-to-br from-blue-600 via-blue-500 to-blue-400 rounded-full mx-auto flex items-center justify-center text-white text-5xl font-bold shadow-2xl ring-8 ring-white ring-offset-4 ring-offset-blue-50">
                EGN
            </div>
            <div class="absolute -bottom-2 -right-2 w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg border-4 border-blue-100">
                <span class="text-2xl">👋</span>
            </div>
        </div>
        
        <h2 class="text-6xl md:text-7xl font-bold mb-4">
            <span class="bg-gradient-to-r from-blue-600 via-blue-500 to-blue-400 bg-clip-text text-transparent">
                Eric Giovani Navrata
            </span>
        </h2>
        <p class="text-2xl text-gray-600 mb-4">Web Developer & Designer</p>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto mb-10">
            Menciptakan pengalaman digital yang indah dan fungsional dengan teknologi modern
        </p>
        
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#contact" class="group relative inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-500 text-white px-8 py-4 rounded-xl hover:shadow-2xl hover:shadow-blue-500/50 transition-all duration-300 font-semibold">
                <span>Hubungi Saya</span>
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
            <a href="#projects" class="inline-flex items-center gap-2 bg-white text-blue-600 px-8 py-4 rounded-xl hover:shadow-xl transition-all duration-300 font-semibold border-2 border-blue-100">
                <span>Lihat Karya</span>
            </a>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Tentang Saya</span>
            <h3 class="text-4xl md:text-5xl font-bold text-gray-900 mt-2 mb-4">
                Siapa Saya?
            </h3>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-600 to-blue-400 mx-auto rounded-full"></div>
        </div>
        
        <div class="max-w-4xl mx-auto">
            <div class="bg-gradient-to-br from-blue-50 to-white p-8 md:p-12 rounded-2xl shadow-xl border border-blue-100">
                <p class="text-gray-700 text-lg leading-relaxed mb-6">
                    Saya adalah seorang <span class="font-bold text-blue-600">Web Developer</span> yang passionate dalam menciptakan aplikasi web modern dan inovatif. Dengan pengalaman dalam <span class="font-semibold">Laravel</span> dan teknologi terkini, saya selalu berusaha menghadirkan solusi digital terbaik.
                </p>
                <p class="text-gray-700 text-lg leading-relaxed">
                    Fokus saya adalah membangun pengalaman pengguna yang <span class="font-semibold text-blue-600">menarik</span>, <span class="font-semibold text-blue-600">fungsional</span>, dan <span class="font-semibold text-blue-600">user-friendly</span>. Mari berkolaborasi untuk mewujudkan ide digital Anda!
                </p>
                
                <div class="grid md:grid-cols-3 gap-6 mt-8">
                    <div class="text-center p-4 bg-white rounded-xl shadow-sm">
                        <div class="text-3xl font-bold text-blue-600 mb-1">5+</div>
                        <div class="text-gray-600 text-sm">Proyek Selesai</div>
                    </div>
                    <div class="text-center p-4 bg-white rounded-xl shadow-sm">
                        <div class="text-3xl font-bold text-blue-600 mb-1">3+</div>
                        <div class="text-gray-600 text-sm">Tahun Pengalaman</div>
                    </div>
                    <div class="text-center p-4 bg-white rounded-xl shadow-sm">
                        <div class="text-3xl font-bold text-blue-600 mb-1">100%</div>
                        <div class="text-gray-600 text-sm">Kepuasan Klien</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="py-24 bg-gradient-to-br from-blue-50 via-white to-blue-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Portfolio</span>
            <h3 class="text-4xl md:text-5xl font-bold text-gray-900 mt-2 mb-4">
                Proyek Terbaru
            </h3>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-600 to-blue-400 mx-auto rounded-full"></div>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Project 1 -->
            <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 border border-blue-100 hover:-translate-y-2">
                <div class="relative h-56 bg-gradient-to-br from-blue-500 to-blue-600 overflow-hidden">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-white text-7xl group-hover:scale-125 transition-transform duration-500">🚀</span>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
                <div class="p-6">
                    <h4 class="text-2xl font-bold text-gray-900 mb-3">E-Commerce Platform</h4>
                    <p class="text-gray-600 mb-4 leading-relaxed">Platform e-commerce modern dengan Laravel, Tailwind CSS, dan integrasi payment gateway yang aman.</p>
                    <div class="flex flex-wrap gap-2 mb-5">
                        <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-medium">Laravel</span>
                        <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-medium">MySQL</span>
                        <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-medium">Tailwind</span>
                    </div>
                    <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold group/link">
                        <span>Lihat Detail</span>
                        <svg class="w-5 h-5 ml-1 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 border border-blue-100 hover:-translate-y-2">
                <div class="relative h-56 bg-gradient-to-br from-blue-400 to-blue-500 overflow-hidden">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-white text-7xl group-hover:scale-125 transition-transform duration-500">📱</span>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
                <div class="p-6">
                    <h4 class="text-2xl font-bold text-gray-900 mb-3">Task Management App</h4>
                    <p class="text-gray-600 mb-4 leading-relaxed">Aplikasi manajemen tugas dengan kolaborasi tim real-time dan notifikasi WebSocket.</p>
                    <div class="flex flex-wrap gap-2 mb-5">
                        <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-medium">Laravel</span>
                        <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-medium">Vue.js</span>
                        <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-medium">WebSocket</span>
                    </div>
                    <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold group/link">
                        <span>Lihat Detail</span>
                        <svg class="w-5 h-5 ml-1 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Project 3 -->
            <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 border border-blue-100 hover:-translate-y-2">
                <div class="relative h-56 bg-gradient-to-br from-blue-300 to-blue-400 overflow-hidden">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-white text-7xl group-hover:scale-125 transition-transform duration-500">🎨</span>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
                <div class="p-6">
                    <h4 class="text-2xl font-bold text-gray-900 mb-3">Portfolio CMS</h4>
                    <p class="text-gray-600 mb-4 leading-relaxed">Content Management System dengan drag & drop builder untuk portfolio yang dinamis.</p>
                    <div class="flex flex-wrap gap-2 mb-5">
                        <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-medium">Laravel</span>
                        <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-medium">Livewire</span>
                        <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-medium">Alpine.js</span>
                    </div>
                    <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold group/link">
                        <span>Lihat Detail</span>
                        <svg class="w-5 h-5 ml-1 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Keahlian</span>
            <h3 class="text-4xl md:text-5xl font-bold text-gray-900 mt-2 mb-4">
                Teknologi & Tools
            </h3>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-600 to-blue-400 mx-auto rounded-full"></div>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="group text-center p-8 bg-gradient-to-br from-blue-50 to-white rounded-2xl hover:shadow-2xl hover:shadow-blue-500/20 transition-all duration-300 border border-blue-100 hover:-translate-y-2">
                <div class="w-20 h-20 bg-gradient-to-br from-blue-600 to-blue-400 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:scale-110 transition-transform shadow-lg">
                    <span class="text-4xl">🎨</span>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-3">UI/UX Design</h4>
                <p class="text-gray-600">Figma, Adobe XD, Tailwind CSS</p>
            </div>
            
            <div class="group text-center p-8 bg-gradient-to-br from-blue-50 to-white rounded-2xl hover:shadow-2xl hover:shadow-blue-500/20 transition-all duration-300 border border-blue-100 hover:-translate-y-2">
                <div class="w-20 h-20 bg-gradient-to-br from-blue-600 to-blue-400 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:scale-110 transition-transform shadow-lg">
                    <span class="text-4xl">💻</span>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-3">Frontend</h4>
                <p class="text-gray-600">HTML, CSS, JavaScript, Vue.js, Alpine.js</p>
            </div>
            
            <div class="group text-center p-8 bg-gradient-to-br from-blue-50 to-white rounded-2xl hover:shadow-2xl hover:shadow-blue-500/20 transition-all duration-300 border border-blue-100 hover:-translate-y-2">
                <div class="w-20 h-20 bg-gradient-to-br from-blue-600 to-blue-400 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:scale-110 transition-transform shadow-lg">
                    <span class="text-4xl">⚙️</span>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-3">Backend</h4>
                <p class="text-gray-600">Laravel 12, PHP, MySQL, PostgreSQL</p>
            </div>
            
            <div class="group text-center p-8 bg-gradient-to-br from-blue-50 to-white rounded-2xl hover:shadow-2xl hover:shadow-blue-500/20 transition-all duration-300 border border-blue-100 hover:-translate-y-2">
                <div class="w-20 h-20 bg-gradient-to-br from-blue-600 to-blue-400 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:scale-110 transition-transform shadow-lg">
                    <span class="text-4xl">🚀</span>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-3">DevOps</h4>
                <p class="text-gray-600">Git, Docker, CI/CD, AWS</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-24 bg-gradient-to-br from-blue-600 via-blue-500 to-blue-600 text-white relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full mix-blend-overlay filter blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full mix-blend-overlay filter blur-3xl"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 text-center relative z-10">
        <span class="text-blue-200 font-semibold text-sm uppercase tracking-wider">Hubungi Saya</span>
        <h3 class="text-4xl md:text-5xl font-bold mt-2 mb-4">Mari Bekerja Sama</h3>
        <div class="w-24 h-1 bg-white mx-auto rounded-full mb-8"></div>
        
        <p class="text-blue-100 text-lg mb-12 max-w-2xl mx-auto">
            Punya proyek menarik atau ingin berdiskusi? Saya siap membantu mewujudkan ide digital Anda menjadi kenyataan!
        </p>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4 max-w-4xl mx-auto">
            <a href="mailto:email@example.com" class="group bg-white/10 backdrop-blur-sm hover:bg-white/20 px-6 py-4 rounded-xl transition-all duration-300 border border-white/20 hover:border-white/40 hover:scale-105">
                <div class="flex items-center justify-center gap-3">
                    <span class="text-3xl">📧</span>
                    <span class="font-semibold">Email</span>
                </div>
            </a>
            <a href="#" class="group bg-white/10 backdrop-blur-sm hover:bg-white/20 px-6 py-4 rounded-xl transition-all duration-300 border border-white/20 hover:border-white/40 hover:scale-105">
                <div class="flex items-center justify-center gap-3">
                    <span class="text-3xl">💼</span>
                    <span class="font-semibold">LinkedIn</span>
                </div>
            </a>
            <a href="#" class="group bg-white/10 backdrop-blur-sm hover:bg-white/20 px-6 py-4 rounded-xl transition-all duration-300 border border-white/20 hover:border-white/40 hover:scale-105">
                <div class="flex items-center justify-center gap-3">
                    <span class="text-3xl">🐙</span>
                    <span class="font-semibold">GitHub</span>
                </div>
            </a>
            <a href="#" class="group bg-white/10 backdrop-blur-sm hover:bg-white/20 px-6 py-4 rounded-xl transition-all duration-300 border border-white/20 hover:border-white/40 hover:scale-105">
                <div class="flex items-center justify-center gap-3">
                    <span class="text-3xl">🐦</span>
                    <span class="font-semibold">Twitter</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-400 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="flex items-center space-x-2 mb-4 md:mb-0">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-400 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-sm">EG</span>
                </div>
                <span class="font-semibold text-white">Eric Giovani Navrata</span>
            </div>
            <p class="text-center">&copy; {{ date('Y') }} Eric Giovani Navrata. All rights reserved.</p>
        </div>
    </div>
</footer>

<style>
    @keyframes blob {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }
    .animate-blob {
        animation: blob 7s infinite;
    }
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    .animation-delay-4000 {
        animation-delay: 4s;
    }
</style>

<script>
    // Mobile menu toggle
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                document.getElementById('mobile-menu').classList.add('hidden');
            }
        });
    });
    
    // Scroll reveal animation
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('opacity-100', 'translate-y-0');
                entry.target.classList.remove('opacity-0', 'translate-y-10');
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('section').forEach(section => {
        section.classList.add('opacity-0', 'translate-y-10', 'transition-all', 'duration-700');
        observer.observe(section);
    });
</script>
@endsection