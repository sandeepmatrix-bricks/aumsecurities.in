@extends('layouts.app')
@section('title', 'Wealth Builder Funds – Long-Term Mutual Fund Investments | AUM Securities')

@section('meta_description', 'Explore Wealth Builder Funds designed for long-term capital appreciation through diversified equity and debt exposure. Ideal for investors focused on steady wealth growth.')

@section('meta')
    <meta name="description" content="Explore Wealth Builder Funds designed for long-term capital appreciation through diversified equity and debt exposure. Ideal for investors focused on steady wealth growth.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    				    Wealth Builder Funds
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a href="{{ route('mutual_funds') }}">Mutual Funds</a></li>
    						<li><a>Wealth Builder Funds</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    <section class="trading-section sec-pad invest-guru-sec">
    	<div class="container">
    	    <h1>Wealth Builder Funds</h1>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('multi_cap_funds') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Wealth Builder/multi cap funds.png')}}" alt="Multi-cap mutual funds icon representing diversified equity across market caps"></div>
    						<p>Multi-Cap Funds</p>
    						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">
                                    <rect width="28" height="28" fill="#C4C4C4"></rect>
                                </mask>
                                <g mask="url(#mask0_4243_171381)">
                                    <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>
                                </g>
                            </svg>
    					</div>
    				</a>
    			</div>
    			
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('flexi_cap_funds') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Wealth Builder/flexi cap funds.png')}}" alt="Flexi-cap funds icon showing flexible equity allocation across market categories."></div>
    						<p>Flexi-Cap Funds</p>
    						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">
                                    <rect width="28" height="28" fill="#C4C4C4"></rect>
                                </mask>
                                <g mask="url(#mask0_4243_171381)">
                                    <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>
                                </g>
                            </svg>
    					</div>
    				</a>
    			</div>
    			
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('hybrid_funds') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Wealth Builder/hybrid funds.png')}}" alt="Hybrid mutual funds icon representing balanced equity and debt allocation."></div>
    						<p>Hybrid Funds</p>
    						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">
                                    <rect width="28" height="28" fill="#C4C4C4"></rect>
                                </mask>
                                <g mask="url(#mask0_4243_171381)">
                                    <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>
                                </g>
                            </svg>
    					</div>
    				</a>
    			</div>
    		</div>
    	</div>
    </section>
    <section class="CTA-sec">
        <div class="container">
            <div class="row">
                <h4>Get in touch with our expert financial advisors for your investment and insurance requirements.</h4>
                <h4><img src="{{asset('public/frontend/images/investguru/telephone.png')}}"/>Number: +91 8355843430</h4>
                <h4><img src="{{asset('public/frontend/images/investguru/big-envelope.png')}}"/>Support Email: info@aumsecurities.in</h4>
            </div>
        </div>
    </section>
@endsection