@extends('layouts.app')
@section('title', 'AUM Securities: Trusted Indian Stock Broker & Discount Broker in India')

@section('meta_description', 'AUM Securities is one of India’s trusted stock brokers, providing seamless trading, expert guidance, and affordable discount brokerage services for investors across the country.')

@section('meta')
    <meta name="description" content="AUM Securities is one of India’s trusted stock brokers, providing seamless trading, expert guidance, and affordable discount brokerage services for investors across the country.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        About Us
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>About Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="platform-style-two alternat-2">
        <div class="pattern-layer" style="background-image: url({{asset('public/frontend/images/shape/shape-42.png')}});"></div>
        <div class="container">
            <div class="upper-box">
                <div class="row align-items-center clearfix">
                    <div class="col-lg-9 col-md-12 col-sm-12 content-column">
                        <div class="content-box">
                            <div class="sec-title">
                                <!-- <span class="sub-title">About Us</span> -->
                                <h2>Redefining <span>Investing</span> in India</h2>
                            </div>
                            <div class="text-box">
                                <p>Welcome to AUM Securities, where innovation meets integrity in the world of stock
                                    trading. As a dynamic startup in the heart of India, we offer a refreshing
                                    outlook on financial markets, transforming how you handle
                                    investments and trades. At AUM, we believe in empowering every investor with the
                                    right resources and opportunities needed to thrive in the stock market.
                                </p>
                            </div>
                            <ul class="download-list clearfix">
                                <li>
                                    <div class="icon-box"><img src="{{asset('public/frontend/images/icons/vision.gif')}}"></div>
                                    <div class="link-box">
                                        <span>Our Vision</span>
                                        <p>AUM envisions a future where every investor, from novice to seasoned, can
                                            confidently achieve their financial goals with our expert guidance and
                                            cutting-edge technology. Our commitment to integrity, transparency,
                                            and excellence will set new standards in the industry, fostering
                                            long-term relationships built on trust and reliability.
                                        </p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-sm-12 image-column">
                        <div class="image-box">
                            <figure class="image"><img src="{{asset('public/frontend/images/resource/mobile-shape.png')}}" alt="">
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="trading-section sec-pad">
        <div class="container">
            <div class="sec-title centred light">
                <h2><span>Why AUM </span></h2>
            </div>
            <div class="row clearfix">
                <div class="col-lg-6 col-md-6 col-sm-12 trading-block">
                    <div class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
                        data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box"><img src="{{asset('public/frontend/images/resource/technology.png')}}" alt="">
                                Cutting-edge Technology
                            </div>
                            <div class="text">
                                <p>Our state-of-the-art trading platform is built on cutting-edge technology,
                                    providing you with real-time market data, advanced charting tools, and seamless
                                    execution of trades. Stay ahead of the market trends and make
                                    informed decisions with AUM.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 trading-block">
                    <div class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
                        data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box"><img src="{{asset('public/frontend/images/resource/settings.png')}}" alt=""> Educational
                                Resources
                            </div>
                            <div class="text">
                                <p>Knowledge is power, and at AUM, we empower our clients with educational resources
                                    to enhance their understanding of the financial markets. From beginner guides to
                                    advanced trading strategies, we provide the tools you
                                    need to make informed investment decisions.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 trading-block">
                    <div class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
                        data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box"><img src="{{asset('public/frontend/images/resource/connection.png')}}" alt="">
                                Continuous Improvement
                            </div>
                            <div class="text">
                                <p>We recognize the dynamic nature of financial markets. Our mission involves a
                                    commitment to continuous learning, adaptation, and improvement. By staying agile
                                    and responsive to market trends, we aim to deliver value
                                    that exceeds expectations.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 trading-block">
                    <div class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
                        data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box"><img src="{{asset('public/frontend/images/resource/customer-support.png')}}" alt="">
                                Dedicated Customer Support
                            </div>
                            <div class="text">
                                <p>We understand that navigating the stock market can be challenging. Our dedicated
                                    customer support team is here to assist you at every step, ensuring a smooth and
                                    hassle-free experience with AUM.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection