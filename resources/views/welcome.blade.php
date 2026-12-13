<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduOS - School Management System</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Vue 3 CDN -->
  <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
</head>
<body class="bg-slate-950 text-slate-100 antialiased selection:bg-indigo-500 selection:text-white">

  <div id="app" class="min-h-screen flex flex-col relative overflow-x-hidden">
    
    <!-- Background Image with Overlay -->
    <div 
      class="absolute inset-0 bg-cover bg-center z-0"
      style="background-image: url('{{ asset('welcome.image.jpg') }}');"
    >
      <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm"></div>
    </div>

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 w-full z-50 flex justify-between items-center px-8 md:px-16 py-5 bg-slate-900/60 backdrop-blur-md border-b border-white/10">
      <div class="text-2xl font-black tracking-wider text-white">
        Edu<span class="text-indigo-500">OS</span>
      </div>

      <!-- Desktop Nav Links -->
      <div class="hidden md:flex items-center gap-8">
        <a href="#" class="text-sm font-medium text-slate-300 hover:text-white transition">Home</a>
        <a href="#features" class="text-sm font-medium text-slate-300 hover:text-white transition">Features</a>
        <a href="#about" class="text-sm font-medium text-slate-300 hover:text-white transition">About</a>
        <a href="/login" class="px-5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-sm font-medium transition shadow-lg">
          Sign In
        </a>
      </div>

      <!-- Mobile Menu Button -->
      <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-slate-300 focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
        </svg>
      </button>
    </nav>

    <!-- Mobile Dropdown -->
    <div v-if="mobileMenuOpen" class="fixed inset-x-0 top-20 bg-slate-900/95 backdrop-blur-xl border-b border-white/10 p-6 z-40 flex flex-col gap-4 md:hidden">
      <a href="#" @click="mobileMenuOpen = false" class="text-slate-200 font-medium py-2">Home</a>
      <a href="#features" @click="mobileMenuOpen = false" class="text-slate-200 font-medium py-2">Features</a>
      <a href="#about" @click="mobileMenuOpen = false" class="text-slate-200 font-medium py-2">About</a>
      <a href="/login" class="text-center py-3 rounded-xl bg-indigo-600 text-white font-medium">Sign In</a>
    </div>

    <!-- Hero Section -->
    <header class="relative z-10 flex-1 flex flex-col items-center justify-center px-6 pt-36 pb-20 text-center">
      <div class="max-w-3xl p-8 md:p-12 rounded-3xl bg-white/5 border border-white/10 backdrop-blur-xl shadow-2xl">
        <div class="inline-block px-4 py-1.5 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-semibold uppercase tracking-wider mb-6">
          Multi-Tenant Cloud School Platform
        </div>
        
        <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight leading-tight text-white mb-6">
          The All-in-One <br>
          <span class="bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
            Operating System
          </span> <br>
          for Modern Schools
        </h1>

        <div class="h-1 w-16 bg-gradient-to-r from-indigo-500 to-purple-500 mx-auto rounded-full mb-6"></div>

        <p class="text-lg text-slate-300 leading-relaxed mb-8 max-w-xl mx-auto">
          Streamline administration, engage parents, and empower educators with the cloud-based platform built for forward-thinking education institutions. Register your school today.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
          <a href="/register" class="w-full sm:w-auto px-8 py-4 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold shadow-lg shadow-indigo-600/30 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
            Get started <span>→</span>
          </a>
          <a href="#features" class="w-full sm:w-auto px-8 py-4 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-white font-semibold transition">
            Explore Features
          </a>
        </div>
      </div>
    </header>

    <!-- Features Section -->
    <section id="features" class="relative z-10 py-24 px-6 md:px-16 bg-slate-900/80 backdrop-blur-md border-t border-white/10">
      <div class="max-w-6xl mx-auto">
        <div class="text-center mb-16">
          <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Built for Every School Stakeholder</h2>
          <p class="text-slate-400 max-w-xl mx-auto">Everything you need to run your institution efficiently under a single unified dashboard.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div v-for="(feature, index) in features" :key="index" class="p-8 rounded-2xl bg-white/5 border border-white/10 hover:border-indigo-500/50 transition group">
            <div class="text-3xl mb-4 p-3 rounded-xl bg-indigo-500/10 w-fit border border-indigo-500/20 group-hover:scale-110 transition">
              @{{ feature.icon }}
            </div>
            <h3 class="text-xl font-bold text-white mb-2">@{{ feature.title }}</h3>
            <p class="text-slate-400 leading-relaxed text-sm">@{{ feature.description }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- About Section -->
    <section id="about" class="relative z-10 py-20 px-6 md:px-16 bg-slate-950/90 border-t border-white/10">
      <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl font-bold text-white mb-4">True Multi-Tenant Architecture</h2>
        <p class="text-slate-400 leading-relaxed">
          Every school registered on EduOS receives an isolated database environment and dedicated subdomain. Your student records, grades, and financial data remain completely separated from other schools on the platform.
        </p>
      </div>
    </section>

    <!-- Footer -->
    <footer class="relative z-10 py-8 px-6 text-center text-slate-500 text-sm border-t border-white/10 bg-slate-950">
      <p>&copy; 2026 EduOS Systems. Built with Laravel & Vue. All rights reserved.</p>
    </footer>

  </div>

  <script>
    const { createApp, ref } = Vue;

    createApp({
      setup() {
        const mobileMenuOpen = ref(false);

        const features = [
          {
            title: "Multi-Tenant Isolation",
            description: "Each school gets its own isolated database and custom subdomain (e.g., yourschool.eduos.com) ensuring total data privacy.",
            icon: "🏢"
          },
          {
            title: "Academics & Grading",
            description: "Effortlessly manage subject enrollment, continuous assessment, report card generation, and term transcripts.",
            icon: "📊"
          },
          {
            title: "Fee Management & Billing",
            description: "Automate fee structures, send digital invoices, track payment status, and generate financial summaries.",
            icon: "💳"
          },
          {
            title: "Real-Time Attendance",
            description: "Daily roll-call tracking for teachers with instant automated SMS or email notifications sent to parents.",
            icon: "✅"
          },
          {
            title: "Role-Based Access",
            description: "Granular permissions for School Admins, Teachers, Accountants, Students, and Parents.",
            icon: "🔒"
          },
          {
            title: "Cloud Infrastructure",
            description: "Built on robust Laravel backend and lightning-fast Vue frontend for a seamless experience on any device.",
            icon: "⚡"
          }
        ];

        return {
          mobileMenuOpen,
          features
        };
      }
    }).mount('#app');
  </script>
</body>
</html>