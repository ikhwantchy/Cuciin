{{-- Static Promo Banner - Single Banner Only --}}
@php
    $banner = \App\Models\PromoBanner::active()->ordered()->first();
@endphp

@if($banner)
<div class="promo-banner-container">
    <div class="promo-banner" style="background-image: url('{{ $banner->image_url }}');">
        <div class="promo-overlay">
            <div class="promo-content">
                <h2 class="promo-title">{{ $banner->title }}</h2>
                @if($banner->description)
                <p class="promo-description">{{ $banner->description }}</p>
                @endif
                @if($banner->cta_text && $banner->cta_link)
                <a href="{{ $banner->cta_link }}" class="promo-cta-btn">{{ $banner->cta_text }}</a>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .promo-banner-container {
        width: 100%;
        margin-bottom: 0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .promo-banner {
        width: 100%;
        height: 180px;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;
    }
    
    .promo-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to right, rgba(0, 0, 0, 0.5) 0%, rgba(0, 0, 0, 0.2) 50%, transparent 100%);
        display: flex;
        align-items: center;
        padding: 2rem;
    }
    
    .promo-content {
        max-width: 60%;
        color: white;
    }
    
    .promo-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: white;
        margin: 0 0 0.5rem 0;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        line-height: 1.2;
    }
    
    .promo-description {
        font-size: 1rem;
        color: white;
        margin: 0 0 1rem 0;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        line-height: 1.4;
    }
    
    .promo-cta-btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #005ef7, #0066ff);
        color: white;
        border-radius: 25px;
        text-decoration: none;
        font-size: 0.9375rem;
        font-weight: 700;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(10, 36, 114, 0.4);
    }
    
    .promo-cta-btn:hover {
        background: linear-gradient(135deg, #0052d9, #1a3470);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(10, 36, 114, 0.6);
    }
    
    /* Mobile Responsive */
    @media (max-width: 768px) {
        .promo-banner-container {
            border-radius: 12px;
        }
        
        .promo-banner {
            height: 160px;
        }
        
        .promo-overlay {
            padding: 1.5rem;
        }
        
        .promo-content {
            max-width: 70%;
        }
        
        .promo-title {
            font-size: 1.25rem;
        }
        
        .promo-description {
            font-size: 0.875rem;
        }
        
        .promo-cta-btn {
            padding: 0.625rem 1.25rem;
            font-size: 0.875rem;
        }
    }
    
    @media (max-width: 480px) {
        .promo-banner {
            height: 140px;
        }
        
        .promo-overlay {
            padding: 1rem;
        }
        
        .promo-content {
            max-width: 80%;
        }
        
        .promo-title {
            font-size: 1.125rem;
        }
        
        .promo-description {
            font-size: 0.8125rem;
            margin-bottom: 0.75rem;
        }
        
        .promo-cta-btn {
            padding: 0.5rem 1rem;
            font-size: 0.8125rem;
        }
    }
</style>
@endif
