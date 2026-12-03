<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>document.documentElement.classList.add('js')</script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                colors: {
                    brand: { 50:'#D2E6C3', 100:'#BDD9AA', 200:'#A3CB8B', 300:'#86B86A', 400:'#6FAE4C', 500:'#4F9130', 600:'#3F7A25', 700:'#2F5F20', 800:'#21451A', 900:'#142B10' },
                    gold: { 300:'#E9CF9B', 400:'#D4AF6A', 500:'#BF9449', 600:'#9C7634' },
                    canvas: '#BFDAAE',
                    ivory: '#DDEBD1',
                    mint: '#EAF4E1',
                },
                fontFamily: {
                    display: ['"Playfair Display"', 'ui-serif', 'Georgia', 'serif'],
                    sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'sans-serif'],
                },
                boxShadow: {
                    soft: '0 1px 2px rgba(20,43,16,.06), 0 18px 40px -24px rgba(20,43,16,.40)',
                    lift: '0 2px 4px rgba(20,43,16,.08), 0 28px 50px -26px rgba(20,43,16,.55)',
                    glass: '0 24px 60px -24px rgba(20,43,16,.55)',
                },
            } },
        }
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .inp { @apply w-full rounded-xl border border-brand-200 bg-mint px-4 py-3 text-sm text-brand-900 shadow-inner shadow-brand-900/5 transition placeholder:text-brand-300 focus:border-brand-500 focus:bg-white/60 focus:outline-none focus:ring-4 focus:ring-brand-500/20; }
            .lbl { @apply mb-1.5 block text-xs font-bold uppercase tracking-wider text-brand-700; }
            .btn { @apply inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-brand-500 disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:translate-y-0; }
            .btn-primary { @apply bg-gradient-to-br from-brand-600 to-brand-900 text-white hover:from-brand-700 hover:to-brand-900; }
            .btn-sun { @apply bg-gradient-to-br from-gold-300 to-gold-500 text-brand-900 hover:from-gold-300 hover:to-gold-400; }
            .btn-ghost { @apply border border-brand-300 bg-mint/70 text-brand-800 hover:bg-mint; }
            .btn-danger { @apply bg-rose-600 text-white hover:bg-rose-700; }
            .panel { @apply rounded-2xl border border-brand-200/80 bg-ivory/90 p-5 shadow-soft sm:p-6; }
            .th { @apply px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-brand-700; }
            .td { @apply px-4 py-3 text-sm; }
            .eyebrow { @apply inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-gold-600; }
            .eyebrow::before { content: ''; @apply h-px w-8 bg-gold-500; }
            .section-title { @apply mt-2 font-display text-3xl font-bold leading-tight text-brand-900 sm:text-4xl; }
            .glass { @apply border border-white/50 bg-ivory/75 shadow-glass backdrop-blur-xl; }
        }
    </style>
    <style>
        body {
            background-color: #BFDAAE;
            background-image:
                radial-gradient(900px 480px at 88% -4%, rgba(212,175,106,.22), transparent 62%),
                radial-gradient(800px 520px at -8% 18%, rgba(233,244,225,.45), transparent 62%),
                linear-gradient(180deg, #CCE2BD 0%, #B6D4A2 100%);
            background-attachment: fixed;
        }
        .keytag { background: #DDEBD1; border: 1px solid #A3CB8B; border-radius: 1.25rem; box-shadow: 0 1px 2px rgba(20,43,16,.06), 0 18px 40px -24px rgba(20,43,16,.40); transition: box-shadow .3s ease, border-color .3s ease, transform .3s ease; }
        .keytag:target { border-color: #6FAE4C; box-shadow: 0 0 0 4px rgba(111,174,76,.35), 0 18px 40px -24px rgba(20,43,16,.40); }
        .js .reveal { opacity: 0; translate: 0 22px; transition: opacity .7s ease, translate .7s cubic-bezier(.2,.7,.2,1), transform .3s ease, box-shadow .3s ease; transition-delay: var(--d, 0s), var(--d, 0s), 0s, 0s; }
        .js .reveal.in { opacity: 1; translate: 0 0; }
        @keyframes float-slow { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        .float-slow { animation: float-slow 6s ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .js .reveal { opacity: 1; translate: none; transition: none; }
            .float-slow { animation: none; }
        }
        ::selection { background: #D4AF6A; color: #142B10; }
    </style>
    @stack('head')
</head>
<body class="bg-canvas font-sans text-brand-900 antialiased">
    @yield('body')
    <script>
        (function () {
            var els = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('in'); }); return; }
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            els.forEach(function (e) { io.observe(e); });
        })();
    </script>
</body>
</html>
