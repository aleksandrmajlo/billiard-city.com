{{--resources/views/home.blade.php--}}
@php
    $Required=1;
@endphp
@php
    function bcIcon(string $name, string $class = 'svg-icon'): string
    {
        $icons = [
            'phone' => '<svg class="'.$class.'" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.86 19.86 0 0 1 3.11 5.18 2 2 0 0 1 5.1 3h3a2 2 0 0 1 2 1.72c.12.86.31 1.7.57 2.5a2 2 0 0 1-.45 2.11L9 10.55a16 16 0 0 0 4.45 4.45l1.22-1.22a2 2 0 0 1 2.11-.45c.8.26 1.64.45 2.5.57A2 2 0 0 1 22 16.92Z"/></svg>',
            'calendar' => '<svg class="'.$class.'" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2v3M17 2v3M4 8h16M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/></svg>',
            'clock' => '<svg class="'.$class.'" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z"/><path d="M12 6v6l4 2"/></svg>',
            'email' => '<svg class="'.$class.'" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/><path d="m22 6-10 7L2 6"/></svg>',
            'map' => '<svg class="'.$class.'" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s7-5.33 7-12a7 7 0 1 0-14 0c0 6.67 7 12 7 12Z"/><path d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/></svg>',
            'chevron-down' => '<svg class="'.$class.'" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>',
            'facebook' => '<svg class="'.$class.'" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 8h2V4h-3a5 5 0 0 0-5 5v3H6v4h3v6h4v-6h3l1-4h-4V9a1 1 0 0 1 1-1Z"/></svg>',
            'twitter' => '<svg class="'.$class.'" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 5.8c-.7.3-1.5.5-2.3.6a4 4 0 0 0-7 3.6A11.4 11.4 0 0 1 4.3 5.7a4 4 0 0 0 1.2 5.3c-.6 0-1.2-.2-1.7-.5v.1a4 4 0 0 0 3.2 3.9c-.3.1-.7.1-1.1.1-.3 0-.5 0-.8-.1a4 4 0 0 0 3.8 2.8A8.1 8.1 0 0 1 3 19a11.4 11.4 0 0 0 17.6-9.6v-.5A8 8 0 0 0 22 5.8Z"/></svg>',
             'instagram' => '<svg class="'.$class.'" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><path d="M16 11.4a4 4 0 1 1-7.9 1.2 4 4 0 0 1 7.9-1.2Z"/><path d="M17.5 6.5h.01"/></svg>',
           'arrow-left' => '<svg class="'.$class.'" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>',
            'arrow-right' => '<svg class="'.$class.'" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>',
            'arrow-up' => '<svg class="'.$class.'" viewBox="0 0 24 24" aria-hidden="true"><path d="m18 15-6-6-6 6"/></svg>',
        ];

        return $icons[$name] ?? '';
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="wide wow-animation">
<head>
    <title>Billiard City - більярдний клуб</title>
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <meta name="google-site-verification" content="e3XIkE_-BNZK7mSbpe7Qw5SnFLFDAiecfVhW_adFAk0"/>
    <meta name="yandex-verification" content="85401b1b84cf2d3e"/>
    <meta name="facebook-domain-verification" content="bl8qz8slrdmzatgnfg6ezah122izk1"/>
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">

    {{-- Critical CSS для первого экрана --}}
    <style>
        body {
            margin: 0;
            font-family: "Open Sans", Arial, sans-serif;
            color: #fff;
            background: #111;
        }

        .page-header {
            position: relative;
            min-height: 100vh;
            background: #111 url("{{ asset('images/header.jpg') }}") center center / cover no-repeat;
        }

        .page-header::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .58);
        }

        .page-header > * {
            position: relative;
            z-index: 1;
        }

        .navigation {
            max-width: 1170px;
            margin: 0 auto;
            padding: 28px 15px 0;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .navigation-logo img {
            display: block;
            width: 250px;
            height: 89px;
        }

        .shell {
            max-width: 1170px;
            margin: 0 auto;
            padding-left: 15px;
            padding-right: 15px;
        }

        .range {
            display: flex;
            flex-wrap: wrap;
        }

        .range-md-around {
            justify-content: space-around;
        }

        h1 {
            margin: 0;
            font-family: Trocchi, Georgia, serif;
            font-size: 52px;
            line-height: .95;
            font-weight: 400;
            color: #fff;
        }

        .divider {
            width: 70px;
            height: 3px;
            margin: 24px 0;
            background: #e7c056;
            border: 0;
        }

        .text-big {
            font-size: 18px;
            line-height: 1.55;
        }

        .form-order {
            border: 5px solid #fff;
            padding: 34px;
            background: rgba(0, 0, 0, .18);
        }

        .form-group {
            position: relative;
            margin-bottom: 18px;
        }

        .form-control {
            width: 100%;
            height: 40px;
            background: transparent;
            border: 0;
            border-bottom: 1px solid rgba(255,255,255,.75);
            color: inherit;
        }
    </style>
    <link rel="preload"
          as="style"
          href="{{ asset('css/style.css?v=1.00.02') }}"
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="{{ asset('css/style.css?v=1.00.01') }}">
    </noscript>
    @vite([
    'resources/scss/billiard-city.scss',
    'resources/js/app.js'
    ])
</head>
<body class="mdi-yeast1111">
<div class="page text-center">
    <!-- HEADER -->
    <header class="page-header">
        <div class="navigation">
            <div class="navigation-inner">
                <a href="./" class="navigation-logo">
                    @php
                        $logoUrl = \App\Support\ImageOptimizer::publicPreview('images/logo.png', 250, 89);
                    @endphp
                    <img src="{{ $logoUrl }}"
                         loading="lazy"
                         decoding="async"
                         width="250"
                         height="89"
                         alt="Billiard City">
                </a>
            </div>
            <div class="navigation-contacts">
                <div class="media">
{{--                    <div class="media-left"><span class="icon fa-phone"></span></div>--}}
                    <div class="media-left">
                        <span class="icon">{!! bcIcon('phone') !!}</span>
                    </div>
                    <div class="media-body">
                        <p>Бронювання столів:</p><a href="callto:+380675748989">+38 067 574 89 89</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="shell">
            <div class="range range-xs-center range-md-around">
                <div class="cell-md-4 text-md-left section-lg-120 section-top-34 section-xs-top-60 section-md-top-0 section-lg-top-60 cell-xs-middle">
                    @php
                        $title = $hero->hero_title ?? '';
                        $title = str_replace('\\n', "\n", $title);
                        $lines = preg_split("/\r\n|\r|\n/", $title);
                        $lines = array_values(array_filter(array_map('trim', $lines), fn($l) => $l !== ''));
                    @endphp
                    @if(isset($lines[0]))
                        <h1 class="reveal-inline-block  ">{{ $lines[0] }}</h1>
                    @endif
                    @if(isset($lines[1]))
                        <h1 class="reveal-inline-block offset-md-top-10">{{ $lines[1] }}</h1>
                    @endif
                    <hr class="divider divider-md-left">
                    <p class="text-big">{!! nl2br(e($hero->hero_subtitle)) !!}</p>
                </div>
                {{-- Form start               --}}
                <a name="mailform"></a>
                <div class="offset-top-0 cell-sm-8 cell-md-5 cell-lg-4 section-lg-top-100 section-md-bottom-120 section-md-top-60 section-top-34 section-bottom-60">
                    <form data-form-output="form-output-global" data-form-type="order" method="post" action="{{route('send')}}"
                          class="rd-mailform text-left offset-md-left--30 form-order">
                        @csrf
                        @php
                            $bookingDate = now('Europe/Kyiv');
                            if ($bookingDate->hour >= 19) {
                                $bookingDate->addDay();
                            }
                            $defaultBookingDate = $bookingDate->format('Y-m-d');
                        @endphp
                        <div class="form-group">
{{--                            <span class="form-icon fa-calendar"></span>--}}
                            <span class="form-icon">{!! bcIcon('calendar') !!}</span>
                            <label for="datetime" class="form-label">День броні</label>
                            <input id="datetime"
                                   type="date"
                                   name="date"
                                   value="{{ $defaultBookingDate }}"
                                   min="{{ now('Europe/Kyiv')->format('Y-m-d') }}"
                                   required
                                   class="form-control"
                                   data-constraints="">
                        </div>
                        <div class="form-group">
{{--                            <span class="form-icon fa fa-clock-o"></span>--}}
                            <span class="form-icon">{!! bcIcon('clock') !!}</span>
                            <label for="start_time" class="form-label">Час початку броні</label>
                            <input id="start_time" type="time" name="start_time" required class="form-control" data-constraints="">
                        </div>
                        <div class="form-group">
{{--                            <span class="form-icon fa fa-clock-o"></span>--}}
                            <span class="form-icon">{!! bcIcon('clock') !!}</span>
                            <label for="end_time" class="form-label">Час кінця броні</label>
                            <input id="end_time" type="time" name="end_time" required class="form-control" data-constraints="">
                        </div>
                        <div class="form-group">
                            <input type="tel" class="form-control"
                                   id="phone_inp"/>
                            <input type="hidden" id="pnoneHidden" name="phone">
                        </div>
                        <div class="form-group">
{{--                            <span class="form-icon fa-envelope-o"></span>--}}
                            <span class="form-icon">{!! bcIcon('email') !!}</span>
                            <label for="contact-email" class="form-label">E-mail</label>
                            <input id="contact-email" type="email" name="email" data-constraints="" class="form-control">
                        </div>
                        <div class="form-group form-group-select">
                            <select name="table" id="table_select" class="form-control bc-native-select" required>
                                <option value="Американский">Американка</option>
                                <option value="Піраміда">Піраміда</option>
                                <option value="Снукер">Снукер</option>
                            </select>
                        </div>
                        <button type="submit" disabled class="btn btn-block" id="info_order_btn">Забронювати</button>
                        <div class="form-order-message" id="form_order_message" hidden></div>
                        {{--
                                                <div class="form-order__warning" role="alert">
                                                    <span class="form-order__warning-icon" aria-hidden="true">!</span>
                                                    <span class="form-order__warning-text">
                                Броні на <b>13, 14, 15 лютого</b> приймаються лише по телефону
                            </span>
                                                </div>
                          --}}
                        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                    </form>
                </div>
                {{-- Form end               --}}
            </div>
        </div>
    </header>
    <!-- MAIN CONTENT -->
    <main class="page-content">
        {{-- Welcome --}}
        <section class="bg-gray-light section-90">
            <div class="shell">
                <h2>Ласкаво просимо до нашого клубу!</h2>
                <div class="range counter-wrapper range-xs-center offset-top-25">
                    <div class="cell-md-3 cell-sm-5">
                        <div class="counter-divider offset-top-30 offset-md-top-0">
                            <div class="counter-subtitle">квадратних метрів</div>
                            <div data-from="0" data-to="400" class="counter"></div>
                        </div>
                        <div class="counter-title">Зона відпочинку</div>
                    </div>
                    <div class="cell-md-3 cell-sm-5">
                        <div>
                            <div data-from="0" data-to="7" class="counter"></div>
                            <div class="counter-title">Столів для піраміди</div>
                        </div>
                    </div>
                    <div class="cell-md-3 cell-sm-5">
                        <div class="counter-divider">
                            <div data-from="0" data-to="5" class="counter"></div>
                            <div class="counter-title">Американок</div>
                        </div>
                    </div>
                    <div class="cell-md-3 cell-sm-5">
                        <div class="counter-divider">
                            <div data-from="0" data-to="1" class="counter"></div>
                            <div class="counter-title">Снукер</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {{-- Ціни --}}
        @php
            $price = \App\Models\PriceSection::first();
        @endphp
        <section class="section-90">
            <div class="shell">
                <h2>{{ $price->heading }}</h2>
                <div class="range range-md-middle range-xs-center">
                    @foreach(($price->items ?? []) as $item)
                        <div class="{{ $item['cell_classes'] ?? 'cell-md-4 cell-sm-6 offset-top-30' }}">
                            <div class="pricing-box {{ $item['box_mod'] ?? '' }}">
                                <div class="pricing-box-title">{{ $item['box_title'] ?? '' }}</div>
                                <div class="pricing-box-panel">
                                    <div class="pricing-box-price">
                                        <span class="pricing-box-price-sub">Від</span>
                                        <span class="pricing-box-price-counter">{{ $item['price_from'] ?? '' }}</span>
                                        <span class="pricing-box-price-sup">{{ $item['price_sup'] ?? '/ ₴ год.' }}</span>
                                    </div>
                                </div>
                                <div class="pricing-box-body">
                                    <ul class="list-marked">
                                        @foreach(preg_split('/\r\n|\r|\n/', $item['features'] ?? '') as $feature)
                                            @if(trim($feature) !== '')
                                                <li>{{ $feature }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                    @if(!empty($item['btn_text']))
                                        <a href="{{ $item['btn_href'] ?? '#mailform' }}" class="btn-block btn btn-default">
                                            {{ $item['btn_text'] }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @php
            use Illuminate\Support\Facades\Storage;
            $gallery = \App\Models\GallerySection::first();
        @endphp
        @if($gallery)
            <section class="section-90 bg-warning context-dark">
                <div class="shell">
                    <h2>{{ $gallery->heading }}</h2>
                    <div data-photo-swipe-gallery="gallery" class="range">
                        @foreach(collect($gallery->items ?? [])->filter(fn($it) => !empty($it['src'])) as $item)
                            @php
                                $originalPath = asset($item['src'] ?? 'images/noimage.jpg');
                                $previewPath = \App\Support\ImageOptimizer::galleryPreview($item['src'] ?? 'images/noimage.jpg', 351, 220);
                                $size = $item['size'] ?? '1000x667';
                            @endphp
                            <div class="cell-sm-6 cell-md-4 offset-top-30">
                                <a data-photo-swipe-item
                                   data-size="{{ $size }}"
                                   href="{{ $originalPath }}"
                                   class="thumbnail">
                                    <img width="351" height="220"
                                         src="{{ $previewPath }}"
                                         loading="lazy"
                                         decoding="async"
                                         alt="{{ $item['alt'] ?? '' }}">
                                    <div class="caption">
                                        <div class="caption-overlay"></div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>

                </div>
            </section>
        @endif
        @php
            $reviews = \App\Models\ReviewSection::first();
        @endphp
        @if($reviews)
            <section class="section-90 reviews-section">
                <div class="shell">
                    <h2>{{ $reviews->heading }}</h2>
                    <div class="range range-xs-center">
                        <div class="cell-md-10">
                            <div data-items="1" data-loop="true" data-dots="true" data-nav="true" data-mouse-drag="false"
                                 class="owl-carousel owl-carousel-dots-warning owl-navigation">
                                @foreach(collect($reviews->items ?? [])->filter(fn($it) => !empty($it['text'])) as $item)
                                    @php
                                        $photoUrl = null;

                                        if (!empty($item['photo'])) {
                                            $filePath = public_path($item['photo']);

                                            if (file_exists($filePath)) {
                                                $photoUrl = \App\Support\ImageOptimizer::galleryPreview($item['photo'], 134, 134);
                                            }
                                        }
                                    @endphp

                                    <blockquote class="quote">
                                            @if($photoUrl)
                                                <img src="{{ $photoUrl }}"
                                                     width="134"
                                                     height="134"
                                                     loading="lazy"
                                                     decoding="async"
                                                     alt="{{ $item['author'] ?? '' }}"
                                                     class="img-responsive center-block img-circle">
                                            @endif
                                        @if(!empty($item['title']))
                                            <h5 class="text-bold">{{ $item['title'] }}</h5>
                                        @endif

                                        <p>“{!! nl2br(e($item['text'] ?? '')) !!}”</p>

                                        @if(!empty($item['author']))
                                            <p class="big text-sbold">
                                                <cite>{{ $item['author'] }}</cite>
                                            </p>
                                        @endif
                                    </blockquote>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </main>
    <!-- FOOTER -->
    <footer class="page-footer">
        <div class="shell">
            <div class="range text-md-left">
                <div class="cell-md-3 cell-sm-6">
                    <div class="footer-divider">
{{--                        <span class="icon icon-lg text-warning fa-phone"></span>--}}
                        <span class="icon icon-lg text-warning">{!! bcIcon('phone') !!}</span>
                        <p class="text-uppercase text-success footer-heading">Телефон</p>
                        <h6><a href="callto:+380675748989">+38 067 574 89 89</a></h6>
                    </div>
                </div>
                <div class="cell-md-3 cell-sm-6 offset-top-30 offset-sm-top-0">
                    <div class="footer-divider">
{{--                        <span class="icon icon-lg text-warning fa-map-marker"></span>--}}
                        <span class="icon icon-lg text-warning">{!! bcIcon('map') !!}</span>
                        <p class="text-uppercase text-success footer-heading">Адреса</p>
                        <p><a href="https://goo.gl/maps/xXAidtfJ4PGmKrJK7">вул. Героїв УПА, 77<br class="veil reveal-sm-block"> Львів</a></p>
                    </div>
                </div>
                <div class="cell-md-3 cell-sm-6 offset-top-30 offset-md-top-0">
                    <div class="footer-divider">
{{--                        <span class="icon icon-lg text-warning fa-envelope-o"></span>--}}
                        <span class="icon icon-lg text-warning">{!! bcIcon('email') !!}</span>
                        <p class="text-uppercase text-success footer-heading">E-mail</p>
                        <p><a href="mailto:admin@billiard-city.com">admin@billiard-city.com</a></p>
                    </div>
                </div>
                <div class="cell-md-3 cell-sm-6 offset-top-30 offset-md-top-0">
{{--                    <span class="icon icon-lg text-warning fa-clock-o"></span>--}}
                    <span class="icon icon-lg text-warning">{!! bcIcon('clock') !!}</span>
                    <p class="text-uppercase text-success footer-heading">Час роботи</p>
                    @php
                        $footer = \App\Models\FooterSettings::first();
                    @endphp
                    @if($footer)
                        <p>
                            {{ $footer->work_from ?? '' }}
                            <br class="veil reveal-sm-block">
                            {{ $footer->work_to ?? '' }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
        <div class="shell">
            <hr>
            <div class="range offset-top-0">
                <div class="cell-sm-5 text-sm-right cell-sm-push-1">
                    <ul class="list-inline">
                        <li>
                            <a href="https://www.facebook.com/BilliardCity/"
                               class="icon icon-circle bc-social-icon"
                               aria-label="Facebook">
                                {!! bcIcon('facebook') !!}
                            </a>
                        </li>
                        <li>
                            <a href="#"
                               class="icon icon-circle bc-social-icon"
                               aria-label="Twitter">
                                {!! bcIcon('twitter') !!}
                            </a>
                        </li>
                        <li>
                            <a href="#"
                               class="icon icon-circle bc-social-icon"
                               aria-label="Instagram">
                                {!! bcIcon('instagram') !!}
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="cell-sm-7 text-sm-left offset-top-10 offset-sm-top-0">
                    <p>&#169; <span id="copyright-year"></span> Billiard City. ПП «Модум». Всі права захищені. <a target="_blank" href="{{route('privacy')}}">Політика конфіденційності</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>
</div>

<!-- Global Mailform Output-->
<div id="form-output-global" class="snackbars"></div>
<!-- PhotoSwipe Gallery-->
<div tabindex="-1" role="dialog" aria-hidden="true" class="pswp">
    <div class="pswp__bg"></div>
    <div class="pswp__scroll-wrap">
        <div class="pswp__container">
            <div class="pswp__item"></div>
            <div class="pswp__item"></div>
            <div class="pswp__item"></div>
        </div>
        <div class="pswp__ui pswp__ui--hidden">
            <div class="pswp__top-bar">
                <div class="pswp__counter"></div>
                <button title="Закрити (Esc)" class="pswp__button pswp__button--close"></button>
                <button title="Поділитися" class="pswp__button pswp__button--share"></button>
                <button title="Перемкнути повний екран" class="pswp__button pswp__button--fs"></button>
                <button title="Збільшення / зменшення масштабу" class="pswp__button pswp__button--zoom"></button>
                <div class="pswp__preloader">
                    <div class="pswp__preloader__icn">
                        <div class="pswp__preloader__cut">
                            <div class="pswp__preloader__donut"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap">
                <div class="pswp__share-tooltip"></div>
            </div>
            <button title="Попередній (стрілка ліворуч)" class="pswp__button pswp__button--arrow--left"></button>
            <button title="Далі (стрілка праворуч)" class="pswp__button pswp__button--arrow--right"></button>
            <div class="pswp__caption">
                <div class="pswp__caption__cent"></div>
            </div>
        </div>
    </div>
</div>
<!-- Load Facebook SDK for JavaScript -->
<div id="fb-root"></div>
<script>
    window.fbAsyncInit = function() {
        FB.init({
            xfbml            : true,
            version          : 'v3.3'
        });
    };

    (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));</script>
<!-- Your customer chat code -->
<div class="fb-customerchat"
     attribution=setup_tool
     page_id="122439185162869"
     logged_in_greeting="Доброго дня! Чим ми можемо вам допомогти?"
     logged_out_greeting="Доброго дня! Чим ми можемо вам допомогти?">
</div>
</body>
</html>
