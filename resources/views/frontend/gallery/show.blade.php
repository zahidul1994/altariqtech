@extends('frontend.layouts.app')

@push('css')
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
    .nav-for-slider .swiper-slide {
        cursor: pointer;
        margin-right: 0 !important;
        transition: all 0.3s ease;
    }
    .swiper-wrapper {
        height: auto;
    }
    .nav-for-slider .swiper-slide img {
        border: 2px solid transparent;
        border-radius: 28px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .nav-for-slider .swiper-slide-thumb-active img {
        border-color: #6366f1;
        transform: scale(1.02);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
    }
    
    /* Lightbox Styling */
    .lightbox {
        display: none;
        position: fixed;
        z-index: 9999;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        overflow: hidden;
        background-color: rgba(0, 0, 0, 0.92);
        backdrop-filter: blur(8px);
        align-items: center;
        justify-content: center;
    }
    .lightbox-image {
        display: block;
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
        border-radius: 1rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        animation: zoomIn 0.3s ease-out;
    }
    @keyframes zoomIn {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .close {
        color: #fff;
        font-size: 3rem;
        position: absolute;
        top: 1.5rem;
        right: 2rem;
        cursor: pointer;
        transition: all 0.2s ease;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(4px);
    }
    .close:hover {
        background: rgba(255,255,255,0.2);
        transform: scale(1.05);
    }
    
    /* Gallery hover effect */
    .gallery-image {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }
    .gallery-image:hover {
        transform: scale(1.02);
        box-shadow: 0 20px 30px -15px rgba(0, 0, 0, 0.2);
    }
    
    /* Custom thumbnails scrollbar for vertical layout */
    .nav-for-slider .swiper-wrapper {
        transition-timing-function: cubic-bezier(0.2, 0.9, 0.4, 1.1);
    }
    
    /* Responsive adjustments */
    @media (max-width: 1280px) {
        .nav-for-slider .swiper-slide {
            height: 100px !important;
        }
        .nav-for-slider .swiper-slide img {
            border-radius: 20px;
        }
    }
    @media (max-width: 640px) {
        .nav-for-slider .swiper-slide {
            height: 80px !important;
        }
        .close {
            top: 1rem;
            right: 1rem;
            font-size: 2rem;
        }
    }
    
    /* Glass card effect for info panel */
    .gallery-stats-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    .dark .gallery-stats-card {
        background: rgba(15, 23, 42, 0.7);
        border-color: rgba(255, 255, 255, 0.05);
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50/30 to-purple-50/30 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950 pb-20 relative overflow-hidden">
    
    <!-- Decorative blobs -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-purple-300/20 dark:bg-purple-500/5 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-300/20 dark:bg-blue-500/5 rounded-full blur-3xl translate-x-1/2 translate-y-1/2 pointer-events-none"></div>

    <section class="py-16 md:py-24 relative z-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            
            <!-- Header Section with Title, Description and Views -->
            <div class="mb-12 md:mb-16 text-center">
                <div class="inline-flex items-center gap-2 bg-white/50 dark:bg-gray-800/50 backdrop-blur-sm rounded-full px-4 py-1.5 mb-4 shadow-sm">
                    <span class="text-indigo-600 dark:text-indigo-400 text-sm font-medium">📸 Our Moments</span>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold bg-gradient-to-r from-gray-900 via-indigo-800 to-purple-800 dark:from-white dark:via-indigo-300 dark:to-purple-300 bg-clip-text text-transparent mb-4">
                    {{ $gallery['title'] ?? $gallery->title ?? 'Artistic Gallery' }}
                </h1>
                
                @if(isset($gallery['introduction']) && ($gallery['introduction'] ?? $gallery->introduction))
                    <p class="text-gray-600 dark:text-gray-300 text-lg md:text-xl max-w-3xl mx-auto leading-relaxed">
                        {{ $gallery['introduction'] ?? $gallery->introduction }}
                    </p>
                @endif
                
                <div class="flex flex-wrap items-center justify-center gap-4 mt-5">
                    @if(isset($gallery['views']))
                        <div class="flex items-center gap-1.5 bg-white/60 dark:bg-gray-800/60 rounded-full px-4 py-1.5 shadow-sm">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ number_format($gallery['views'] ?? $gallery->views ?? 0) }} views</span>
                        </div>
                    @endif
                    @if(isset($gallery['description']) && ($gallery['description'] ?? $gallery->description))
                        <div class="max-w-2xl text-gray-500 dark:text-gray-400 text-sm italic">
                            {!! Str::limit(strip_tags($gallery['description'] ?? $gallery->description), 120) !!}
                        </div>
                    @endif
                </div>
            </div>

            @php
                // Prepare all unique image URLs from photo and images JSON field
                $imageUrls = [];
                
                // Get main photo
                $mainPhoto = $gallery['photo'] ?? $gallery->photo ?? null;
                if ($mainPhoto) {
                    $imageUrls[] = $mainPhoto;
                }
                
                // Get additional images from 'images' JSON field
                $imagesRaw = $gallery['images'] ?? $gallery->images ?? null;
                if ($imagesRaw) {
                    $decoded = is_string($imagesRaw) ? json_decode($imagesRaw, true) : $imagesRaw;
                    if (is_array($decoded)) {
                        foreach ($decoded as $img) {
                            if ($img && !in_array($img, $imageUrls)) {
                                $imageUrls[] = $img;
                            }
                        }
                    }
                }
                
                // Fallback if no images at all (beautify placeholder)
                if (empty($imageUrls)) {
                    $imageUrls = ['https://placehold.co/1200x800/6366f1/white?text=No+Images+Yet'];
                }
            @endphp

            <!-- Gallery Slider Section -->
            <div class="flex flex-col-reverse xl:flex-row gap-8 mt-8">
                <!-- Main Swiper Container -->
                <div class="xl:w-[calc(100%-160px)] w-full gallery">
                    <div class="swiper main-slide-carousel swiper-container relative rounded-3xl shadow-2xl overflow-hidden group">
                        <div class="swiper-wrapper">
                            @foreach($imageUrls as $index => $imgUrl)
                            <div class="swiper-slide">
                                <div class="relative w-full h-[400px] md:h-[550px] xl:h-[627px] overflow-hidden bg-gray-100 dark:bg-gray-800 rounded-3xl">
                                    <img 
                                        src="{{ $imgUrl }}" 
                                        alt="Gallery image {{ $index+1 }} - {{ $gallery['title'] ?? 'Gallery' }}" 
                                        class="gallery-image w-full h-full object-cover transition-all duration-700"
                                        loading="lazy"
                                    />
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none rounded-3xl"></div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <!-- Optional navigation arrows (beautiful) -->
                        <div class="swiper-button-prev !w-10 !h-10 !bg-white/80 dark:!bg-gray-800/80 !rounded-full !backdrop-blur-sm shadow-md after:!text-lg after:!font-bold text-indigo-600 hover:!bg-white transition-all"></div>
                        <div class="swiper-button-next !w-10 !h-10 !bg-white/80 dark:!bg-gray-800/80 !rounded-full !backdrop-blur-sm shadow-md after:!text-lg after:!font-bold text-indigo-600 hover:!bg-white transition-all"></div>
                        <!-- Pagination dots -->
                        <div class="swiper-pagination !bottom-4"></div>
                    </div>
                </div>
                
                <!-- Thumbnail Navigation (vertical on desktop, horizontal on mobile) -->
                <div class="xl:w-[140px] w-full">
                    <div class="nav-for-slider">
                        <div class="swiper-wrapper justify-center xl:flex-col gap-3 md:gap-4">
                            @foreach($imageUrls as $index => $thumbUrl)
                            <div class="swiper-slide thumbs-slide !w-[100px] md:!w-[120px] xl:!w-full !h-[90px] md:!h-[110px] xl:!h-[130px] transition-all duration-300">
                                <img 
                                    src="{{ $thumbUrl }}" 
                                    alt="Thumbnail {{ $index+1 }}" 
                                    class="w-full h-full rounded-2xl object-cover border-2 border-transparent shadow-md hover:shadow-xl transition-all duration-300"
                                />
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Extended Gallery Description (if full description exists) -->
            @if(isset($gallery['description']) && ($gallery['description'] ?? $gallery->description))
            <div class="mt-12 p-6 rounded-2xl gallery-stats-card shadow-lg border border-white/20">
                <div class="flex items-start gap-3">
                    <div class="text-indigo-500 mt-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="prose prose-sm dark:prose-invert max-w-none">
                        {!! $gallery['description'] ?? $gallery->description !!}
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Meta keywords showcase (optional beauty) -->
            @if(isset($gallery['keyword']) && ($gallery['keyword'] ?? $gallery->keyword))
            <div class="mt-8 flex flex-wrap gap-2 justify-center">
                @foreach(explode(',', ($gallery['keyword'] ?? $gallery->keyword)) as $tag)
                    <span class="px-3 py-1 text-xs font-medium bg-white/50 dark:bg-gray-800/50 backdrop-blur-sm rounded-full text-indigo-700 dark:text-indigo-300 shadow-sm">#{{ trim($tag) }}</span>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- Lightbox Component -->
    <div class="lightbox" id="lightbox">
        <span class="close" id="close">&times;</span>
        <img src="" alt="Lightbox view" class="lightbox-image" id="lightbox-image">
    </div>
</div>
@endsection

@push('js')
<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize thumbnail swiper
        const swiperThumbs = new Swiper(".nav-for-slider", {
            loop: {{ count($imageUrls) > 1 ? 'true' : 'false' }},
            spaceBetween: 16,
            slidesPerView: 'auto',
            centeredSlides: false,
            watchSlidesProgress: true,
            direction: window.innerWidth >= 1280 ? 'vertical' : 'horizontal',
            breakpoints: {
                0: {
                    direction: 'horizontal',
                    spaceBetween: 12,
                },
                1280: {
                    direction: 'vertical',
                    spaceBetween: 18,
                }
            }
        });
        
        // Initialize main swiper with thumbs
        const swiperMain = new Swiper(".main-slide-carousel", {
            slidesPerView: 1,
            effect: "fade",
            fadeEffect: { crossFade: true },
            loop: {{ count($imageUrls) > 1 ? 'true' : 'false' }},
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
                dynamicBullets: true,
            },
            thumbs: {
                swiper: swiperThumbs,
            },
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            keyboard: {
                enabled: true,
                onlyInViewport: true,
            },
        });
        
        // Lightbox functionality for dynamic gallery images
        const galleryContainer = document.querySelector('.gallery');
        const lightbox = document.getElementById('lightbox');
        const lightboxImage = document.getElementById('lightbox-image');
        const closeButton = document.getElementById('close');
        
        // Use event delegation because images might be inside swiper slides
        galleryContainer.addEventListener('click', (e) => {
            const targetImg = e.target.closest('.gallery-image');
            if (targetImg && targetImg.src) {
                e.preventDefault();
                lightboxImage.src = targetImg.src;
                lightbox.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        });
        
        // Close lightbox
        function closeLightbox() {
            lightbox.style.display = 'none';
            document.body.style.overflow = '';
        }
        
        closeButton.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });
        
        // Keyboard support
        document.addEventListener('keydown', (e) => {
            if (lightbox.style.display === 'flex' && e.key === 'Escape') {
                closeLightbox();
            }
        });
        
        // Adjust thumbnail direction on window resize
        let resizeTimeout;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(function() {
                const newDirection = window.innerWidth >= 1280 ? 'vertical' : 'horizontal';
                if (swiperThumbs.params.direction !== newDirection) {
                    swiperThumbs.changeDirection(newDirection);
                }
            }, 150);
        });
        
        // Add subtle animation for first load
        const mainSwiperSlides = document.querySelectorAll('.main-slide-carousel .swiper-slide');
        if (mainSwiperSlides.length) {
            mainSwiperSlides.forEach(slide => {
                slide.style.opacity = '0';
                setTimeout(() => {
                    slide.style.transition = 'opacity 0.5s ease';
                    slide.style.opacity = '1';
                }, 100);
            });
        }
    });
</script>
@endpush