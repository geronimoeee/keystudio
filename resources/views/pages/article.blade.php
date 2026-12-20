@extends('layouts.app', ['title' => $article->title . ' – Key Studio'])
@section('content')
    <style>
        .article-content h1,
        .article-content h2,
        .article-content h3,
        .article-content h4 {
            font-weight: 900;
            color: #111827;
            text-transform: uppercase;
            letter-spacing: -0.02em;
            margin-top: 2rem;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .article-content h2 {
            font-size: 1.75rem;
            border-left: 6px solid #facc15;
            padding-left: 0.75rem;
        }

        .article-content h3 {
            font-size: 1.35rem;
            color: #1f2937;
        }

        .article-content p {
            margin-bottom: 1.5rem;
            line-height: 1.85;
            color: #374151;
        }

        .article-content ul,
        .article-content ol {
            margin-bottom: 1.5rem;
            padding-left: 1.5rem;
        }

        .article-content ul {
            list-style-type: square;
        }

        .article-content ol {
            list-style-type: decimal;
        }

        .article-content li {
            margin-bottom: 0.5rem;
            line-height: 1.7;
            color: #374151;
        }

        .article-content blockquote {
            border-left: 6px solid #000000;
            background-color: #fefce8;
            padding: 1.25rem 1.5rem;
            margin: 1.75rem 0;
            font-style: italic;
            font-weight: 600;
            color: #1f2937;
            box-shadow: 4px 4px 0px 0px #000000;
        }

        .article-content code {
            background-color: #f3f4f6;
            color: #b91c1c;
            padding: 0.2rem 0.4rem;
            border-radius: 0.25rem;
            font-size: 0.875em;
            font-family: monospace;
            font-weight: 700;
            border: 1px solid #e5e7eb;
        }

        .article-content pre {
            background-color: #111827;
            color: #f9fafb;
            padding: 1.25rem;
            border-radius: 0.5rem;
            overflow-x: auto;
            margin: 1.75rem 0;
            border: 3px solid #000000;
            box-shadow: 4px 4px 0px 0px #000000;
        }

        .article-content pre code {
            background-color: transparent;
            color: inherit;
            padding: 0;
            border: none;
            font-weight: normal;
        }

        .article-content img {
            max-width: 100%;
            height: auto;
            border: 3px solid #000000;
            margin: 2rem auto;
            box-shadow: 6px 6px 0px 0px #000000;
            display: block;
        }

        .article-content iframe {
            max-width: 100%;
            border: 3px solid #000000;
            margin: 2rem auto;
            box-shadow: 6px 6px 0px 0px #000000;
        }

        .article-content a {
            color: #2563eb;
            text-decoration: underline;
            font-weight: 700;
        }

        .article-content a:hover {
            color: #1d4ed8;
            background-color: #fef08a;
        }
    </style>
    <div x-data="{
        progress: 0,
        copied: false,
        copyUrl() {
            navigator.clipboard.writeText(window.location.href);
            this.copied = true;
            setTimeout(() => this.copied = false, 3000);
        }
    }" x-init="window.addEventListener('scroll', () => {
        let winScroll = document.documentElement.scrollTop || document.body.scrollTop;
        let height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        progress = height > 0 ? (winScroll / height) * 100 : 0;
    })"
        class="min-h-screen bg-[#fafafa] font-sans text-gray-900 selection:bg-yellow-400 selection:text-black">
        <div class="fixed top-0 left-0 h-1.5 bg-black z-50 transition-all duration-150" :style="'width: ' + progress + '%;'">
            <div class="h-full bg-gradient-to-r from-yellow-400 via-amber-300 to-yellow-400"></div>
        </div>
        <div x-show="copied" x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4"
            class="fixed bottom-6 right-6 z-50 bg-black text-yellow-400 border-2 border-white px-5 py-3.5 shadow-[6px_6px_0px_0px_#000] font-black text-sm flex items-center gap-3"
            style="display: none;">
            <i class="fa-solid fa-circle-check text-green-400 text-lg"></i>
            <span>Tautan artikel berhasil disalin ke clipboard!</span>
        </div>
        <div class="bg-white border-b-2 border-black">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
                <nav
                    class="flex items-center gap-2 text-xs md:text-sm font-bold text-gray-600 overflow-x-auto whitespace-nowrap">
                    <a href="/" class="hover:text-black transition-colors">Home</a>
                    <span class="text-gray-300">/</span>
                    <a href="/articles" class="hover:text-black transition-colors">Artikel</a>
                    <span class="text-gray-300">/</span>
                    <span class="bg-yellow-100 text-black px-2 py-0.5 border border-black font-black uppercase text-[11px]">
                        Tutorial
                    </span>
                    <span class="text-gray-300 hidden sm:inline">/</span>
                    <span class="text-gray-900 font-bold truncate max-w-xs hidden sm:inline">
                        {{ $article->title }}
                    </span>
                </nav>
                <a href="/articles"
                    class="inline-flex items-center gap-1.5 text-xs font-black uppercase text-black hover:text-yellow-600 transition-colors shrink-0 ml-4">
                    <i class="fa-solid fa-arrow-left"></i> Semua Artikel
                </a>
            </div>
        </div>
        <article class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16">
            <header class="mb-10">
                <div class="flex flex-wrap items-center gap-3 mb-6">
                    <span
                        class="bg-yellow-400 text-black font-black uppercase text-xs px-3.5 py-1.5 border-2 border-black shadow-[3px_3px_0px_0px_#000]">
                        {{ $article->category }}
                    </span>
                    <div class="flex items-center gap-3 ml-auto text-xs font-bold text-gray-500">
                        <span class="flex items-center gap-1.5">
                            <i class="fa-regular fa-clock text-yellow-600"></i> {{ $article->minutes() }} Menit Baca
                        </span>
                        <span>•</span>
                        <span class="flex items-center gap-1.5">
                            <i class="fa-regular fa-eye text-blue-600"></i> {{ number_format($article->views) }} Views
                        </span>
                    </div>
                </div>
                <h1
                    class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black uppercase text-gray-900 tracking-tight leading-[1.1] mb-6">
                    {{ $article->title }}</h1>
                <p
                    class="text-lg md:text-xl font-semibold text-gray-600 leading-relaxed border-l-4 border-yellow-400 pl-4 py-1 mb-8 bg-yellow-50/50">
                    {{ $article->excerpt }}</p>
                <div
                    class="bg-white border-3 border-black p-4 sm:p-5 shadow-[5px_5px_0px_0px_#000] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <img src="https://ui-avatars.com/api/?name=Key&amp;background=random" alt="Key"
                            class="w-12 h-12 rounded-full border-2 border-black object-cover shadow-[2px_2px_0px_0px_#000]">
                        <div>
                            <h4 class="font-black text-sm md:text-base text-gray-900 leading-tight uppercase">Key</h4>
                            <p class="text-xs font-bold text-gray-500">Owner Key Studio •
                                {{ $article->created_at->translatedFormat('d F Y') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-black uppercase text-gray-400 mr-1 hidden md:inline">Bagikan:</span>
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title) }}+-+{{ urlencode(url()->current()) }}"
                            target="_blank" title="Share WhatsApp"
                            class="w-9 h-9 bg-[#25D366] text-white border-2 border-black flex items-center justify-center font-bold text-sm shadow-[2px_2px_0px_0px_#000] hover:-translate-y-0.5 hover:shadow-[3px_3px_0px_0px_#000] transition-all">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}"
                            target="_blank" title="Share X / Twitter"
                            class="w-9 h-9 bg-black text-white border-2 border-black flex items-center justify-center font-bold text-sm shadow-[2px_2px_0px_0px_#000] hover:-translate-y-0.5 hover:shadow-[3px_3px_0px_0px_#000] transition-all">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                            target="_blank" title="Share LinkedIn"
                            class="w-9 h-9 bg-[#0A66C2] text-white border-2 border-black flex items-center justify-center font-bold text-sm shadow-[2px_2px_0px_0px_#000] hover:-translate-y-0.5 hover:shadow-[3px_3px_0px_0px_#000] transition-all">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                        <button @click="copyUrl()" title="Salin Tautan Artikel"
                            class="w-9 h-9 bg-yellow-400 text-black border-2 border-black flex items-center justify-center font-bold text-sm shadow-[2px_2px_0px_0px_#000] hover:-translate-y-0.5 hover:shadow-[3px_3px_0px_0px_#000] transition-all">
                            <i class="fa-solid fa-link"></i>
                        </button>
                    </div>
                </div>
            </header>
            <div class="mb-12">
                <div class="bg-white border-4 border-black p-2 sm:p-3 shadow-[8px_8px_0px_0px_#000] overflow-hidden">
                    <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}"
                        class="w-full aspect-[16/9] object-cover border-2 border-black">
                </div>
            </div>
            <div class="bg-white border-4 border-black p-6 sm:p-10 md:p-14 shadow-[8px_8px_0px_0px_#000] mb-12">
                <div class="article-content max-w-none text-gray-900 leading-relaxed text-base sm:text-lg">
                    <div class="whitespace-pre-line">{{ $article->body }}</div>
                </div>
            </div>
            <div
                class="bg-yellow-400 border-4 border-black p-6 sm:p-8 shadow-[8px_8px_0px_0px_#000] mb-12 flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <h4 class="font-black text-xl uppercase text-black leading-tight">Menemukan Artikel Ini Bermanfaat?</h4>
                    <p class="text-sm font-bold text-gray-800 mt-1">Bagikan wawasan dan artikel ini ke jaringan sosial Anda!
                    </p>
                </div>
                <div class="flex flex-wrap gap-3 items-center">
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title) }}+-+{{ urlencode(url()->current()) }}"
                        target="_blank"
                        class="px-4 py-2.5 bg-[#25D366] text-white border-2 border-black font-black uppercase text-xs shadow-[3px_3px_0px_0px_#000] hover:-translate-y-0.5 hover:shadow-[4px_4px_0px_0px_#000] transition-all flex items-center gap-2">
                        <i class="fa-brands fa-whatsapp text-sm"></i> WhatsApp
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}"
                        target="_blank"
                        class="px-4 py-2.5 bg-black text-white border-2 border-black font-black uppercase text-xs shadow-[3px_3px_0px_0px_#000] hover:-translate-y-0.5 hover:shadow-[4px_4px_0px_0px_#000] transition-all flex items-center gap-2">
                        <i class="fa-brands fa-x-twitter text-sm"></i> Twitter / X
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                        target="_blank"
                        class="px-4 py-2.5 bg-[#0A66C2] text-white border-2 border-black font-black uppercase text-xs shadow-[3px_3px_0px_0px_#000] hover:-translate-y-0.5 hover:shadow-[4px_4px_0px_0px_#000] transition-all flex items-center gap-2">
                        <i class="fa-brands fa-linkedin-in text-sm"></i> LinkedIn
                    </a>
                    <a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->title) }}"
                        target="_blank"
                        class="px-4 py-2.5 bg-[#229ED9] text-white border-2 border-black font-black uppercase text-xs shadow-[3px_3px_0px_0px_#000] hover:-translate-y-0.5 hover:shadow-[4px_4px_0px_0px_#000] transition-all flex items-center gap-2">
                        <i class="fa-brands fa-telegram text-sm"></i> Telegram
                    </a>
                    <button @click="copyUrl()"
                        class="px-4 py-2.5 bg-white text-black border-2 border-black font-black uppercase text-xs shadow-[3px_3px_0px_0px_#000] hover:-translate-y-0.5 hover:shadow-[4px_4px_0px_0px_#000] transition-all flex items-center gap-2">
                        <i class="fa-solid fa-copy text-sm"></i> <span x-text="copied ? 'Tersalin!' : 'Salin Link'"></span>
                    </button>
                </div>
            </div>
            <div
                class="bg-white border-4 border-black p-6 sm:p-8 shadow-[8px_8px_0px_0px_#000] mb-16 flex flex-col sm:flex-row items-center sm:items-start gap-6">
                <img src="https://ui-avatars.com/api/?name=Key&amp;background=random" alt="Key"
                    class="w-20 h-20 rounded-full border-4 border-black object-cover shadow-[4px_4px_0px_0px_#000] shrink-0">
                <div>
                    <span
                        class="text-[10px] font-black uppercase bg-black text-yellow-400 px-2 py-0.5 border border-black mb-2 inline-block">
                        Tentang Penulis
                    </span>
                    <h4 class="text-xl font-black uppercase text-gray-900">Key</h4>
                    <p class="text-xs font-bold text-gray-500 mb-3">Owner Key Studio</p>
                    <p class="text-sm font-medium text-gray-700 leading-relaxed">
                        Pemilik hub dan penulis artikel di Key Studio.
                    </p>
                </div>
            </div>
            @if ($related->isNotEmpty())
                <section class="mt-16">
                    <div class="flex items-center justify-between mb-8 pb-4 border-b-4 border-black">
                        <h3 class="text-2xl sm:text-3xl font-black uppercase text-gray-900 flex items-center gap-3">
                            <i class="fa-solid fa-bookmark text-yellow-500"></i> Artikel Terkait Lainnya
                        </h3>
                        <a href="/articles" class="text-xs font-black uppercase text-black hover:text-blue-600">
                            Lihat Semua <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        @foreach ($related as $o)
                            <a href="/articles/{{ $o->slug }}"
                                class="group bg-white border-3 border-black shadow-[6px_6px_0px_0px_#000] hover:-translate-y-1.5 hover:shadow-[10px_10px_0px_0px_#000] transition-all flex flex-col overflow-hidden">
                                <div class="aspect-[16/9] bg-black border-b-3 border-black overflow-hidden relative">
                                    <img src="{{ $o->imageUrl() }}" alt="{{ $o->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    <span
                                        class="absolute top-2 left-2 bg-yellow-400 text-black font-black uppercase text-[10px] px-2 py-0.5 border border-black">
                                        {{ $o->category }}
                                    </span>
                                </div>
                                <div class="p-4 flex flex-col flex-1">
                                    <h4
                                        class="font-black text-sm uppercase leading-snug group-hover:text-blue-600 line-clamp-2 mb-2">
                                        {{ $o->title }}</h4>
                                    <div
                                        class="mt-auto pt-3 border-t border-gray-100 flex items-center justify-between text-[11px] font-bold text-gray-400">
                                        <span>{{ $o->created_at->translatedFormat('d M Y') }}</span>
                                        <span><i class="fa-regular fa-eye"></i> {{ $o->views }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </article>
        <style>
            .article-content h1,
            .article-content h2,
            .article-content h3,
            .article-content h4 {
                font-weight: 900;
                color: #111827;
                text-transform: uppercase;
                letter-spacing: -0.02em;
                margin-top: 2rem;
                margin-bottom: 1rem;
                line-height: 1.2;
            }

            .article-content h2 {
                font-size: 1.75rem;
                border-left: 6px solid #facc15;
                padding-left: 0.75rem;
            }

            .article-content h3 {
                font-size: 1.35rem;
                color: #1f2937;
            }

            .article-content p {
                margin-bottom: 1.5rem;
                line-height: 1.85;
                color: #374151;
            }

            .article-content ul,
            .article-content ol {
                margin-bottom: 1.5rem;
                padding-left: 1.5rem;
            }

            .article-content ul {
                list-style-type: square;
            }

            .article-content ol {
                list-style-type: decimal;
            }

            .article-content li {
                margin-bottom: 0.5rem;
                line-height: 1.7;
                color: #374151;
            }

            .article-content blockquote {
                border-left: 6px solid #000000;
                background-color: #fefce8;
                padding: 1.25rem 1.5rem;
                margin: 1.75rem 0;
                font-style: italic;
                font-weight: 600;
                color: #1f2937;
                box-shadow: 4px 4px 0px 0px #000000;
            }

            .article-content code {
                background-color: #f3f4f6;
                color: #b91c1c;
                padding: 0.2rem 0.4rem;
                border-radius: 0.25rem;
                font-size: 0.875em;
                font-family: monospace;
                font-weight: 700;
                border: 1px solid #e5e7eb;
            }

            .article-content pre {
                background-color: #111827;
                color: #f9fafb;
                padding: 1.25rem;
                border-radius: 0.5rem;
                overflow-x: auto;
                margin: 1.75rem 0;
                border: 3px solid #000000;
                box-shadow: 4px 4px 0px 0px #000000;
            }

            .article-content pre code {
                background-color: transparent;
                color: inherit;
                padding: 0;
                border: none;
                font-weight: normal;
            }

            .article-content img {
                max-width: 100%;
                height: auto;
                border: 3px solid #000000;
                margin: 2rem auto;
                box-shadow: 6px 6px 0px 0px #000000;
                display: block;
            }

            .article-content iframe {
                max-width: 100%;
                border: 3px solid #000000;
                margin: 2rem auto;
                box-shadow: 6px 6px 0px 0px #000000;
            }

            .article-content a {
                color: #2563eb;
                text-decoration: underline;
                font-weight: 700;
            }

            .article-content a:hover {
                color: #1d4ed8;
                background-color: #fef08a;
            }
        </style>
    </div>
@endsection
