@props(['banners' => [], 'interval' => 5000])

@if (count($banners))
<section class="bc" data-carousel data-interval="{{ $interval }}"
         aria-roledescription="carousel" aria-label="Promo dan info toko">

    <div class="bc-track" tabindex="0">
        @foreach ($banners as $i => $banner)
            <div class="bc-slide" role="group" aria-roledescription="slide"
                 aria-label="{{ $i + 1 }} dari {{ count($banners) }}">
                <a href="{{ url($banner['url']) }}">
                    <img src="{{ asset($banner['image']) }}" alt="{{ $banner['alt'] }}"
                         width="1600" height="800" draggable="false"
                         @if ($i > 0) loading="lazy" @endif>
                </a>
            </div>
        @endforeach
    </div>

    @if (count($banners) > 1)
    <div class="bc-bar">
        <div class="bc-dots">
            @foreach ($banners as $i => $banner)
                <button type="button" class="bc-dot" aria-label="Banner {{ $i + 1 }}"
                        aria-current="{{ $i === 0 ? 'true' : 'false' }}"></button>
            @endforeach
        </div>
        <div class="bc-actions">
            <button type="button" class="bc-btn" data-toggle aria-label="Jeda geser otomatis" aria-pressed="false">
                <svg class="i-pause" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
                <svg class="i-play" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
            </button>
            <button type="button" class="bc-btn" data-prev aria-label="Banner sebelumnya">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
            </button>
            <button type="button" class="bc-btn" data-next aria-label="Banner berikutnya">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>
    @endif
</section>
@endif