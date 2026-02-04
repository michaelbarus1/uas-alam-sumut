<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    {{-- LOGIKA SEO DINAMIS --}}
    @php $seo = \App\Models\SettingSeo::first(); @endphp
    <title>{{ $seo->meta_title ?? 'Warta Alam Sumut | Michael' }}</title>
    <meta name="description" content="{{ $seo->meta_description ?? 'Informasi Konservasi dan Kekayaan Alam Sumatra Utara' }}">
    <meta name="keywords" content="{{ $seo->keywords ?? 'wisata alam, sumatera utara, danau toba' }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .nav-border { border-bottom: 3px solid #059669; }
        .hero-nature { background: linear-gradient(to bottom, #f0fdf4, #ffffff); }
        .img-card { transition: all 0.5s ease; }
        .img-card:hover { transform: scale(1.05); filter: grayscale(0); }
        /* Style tambahan untuk Slider */
        .banner-gradient { background: linear-gradient(to top, rgba(6, 78, 59, 0.8), transparent); }
    </style>
</head>
<body class="bg-[#FCFDFD] text-[#111827]">
    {{-- NAVBAR --}}
    <nav class="bg-white sticky top-0 z-50 nav-border p-5 shadow-sm">
        <div class="container mx-auto flex justify-between items-center px-4 lg:px-20">
            <div class="flex items-center">
                <h1 class="text-2xl font-black tracking-widest uppercase text-emerald-900">
                    Warta<span class="text-emerald-600"> Alam Sumut</span>
                </h1>
            </div>
            <div class="flex items-center space-x-8 text-xs font-black uppercase tracking-tighter">
                <a href="/" class="{{ !request('category') ? 'text-emerald-600' : 'text-gray-500 hover:text-emerald-600' }}">Beranda</a>
                <div class="relative group">
                    <button class="text-gray-500 group-hover:text-emerald-600 outline-none">Kategori</button>
                    <div class="absolute right-0 mt-3 w-52 bg-white border-2 border-emerald-600 rounded-lg shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                        <div class="py-1">
                            @foreach($categories as $cat)
                                <a href="/?category={{ $cat->slug }}" class="block px-6 py-3 text-[10px] hover:bg-emerald-50 hover:text-emerald-600 border-b last:border-0 border-gray-100 italic font-bold">
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <header class="hero-nature pt-24 pb-16 text-center">
        <div class="container mx-auto px-4">
            <h2 class="text-6xl lg:text-8xl font-black mb-6 tracking-tighter text-emerald-900 leading-none">
                Lestari <br> <span class="bg-clip-text text-transparent bg-gradient-to-r from-emerald-600 to-teal-500">Bumi Melayu</span>
            </h2>
            <p class="text-emerald-800/70 max-w-2xl mx-auto text-lg font-semibold italic">
                Pusat informasi konservasi hutan dan satwa liar Sumatra Utara bersama <strong>Michael</strong>.
            </p>
        </div>
    </header>

    {{-- SECTION BANNER SLIDER (TAMBAHAN BARU) --}}
    <section class="container mx-auto px-4 lg:px-20 mb-16">
        <div class="relative overflow-hidden rounded-3xl shadow-2xl h-[500px] bg-emerald-100">
            @php $banners = \App\Models\Banner::where('is_active', true)->get(); @endphp
            @forelse($banners as $bnr)
                <div class="absolute inset-0">
                    <img src="{{ asset('storage/' . $bnr->image) }}" class="w-full h-full object-cover" alt="{{ $bnr->title }}">
                    <div class="absolute inset-0 banner-gradient flex items-end p-12">
                        <div class="text-white">
                            <span class="text-xs font-bold uppercase tracking-[0.3em] mb-2 block text-emerald-300">Highlight Destinasi</span>
                            <h3 class="text-4xl font-black italic uppercase tracking-tighter">{{ $bnr->title }}</h3>
                        </div>
                    </div>
                </div>
            @empty
                <div class="flex items-center justify-center h-full text-emerald-800 italic font-bold">
                    Banner belum diaktifkan di Admin.
                </div>
            @endforelse
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <main class="container mx-auto pb-32 px-4 lg:px-20">
        <div class="flex justify-between items-center mb-10 border-b-2 border-emerald-900/10 pb-4">
            <h3 class="text-xl font-black uppercase tracking-widest text-emerald-900 italic">Laporan Terbaru</h3>
            <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest">Wilayah Sumatra Utara</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
            @forelse($posts as $post)
                <article class="bg-white border-b-4 border-emerald-600 shadow-xl overflow-hidden hover:-translate-y-2 transition-transform duration-300">
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" 
                             class="w-full h-64 object-cover grayscale img-card" 
                             alt="{{ $post->title }}">
                    @else
                        <div class="w-full h-64 bg-gray-200 flex items-center justify-center italic text-gray-400">Gambar Tidak Tersedia</div>
                    @endif

                    <div class="p-8">
                        <span class="bg-emerald-600 text-white px-3 py-1 text-[9px] font-black uppercase tracking-widest rounded-sm">
                            {{ $post->category->name ?? 'Alam' }}
                        </span>
                        <h4 class="text-2xl font-black my-5 leading-tight text-emerald-900 uppercase italic">
                            <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
                        </h4>
                        <p class="text-emerald-800/60 text-sm mb-8 font-medium leading-relaxed">
                            {{ Str::limit(strip_tags($post->content), 110) }}
                        </p>
                        <a href="{{ route('post.show', $post->slug) }}" class="inline-block bg-emerald-900 text-white px-6 py-3 text-[10px] font-black uppercase tracking-widest hover:bg-emerald-700 transition">
                            Lihat Laporan Lengkap
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full py-20 text-center border-2 border-dashed border-emerald-200">
                    <p class="text-emerald-900 font-bold italic">Arsip data alam Sumatra Utara belum tersedia.</p>
                </div>
            @endforelse
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-emerald-950 text-emerald-500 py-16">
        <div class="container mx-auto text-center px-4">
            <h3 class="text-2xl font-black uppercase tracking-[0.5em] mb-4 text-white">Warta Alam Sumut</h3>
            <div class="w-20 h-1 bg-emerald-500 mx-auto mb-8"></div>
            <p class="text-[10px] font-bold uppercase tracking-widest">&copy; 2026 Michael | Dokumentasi Proyek Lingkungan Sumatra Utara</p>
        </div>
    </footer>
</body>
</html>