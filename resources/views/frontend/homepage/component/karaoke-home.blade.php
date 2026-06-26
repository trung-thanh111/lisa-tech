<section class="industrial-hero-banner">
    <div class="hero-background"
        style="background-image: url('{{ $slides['hero-slider']['item'][0]['image'] ?? '' }}');">
    </div>

    <div class="container">
        <div class="hero-content-wrapper">
            <div class="hero-text-area">
                @if (isset($widgets['hero-content']) && $widgets['hero-content']->object)
                    @php
                        $heroContent = $widgets['hero-content']->object->first();
                        $heroLang = $heroContent->languages->first();
                        $heroName = $heroLang->name ?? 'Giải pháp điều khiển & thiết bị công nghiệp';
                        $heroDesc = $heroLang->description ?? '';
                        $buttons = json_decode($heroContent->album ?? '[]', true);
                        $titleParts = explode('&', $heroName, 2);
                        $titlePart1 = $titleParts[0] ?? '';
                        $titlePart2 = isset($titleParts[1]) ? trim($titleParts[1]) : '';
                        $titlePart2Parts = explode('cho', $titlePart2, 2);
                    @endphp
                    <h1 class="hero-title">
                        <span class="text-blue">{{ trim($titlePart1) }}&</span><br>
                        <span class="text-orange highlight-underline">{{ trim($titlePart2Parts[0] ?? '') }}</span><br>
                        <span class="text-blue sub-title">cho
                            {{ trim($titlePart2Parts[1] ?? 'bán lẻ, phân phối và dự án') }}</span>
                    </h1>

                    <p class="hero-description">
                        {!! nl2br($heroDesc) !!}
                    </p>

                    <div class="hero-actions">
                        @if (!empty($buttons))
                            @foreach ($buttons as $button)
                                <a href="{{ $button['url'] ?? '#' }}"
                                    class="btn {{ $loop->first ? 'btn-primary-blue' : 'btn-primary-orange' }}">
                                    <i class="fa {{ $button['icon'] ?? 'fa-paper-plane' }}"></i>
                                    {{ $button['label'] ?? '' }}
                                </a>
                            @endforeach
                        @endif
                    </div>

                    @php
                        $features = $widgets['hero-content']->object->skip(1)->take(3);
                    @endphp
                    <div class="hero-features">
                        @foreach ($features as $index => $feature)
                            @php $fLang = $feature->languages->first(); @endphp
                            <div class="feature-item">
                                <i class="fa {{ $feature->icon ?? 'fa-check-circle' }}"></i>
                                <span>{!! $fLang->name ?? '' !!}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="hero-image-area">
                @if (isset($widgets['hero-center']) &&
                        !empty($widgets['hero-center']->album) &&
                        isset($widgets['hero-center']->album[0]['image']))
                    <img src="{{ $widgets['hero-center']->album[0]['image'] }}" alt="Giải pháp karaoke"
                        class="products-img">
                @endif
            </div>

            @if (isset($widgets['hero-sidebar']) && !empty($widgets['hero-sidebar']->album))
                <div class="hero-category-card">
                    <h3 class="card-title">{{ $widgets['hero-sidebar']->name ?? 'Tìm nhanh danh mục' }}</h3>
                    <ul class="category-list">
                        @foreach ($widgets['hero-sidebar']->album as $menu)
                            <li>
                                <a href="{{ $menu['canonical'] ?? '#' }}">
                                    @if (!empty($menu['icon']) && strpos($menu['icon'], 'fa-') === 0)
                                        <i class="{{ $menu['icon'] }}"></i>
                                    @else
                                        <svg class="category-icon-default" width="18" height="18"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z">
                                            </path>
                                        </svg>
                                    @endif
                                    {{ $menu['name'] ?? '' }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <a href="#" class="btn btn-full-blue">Xem tất cả danh mục</a>
                </div>
            @endif

        </div>
    </div>
</section>

<!-- Slider Section -->
@if (isset($slides['hero-slider']['item']) && count($slides['hero-slider']['item']) > 0)
    <section class="hero-slider">
        <div class="slider-container">
            <div class="slider-wrapper">
                @foreach ($slides['hero-slider']['item'] as $slide)
                    <div class="slide" style="background-image: url('{{ $slide['image'] ?? '' }}');">
                        <div class="slide-content">
                            <h3>{{ $slide['name'] ?? '' }}</h3>
                            <p>{{ $slide['description'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="slider-pagination"></div>
        </div>
    </section>
@endif

<section class="customer-type">
    <div class="customer-type__container">
        @if (isset($widgets['customer-types']) && $widgets['customer-types']->object)
            @foreach ($widgets['customer-types']->object as $index => $customerType)
                @php
                    $link = is_array($customerType->album ?? [])
                        ? $customerType->album[0] ?? []
                        : (json_decode($customerType->album ?? '{}', true) ?:
                        []);
                    $isActive = $index === 1;
                    $ctLang = $customerType->languages->first();
                    $customerTypeName = $ctLang->name ?? '';
                    $customerTypeDesc = $ctLang->description ?? '';
                @endphp
                <a href="{{ $link['link'] ?? '#' }}"
                    class="customer-type__item {{ $isActive ? 'customer-type__item--active' : '' }}">
                    <div class="customer-type__icon">
                        <i class="fa {{ $customerType->icon ?? 'fa-star' }}"></i>
                    </div>

                    <div class="customer-type__content">
                        <h3>{{ $customerTypeName }}</h3>
                        <p>{!! nl2br($customerTypeDesc) !!}</p>

                        <span class="customer-type__link">
                            {{ $index === 0 ? 'Mua Ngay' : ($index === 1 ? 'Trở Thành Đối Tác' : 'Tìm Giải Pháp') }}
                            <i class="fa fa-arrow-right"></i>
                        </span>
                    </div>
                </a>
            @endforeach
        @endif
    </div>
</section>

<section class="product-category">
    <div class="uk-container uk-container-center">
        <div class="product-category__heading">
            <h2 class="product-category__title">
                {{ $widgets['product-categories']->name ?? 'Danh Mục Sản Phẩm' }}
            </h2>

            <a href="#" class="product-category__view-all">
                Xem Tất Cả Danh Mục
                <i class="fa fa-arrow-right"></i>
            </a>
        </div>

        <div class="product-category__grid">
            @php
                $productCatWidget = $widgets['product-categories'] ?? null;
                $widgetAlbum = $productCatWidget && is_array($productCatWidget->album ?? []) ? $productCatWidget->album : [];
                $defaultIcon = $widgetAlbum['icon'] ?? 'frontend/resources/img/icon-default.svg';
                $defaultProduct = $widgetAlbum['product'] ?? 'frontend/resources/img/product-default.png';
            @endphp

            @if ($productCatWidget && $productCatWidget->object)
                @foreach ($productCatWidget->object as $productCat)
                    @php
                        $pcLang = $productCat->languages->first();
                    @endphp
                    <a href="{{ $pcLang->canonical ?? '#' }}" class="product-category__card">
                        <div class="product-category__icon">
                            <img src="{{ asset($defaultIcon) }}" alt="{{ $pcLang->name ?? '' }}">
                        </div>

                        <h3>
                            {{ $pcLang->name ?? '' }}
                        </h3>

                        <p>
                            {{ $pcLang->description ?? '' }}
                        </p>

                        <div class="product-category__image">
                            <img src="{{ asset($defaultProduct) }}" alt="">
                        </div>
                    </a>
                @endforeach
            @endif
        </div>
    </div>
</section>

<section class="solutions-section">
    <div class="uk-container uk-container-center">

        <div class="solutions-header">
            <h2 class="title">{{ $widgets['solutions']->name ?? 'Giải Pháp & Lĩnh Vực' }}</h2>
            <a href="#" class="view-all">Xem Tất Cả Danh Mục &rarr;</a>
        </div>

        <div class="solutions-grid">
            @if (isset($widgets['solutions']) && !empty($widgets['solutions']->album))
                @foreach ($widgets['solutions']->album as $solution)
                    <a href="#" class="solution-card">
                        @if (!empty($solution['image']))
                            <img src="{{ $solution['image'] }}" alt="{{ $solution['name'] ?? '' }}" class="icon">
                        @else
                            <div class="icon-placeholder">
                                <i class="fa {{ $solution['icon'] ?? 'fa-star' }}"></i>
                            </div>
                        @endif
                        <h3 class="name">{{ $solution['name'] ?? '' }}</h3>
                    </a>
                @endforeach
            @elseif (isset($widgets['solutions']) && $widgets['solutions']->object)
                @foreach ($widgets['solutions']->object as $solution)
                    @php $sLang = $solution->languages->first(); @endphp
                    <a href="#" class="solution-card">
                        <img src="{{ $solution->icon ?? 'path/to/default-icon.svg' }}" alt="{{ $sLang->name ?? '' }}"
                            class="icon">
                        <h3 class="name">{{ $sLang->name ?? '' }}</h3>
                    </a>
                @endforeach
            @endif
        </div>
    </div>
</section>

<section class="products-section">
    <div class="uk-container uk-container-center">
        <div class="products-header">
            <h2 class="title">{{ $widgets['featured-products']->name ?? 'Sản Phẩm Nổi Bật' }}</h2>
            <a href="#" class="view-all">Xem Tất Cả Danh Mục &rarr;</a>
        </div>

        <div class="products-carousel">
            <button class="nav-btn prev">&larr;</button>

            <div class="products-grid">
                @if (isset($widgets['featured-products']) && $widgets['featured-products']->object)
                    @foreach ($widgets['featured-products']->object as $product)
                        @php $pLang = $product->languages->first(); @endphp
                        <div class="product-card">
                            <img src="{{ $product->image ?? 'path/to/product.png' }}" alt="{{ $pLang->name ?? '' }}"
                                class="product-img">
                            <h3 class="product-title">{{ $pLang->name ?? '' }}</h3>
                            <ul class="product-features">
                                @if (!empty($pLang->description))
                                    @foreach (explode("\n", $pLang->description) as $feature)
                                        <li>{{ trim($feature) }}</li>
                                    @endforeach
                                @endif
                            </ul>
                            <div class="card-actions">
                                <a href="{{ $pLang->canonical ?? '#' }}" class="btn-detail">Xem chi
                                    tiết</a>
                                <a href="#contact" class="btn-contact">Liên hệ</a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <button class="nav-btn next">&rarr;</button>
        </div>
    </div>
</section>

<section class="services-section">
    <div class="uk-container uk-container-center">
        <h2 class="section-title">{{ $widgets['services']->name ?? 'Dịch Vụ & Tư Vấn' }}</h2>
        <div class="services-grid">
            @if (isset($widgets['services']) && !empty($widgets['services']->album))
                @foreach ($widgets['services']->album as $service)
                    <div class="service-card">
                        <div class="service-icon"><i class="fa {{ $service['icon'] ?? 'fa-cog' }}"></i></div>
                        <div class="service-text">{!! nl2br($service['name'] ?? '') !!}</div>
                    </div>
                @endforeach
            @elseif (isset($widgets['services']) && $widgets['services']->object)
                @foreach ($widgets['services']->object as $service)
                    @php $sLang = $service->languages->first(); @endphp
                    <div class="service-card">
                        <div class="service-icon"><i class="fa {{ $service->icon ?? 'fa-cog' }}"></i></div>
                        <div class="service-text">{!! nl2br($sLang->name ?? '') !!}</div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

<section class="contact-section">
    <div class="uk-container uk-container-center">
        <div class="contact-wrapper">
            <div class="contact-info">
                <h2>Liên Hệ Tư Vấn & Báo Giá</h2>
                <p>Lisatech luôn sẵn sàng đồng hành cùng bạn!</p>
                <ul class="check-list">
                    <li><i class="fa fa-check"></i> Tư vấn giải pháp phù hợp</li>
                    <li><i class="fa fa-check"></i> Báo giá nhanh chóng</li>
                    <li><i class="fa fa-check"></i> Hỗ trợ kỹ thuật tận tâm</li>
                </ul>
                <div class="contact-methods">
                    <div class="method-item">
                        <div class="icon-circle"><i class="fa fa-phone"></i></div>
                        <div class="method-text">
                            <span>Hotline:</span>
                            <strong>{{ $system['homepage_phone'] ?? '024 7309 9997' }}</strong>
                        </div>
                    </div>
                    <div class="method-item">
                        <div class="icon-circle icon-zalo">Zalo</div>
                        <div class="method-text">
                            <strong>Chat Zalo ngay!</strong>
                        </div>
                    </div>
                </div>
            </div>

            <form class="contact-form" action="#" method="POST">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>Họ và tên*</label>
                        <input type="text" name="name" placeholder="Vui lòng nhập họ tên" required>
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại*</label>
                        <input type="tel" name="phone" placeholder="Vui lòng nhập số điện thoại" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Email*</label>
                    <input type="email" name="email" placeholder="Vui lòng nhập email" required>
                </div>
                <div class="form-group">
                    <label>Nội dung*</label>
                    <textarea name="message" placeholder="Yêu cầu / nội dung cần tư vấn" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn-submit">Gửi Yêu Cầu</button>
                <p class="form-note">Phản hồi trong vòng 15 phút!</p>
            </form>
        </div>
    </div>
</section>

<section class="why-lisatech">
    <div class="uk-container uk-container-center">
        <h2 class="section-title">{{ $widgets['why-lisatech']->name ?? 'Vì Sao Chọn Lisatech?' }}</h2>
        <div class="why-grid">
            @if (isset($widgets['why-lisatech']) && !empty($widgets['why-lisatech']->album))
                @foreach ($widgets['why-lisatech']->album as $reason)
                    <div class="why-item">
                        <i class="fa {{ $reason['icon'] ?? 'fa-star' }}"></i>
                        <p>{!! nl2br($reason['name'] ?? '') !!}</p>
                    </div>
                @endforeach
            @elseif (isset($widgets['why-lisatech']) && $widgets['why-lisatech']->object)
                @foreach ($widgets['why-lisatech']->object as $reason)
                    @php $rLang = $reason->languages->first(); @endphp
                    <div class="why-item">
                        <i class="fa {{ $reason->icon ?? 'fa-star' }}"></i>
                        <p>{!! nl2br($rLang->name ?? '') !!}</p>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

<section class="news-section">
    <div class="uk-container uk-container-center">
        <div class="news-section__header">
            <h2 class="news-section__title">
                {{ $widgets['news']->name ?? 'Tin Tức & Insights' }}
            </h2>

            <a href="{{ route('post.index') }}" class="news-section__view-all">
                Xem Tất Bài Viết
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>

        <div class="news-grid">
            @if (isset($widgets['news']) && $widgets['news']->object)
                @foreach ($widgets['news']->object as $news)
                    @php $nLang = $news->languages->first(); @endphp
                    <article class="news-card">
                        <div class="news-card__content">
                            <span class="news-card__category">
                                {{ $nLang->description ?? 'Tin tức' }}
                            </span>

                            <h3 class="news-card__title">
                                {{ $nLang->name ?? '' }}
                            </h3>

                            <div class="news-card__footer">
                                <span class="news-card__date">
                                    {{ isset($news->updated_at) ? date('d/m/Y', strtotime($news->updated_at)) : date('d/m/Y') }}
                                </span>

                                <a href="{{ $nLang->canonical ?? '#' }}" class="news-card__more">
                                    Đọc Thêm
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <div class="news-card__image">
                            <img src="{{ $news->image ?? 'https://picsum.photos/600/380' }}"
                                alt="{{ $nLang->name ?? '' }}">
                        </div>
                    </article>
                @endforeach
            @endif
        </div>
    </div>
</section>
