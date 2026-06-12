@extends('layouts.app')

@section('title', 'Online Equity Trading in India | NSE & BSE Stock Trading – AUM Securities')

@section('meta_description', 'Start online stock trading with AUM Securities. Explore Indian equity markets, trade NSE & BSE shares, and use tools built for both beginners and active traders.')

@section('meta')
    <meta name="description" content="Start online stock trading with AUM Securities. Explore Indian equity markets, trade NSE & BSE shares, and use tools built for both beginners and active traders.">
@endsection
@section('content')


    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					Equity
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>Equity</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    

    
    <section class="trading-section sec-pad invest-guru-sec">
            <h1 style="margin-top:10px; margin-left:80px; margin-bottom:30px;">Equity Market Insights & Stock Investing Tools</h1>
    	<div class="container">
    		<div class="sec-title light mb-3">
    			<h2><span><a href="{{ route('top_gainers_and_losers') }}"> Price Analysis</span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('top_gainers_and_losers') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Gainers & Losers.png')}}" alt="Gainers and losers icon showing top rising and falling stocks."></div>
    						<p>Gainers & Losers</p>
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
    				<a href="{{ route('outperformers_and_underperformers') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Out & Under Performers.png')}}" alt="Outperformers and underperformers icon showing top and lagging stocks"></div>
    						<p>Out & Under Performers</p>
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
    				<a href="{{ route('nse_bse_buyers_and_sellers') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Buyers & Sellers.png')}}" alt="Buyers and sellers icon showing market demand and supply activity."></div>
    						<p>Only Buyers & Sellers</p>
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
    				<a href="{{ route('highest_lowest_stock_price') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Highs & Lows.png')}}" alt=""></div>
    						<p>Highs & Lows</p>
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
    				<a href="{{ route('advances_and_declines') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Advances & Declines.png')}}" alt="Advances and declines icon showing market breadth and stock movement."></div>
    						<p>Advances & Declines</p>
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
    				<a href="{{ route('five_days_up_and_down') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/5 days.png')}}" alt=""></div>
    						<p>5 Days Up/Down</p>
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
    				<a href="{{ route('historical_returns_stock_price') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Historical Returns.png')}}" alt="Historical stock returns icon showing past performance trends"></div>
    						<p>Historical Returns</p>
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
    		<div class="sec-title light mb-3">
    			<h2><span> <a href="{{ route('nse_bse_active_volume_analysis') }}"> Volume Analysis</span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('nse_bse_active_volume_analysis') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    					    <div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Most Active.png')}}" alt="Most active stocks icon indicating high trading volume and activity."></div>
    						<p>Most Active</p>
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
    				<a href="{{ route('nse_bse_block_deals') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Block Deals.png')}}" alt="Block deals icon representing large-volume transactions in the equity market"></div>
    						<p>Block Deals</p>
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
    				<a href="{{ route('nse_bse_bulk_deals') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Bulk deal.png')}}" alt="Bulk deal icon showing large-volume stock transactions on exchanges."></div>
    						<p>Bulk Deals</p>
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
    				<a href="{{ route('highest_lowest_delivery') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Highest  Lowest Deliveries.png')}}" alt="Stock highest and lowest delivery percentage icon for market analysis."></div>
    						<p>Highest/Lowest Delivery</p>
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
    		<div class="sec-title light mb-3">
    			<h2><span> <a href="{{ route('nse_bse_live_indices') }}"> Index Analysis</span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('nse_bse_live_indices') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Live Indices.png')}}" alt="Live indices icon displaying real-time stock market index movements."></div>
    						<p>Live Indices</p>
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
    				<a href="{{ route('rising_vdp') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Rising VDP.png')}}" alt="Rising VDP icon showing increase in volume, delivery, and price trends."></div>
    						<p>Rising VDP</p>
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
    				<a href="{{ route('rise_volume_delivery_and_fall_in_price') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Rising VD Price in Price.png')}}" alt="Rising VDP icon showing increasing volume, delivery, and price movement"></div>
    						<p>Rising VD Price in Price</p>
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
    				<a href="{{ route('price_shockers_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Price Shockers.png')}}" alt="Price shockers icon showing sudden movements in stock price"></div>
    						<p>Price Shockers</p>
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
    				<a href="{{ route('volume_shockers_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Volume Shockers.png')}}" alt="Volume shockers icon highlighting sudden spikes in stock trading volume."></div>
    						<p>Volume Shockers</p>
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
    				<a href="{{ route('delivery_shockers') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Delivery Shockers.png')}}" alt="Highs and lows icon representing 52-week stock highs and lows."></div>
    						<p>Delivery Shockers</p>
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
    		 		<div class="sec-title light mb-3">
    			<h2><span> <a href="{{ route('fii_investments_trading_activity') }}"> Other Markets</span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('fii_investments_trading_activity') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/FII Investments.png')}}" alt="FII investments icon representing foreign investor inflows and outflows."></div>
    						<p>FII Investments</p>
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
    				<a href="{{ route('dii_investments_trading_activity') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/DII Investments.png')}}" alt="DII investments icon representing domestic institutional investor activity."></div>
    						<p>DII Investments</p>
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
    				<a href="{{ route('live_world_indices') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/World Indices.png')}}" alt="World indices icon showing global stock market performance and benchmarks"></div>
    						<p>World Indices</p>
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
    				<a href="{{ route('adr_prices_stock_market') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/ADR Prices.png')}}" alt="ADR prices icon representing performance of American Depository Receipts."></div>
    						<p>ADR Prices</p>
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
    				<a href="{{ route('nse_bse_stock_market_india') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/NSE BSE.png')}}" alt="NSE BSE icon representing Indian stock exchanges and market updates."></div>
    						<p>NSE BSE</p>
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
    		<div class="sec-title light mb-3">
    			<h2><span> <a href="{{ route('stock_market_news_today') }}"> News Analysis</span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('stock_market_news_today') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Hot Stocks.png')}}" alt="Hot stocks icon highlighting trending and high-performing stocks."></div>
    						<p>Hot Stocks</p>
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
    				<a href="{{ route('stock_market_opening_bell') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Opening Bell.png')}}" alt="Opening bell icon representing market opening trends and early updates."></div>
    						<p>Opening Bell</p>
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
    				<a href="{{ route('stock_market_midday_review') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Midday Review.png')}}" alt="Midday review icon representing mid-session stock market analysis."></div>
    						<p>Midday Review</p>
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
    				<a href="{{ route('stock_market_closing_bell') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Closing Bell.png')}}" alt="Closing bell icon symbolizing stock market end-of-day updates"></div>
    						<p>Closing Bell</p>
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
    				<a href="{{ route('other_stock_market_news') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Other Market.png')}}" alt="Other market data icon representing additional financial market insights"></div>
    						<p>Other Markets</p>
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
    				<a href="{{ route('stock_market_corporate_news') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Corporate News.png')}}" alt="Corporate news icon representing major business and company updates."></div>
    						<p>Corporate News</p>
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
    				<a href="{{ route('stock_market_pulse_news') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Market Pulse.png')}}" alt="NSE BSE icon representing Indian stock exchanges and market updates"></div>
    						<p>Market Pulse</p>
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
    				<a href="{{ route('stock_market_economy_news') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Economy.png')}}" alt="Economy icon representing macroeconomic updates and financial indicators"></div>
    						<p>Economy</p>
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
    				<a href="{{ route('company_quarterly_results') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Company Result.png')}}" alt="Company results icon representing quarterly and annual financial reports."></div>
    						<p>Company Result</p>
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
    				<a href="{{ route('fii_data_trading_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/FII Position.png')}}" alt="FII positions icon indicating foreign institutional investor market stance"></div>
    						<p>FII Position</p>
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
    				<a href="{{ route('global_stock_market_news') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Gloal Markets.png')}}" alt="Global markets icon showing international stock market updates."></div>
    						<p>Global Markets</p>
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
    				<a href="{{ route('current_affairs_and_political_news') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Current Affairs & Politics.png')}}" alt="Current affairs and politics icon highlighting news impacting markets."></div>
    						<p>Current Affairs & Politics</p>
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
    		<div class="sec-title light mb-3">
    			<h2><span> <a href="{{ route('bse_corporate_announcements') }}"> Corporate Action</span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('bse_corporate_announcements') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/BSE Announcement.png')}}" alt="BSE announcement icon representing official notifications from the exchange."></div>
    						<p>BSE Announcements</p>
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
    				<a href="{{ route('book_closures') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Book closure.png')}}" alt="Book closure icon representing record date and shareholder eligibility period."></div>
    						<p>Book Closure</p>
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
    				<a href="{{ route('forthcoming_board_meetings') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Board meetings.png')}}" alt="Board meetings icon indicating scheduled corporate board meetings."></div>
    						<p>Board Meetings</p>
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
    				<a href="{{ route('forthcoming_bonus_issues') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Bonus issues.png')}}" alt="Bonus issues icon representing company bonus share announcements."></div>
    						<p>Bonus Issues</p>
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
    				<a href="{{ route('rights_issues') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Right Issues.png')}}" alt="Rights issue icon showing new share offering to existing shareholders."></div>
    						<p>Right Issues</p>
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
    				<a href="{{ route('split_of_face_value') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Split of Face Value.png')}}" alt="Stock split icon representing change in face value of shares."></div>
    						<p>Split Of Face Value</p>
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
    				<a href="{{ route('dividends_details') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Dividend Details.png')}}" alt="Dividend details icon showing company dividend payouts and announcements."></div>
    						<p>Dividend Details</p>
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
    				<a href="{{ route('bse_nse_delisted_companies') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Delisted Companies.png')}}" alt="Delisted companies icon showing stocks removed from exchange listing."></div>
    						<p>Delisted Companies</p>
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
    				<a href="{{ route('company_name_change_list') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Change of Names.png')}}" alt="Change of company names icon showing updated corporate names."></div>
    						<p>Change Of Names</p>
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
    			
    			
                <!-- === Equity Information Section === -->
                <!-- === Equity Information Section === -->
                <section class="equity-section py-4">
                  <div class="container">
                    <h2 class="equity-title text-center mb-4">What is Equity?</h2>
                
                    <p class="equity-text">
                      Equity is one of the most common and important concepts in the world of <b>stock trading</b>. When you buy a share of a company, you become a part-owner and can benefit from its growth and profits. But to truly understand what equity is, let’s look at an example:
                    </p>
                
                    <p class="equity-text">
                      Priya starts a food delivery app, and she needs 10 lakhs. Her four friends invest 2.5 lakh each, and Priya gives them 10% ownership, or equity, in the business.
                    </p>
                
                    <p class="equity-text">
                      If the app grows and becomes successful, their equity becomes more valuable, and they earn a share of the profits.
                    </p>
                
                    <p class="equity-text">
                      This is how <b>equity trading</b> works in the <b>Indian equity market</b>. When you buy shares of a company on the NSE or BSE, you're buying a piece of that company. If it grows, so does your money.
                    </p>
                
                    
                    <h3 class="equity-subtitle mt-5">Features of Equity</h3><br>
                
                    <p class="equity-text">
                      Whether you are a pro investor or exploring <b>online share trading</b> as a <b>beginner</b>, understanding the features of equity is very important:
                    </p>
                
                    <p class="custom-bullet"><b>Ownership in a company:</b> When you invest in BSE or NSE stocks, you’re buying part of the company and gain ownership rights.</p>
                    <p class="custom-bullet"><b>Potential for Capital Appreciation:</b> As the company grows, the value of its shares may increase, helping your investment grow.</p>
                    <p class="custom-bullet"><b>Dividends:</b> Equity shareholders may receive dividends — a portion of the company’s profits, paid periodically.</p>
                    <p class="custom-bullet"><b>Liquidity:</b> Equity shares are highly liquid and can be easily bought or sold through <b>online trading platforms</b>.</p>
                    <p class="custom-bullet"><b>Risk and Reward:</b> Equity offers higher returns but also higher risks, requiring knowledge and research.</p>

                    <br>
                    <h3 class="equity-subtitle mt-4">Benefits of Equity</h3><br>
                
                    <p class="equity-text">
                      Online <b>share trading</b> is now easier than ever, even for beginners. Here are some key benefits:
                    </p>
                
                    <p class="custom-bullet"><b>Wealth Creation:</b> The <b>Indian equity market</b> has historically provided excellent long-term returns.</p>
                    <p class="custom-bullet"><b>Diversification:</b> Investing across multiple sectors helps manage risk effectively.</p>
                    <p class="custom-bullet"><b>Beat Inflation:</b> Equity investments generally outpace inflation in the long run.</p>
                    <p class="custom-bullet"><b>Passive Income:</b> Dividends offer an additional income stream without selling your shares.</p>
                
                    <p class="equity-text mt-3">
                      Equity offers endless opportunities in the <b>Indian equity market</b>. To explore these opportunities, open a <b>Demat account with 
                      <span class="text-gradient">AUM Securities</span></b> today!
                    </p>
                  </div>
                </section>


       
             
    		</div>
    		
    		<!--<div class="sec-title light mb-3">-->
    		<!--	<h2><span> <a href="{{ route('nse_bse_live_indices') }}"> Index Analysis</span></h2>-->
    		<!--</div>-->
    		<!--<div class="row clearfix investing-guru">-->
    		<!--	<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    		<!--		<a href="{{ route('nse_bse_live_indices') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"-->
    		<!--			data-wow-duration="1500ms">-->
    		<!--			<div class="inner-box">-->
    		<!--				<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Live Indices.png')}}" alt=""></div>-->
    		<!--				<p>Live Indices</p>-->
    		<!--				<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
      <!--                          <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
      <!--                              <rect width="28" height="28" fill="#C4C4C4"></rect>-->
      <!--                          </mask>-->
      <!--                          <g mask="url(#mask0_4243_171381)">-->
      <!--                              <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
      <!--                          </g>-->
      <!--                      </svg>-->
    		<!--			</div>-->
    		<!--		</a>-->
    		<!--	</div>-->
    		<!--	<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    		<!--		<a href="{{ route('rising_vdp') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"-->
    		<!--			data-wow-duration="1500ms">-->
    		<!--			<div class="inner-box">-->
    		<!--				<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Rising VDP.png')}}" alt=""></div>-->
    		<!--				<p>Rising VDP</p>-->
    		<!--				<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
      <!--                          <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
      <!--                              <rect width="28" height="28" fill="#C4C4C4"></rect>-->
      <!--                          </mask>-->
      <!--                          <g mask="url(#mask0_4243_171381)">-->
      <!--                              <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
      <!--                          </g>-->
      <!--                      </svg>-->
    		<!--			</div>-->
    		<!--		</a>-->
    		<!--	</div>-->
    		<!--	<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    		<!--		<a href="{{ route('rise_volume_delivery_and_fall_in_price') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"-->
    		<!--			data-wow-duration="1500ms">-->
    		<!--			<div class="inner-box">-->
    		<!--				<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Rising VD Price in Price.png')}}" alt=""></div>-->
    		<!--				<p>Rising VD Price in Price</p>-->
    		<!--				<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
      <!--                          <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
      <!--                              <rect width="28" height="28" fill="#C4C4C4"></rect>-->
      <!--                          </mask>-->
      <!--                          <g mask="url(#mask0_4243_171381)">-->
      <!--                              <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
      <!--                          </g>-->
      <!--                      </svg>-->
    		<!--			</div>-->
    		<!--		</a>-->
    		<!--	</div>-->
    		<!--	<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    		<!--		<a href="{{ route('price_shockers_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"-->
    		<!--			data-wow-duration="1500ms">-->
    		<!--			<div class="inner-box">-->
    		<!--				<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Price Shockers.png')}}" alt=""></div>-->
    		<!--				<p>Price Shockers</p>-->
    		<!--				<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
      <!--                          <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
      <!--                              <rect width="28" height="28" fill="#C4C4C4"></rect>-->
      <!--                          </mask>-->
      <!--                          <g mask="url(#mask0_4243_171381)">-->
      <!--                              <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
      <!--                          </g>-->
      <!--                      </svg>-->
    		<!--			</div>-->
    		<!--		</a>-->
    		<!--	</div>-->
    		<!--	<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    		<!--		<a href="{{ route('volume_shockers_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"-->
    		<!--			data-wow-duration="1500ms">-->
    		<!--			<div class="inner-box">-->
    		<!--				<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Volume Shockers.png')}}" alt=""></div>-->
    		<!--				<p>Volume Shockers</p>-->
    		<!--				<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
      <!--                          <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
      <!--                              <rect width="28" height="28" fill="#C4C4C4"></rect>-->
      <!--                          </mask>-->
      <!--                          <g mask="url(#mask0_4243_171381)">-->
      <!--                              <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
      <!--                          </g>-->
      <!--                      </svg>-->
    		<!--			</div>-->
    		<!--		</a>-->
    		<!--	</div>-->
    		<!--	<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    		<!--		<a href="{{ route('delivery_shockers') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"-->
    		<!--			data-wow-duration="1500ms">-->
    		<!--			<div class="inner-box">-->
    		<!--				<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Delivery Shockers.png')}}" alt=""></div>-->
    		<!--				<p>Delivery Shockers</p>-->
    		<!--				<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
      <!--                          <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
      <!--                              <rect width="28" height="28" fill="#C4C4C4"></rect>-->
      <!--                          </mask>-->
      <!--                          <g mask="url(#mask0_4243_171381)">-->
      <!--                              <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
      <!--                          </g>-->
      <!--                      </svg>-->
    		<!--			</div>-->
    		<!--		</a>-->
    		<!--	</div>-->
    		<!--</div>-->
    		<!--<div class="sec-title light mb-3">-->
    		<!--	<h2><span> <a href="{{ route('fii_investments_trading_activity') }}"> Other Markets</span></h2>-->
    		<!--</div>-->
    		<!--<div class="row clearfix investing-guru">-->
    		<!--	<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    		<!--		<a href="{{ route('fii_investments_trading_activity') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"-->
    		<!--			data-wow-duration="1500ms">-->
    		<!--			<div class="inner-box">-->
    		<!--				<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/FII Investments.png')}}" alt=""></div>-->
    		<!--				<p>FII Investments</p>-->
    		<!--				<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
      <!--                          <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
      <!--                              <rect width="28" height="28" fill="#C4C4C4"></rect>-->
      <!--                          </mask>-->
      <!--                          <g mask="url(#mask0_4243_171381)">-->
      <!--                              <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
      <!--                          </g>-->
      <!--                      </svg>-->
    		<!--			</div>-->
    		<!--		</a>-->
    		<!--	</div>-->
    		<!--	<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    		<!--		<a href="{{ route('dii_investments_trading_activity') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"-->
    		<!--			data-wow-duration="1500ms">-->
    		<!--			<div class="inner-box">-->
    		<!--				<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/DII Investments.png')}}" alt=""></div>-->
    		<!--				<p>DII Investments</p>-->
    		<!--				<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
      <!--                          <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
      <!--                              <rect width="28" height="28" fill="#C4C4C4"></rect>-->
      <!--                          </mask>-->
      <!--                          <g mask="url(#mask0_4243_171381)">-->
      <!--                              <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
      <!--                          </g>-->
      <!--                      </svg>-->
    		<!--			</div>-->
    		<!--		</a>-->
    		<!--	</div>-->
    		<!--	<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    		<!--		<a href="{{ route('live_world_indices') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"-->
    		<!--			data-wow-duration="1500ms">-->
    		<!--			<div class="inner-box">-->
    		<!--				<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/World Indices.png')}}" alt=""></div>-->
    		<!--				<p>World Indices</p>-->
    		<!--				<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
      <!--                          <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
      <!--                              <rect width="28" height="28" fill="#C4C4C4"></rect>-->
      <!--                          </mask>-->
      <!--                          <g mask="url(#mask0_4243_171381)">-->
      <!--                              <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
      <!--                          </g>-->
      <!--                      </svg>-->
    		<!--			</div>-->
    		<!--		</a>-->
    		<!--	</div>-->
    		<!--	<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    		<!--		<a href="{{ route('adr_prices_stock_market') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"-->
    		<!--			data-wow-duration="1500ms">-->
    		<!--			<div class="inner-box">-->
    		<!--				<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/ADR Prices.png')}}" alt=""></div>-->
    		<!--				<p>ADR Prices</p>-->
    		<!--				<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
      <!--                          <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
      <!--                              <rect width="28" height="28" fill="#C4C4C4"></rect>-->
      <!--                          </mask>-->
      <!--                          <g mask="url(#mask0_4243_171381)">-->
      <!--                              <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
      <!--                          </g>-->
      <!--                      </svg>-->
    		<!--			</div>-->
    		<!--		</a>-->
    		<!--	</div>-->
    		<!--	<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    		<!--		<a href="{{ route('nse_bse_stock_market_india') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"-->
    		<!--			data-wow-duration="1500ms">-->
    		<!--			<div class="inner-box">-->
    		<!--				<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/NSE BSE.png')}}" alt=""></div>-->
    		<!--				<p>NSE BSE</p>-->
    		<!--				<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
      <!--                          <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
      <!--                              <rect width="28" height="28" fill="#C4C4C4"></rect>-->
      <!--                          </mask>-->
      <!--                          <g mask="url(#mask0_4243_171381)">-->
      <!--                              <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
      <!--                          </g>-->
      <!--                      </svg>-->
    		<!--			</div>-->
    		<!--		</a>-->
    		<!--	</div>-->
    		<!--</div>-->
    	</div>
<section class="faq-section">
     <div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
               <div class="accordion" id="riskFaqs">
            
                   <!-- Q1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                What is equity in the context of the Indian equity market?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                            <div class="accordion-body">
                                In India, equity refers to an ownership stake in a company, giving shareholders a claim on its profits. With support from AUM Securities, investors can access trusted platforms to trade shares on the country’s leading exchanges.
                                <br><br>
                                • Companies list their shares on well-known markets such as NSE trading and BSE stocks, where investors can buy and sell them.
                                <br>
                                • By investing in equities, individuals can benefit from a company’s growth through both capital appreciation and dividend income.
                                <br>
                                • The value of these shares can change based on factors like the company’s financial performance, broader economic conditions, and overall market trends.
                                <br>
                                • Engaging in the Indian equity market gives investors a transparent, flexible, and accessible way to build wealth.
                                <br><br>
                                Whether you're just getting started or already experienced, AUM Securities offers the tools and support to help you navigate the world of equity trading with confidence.
                            </div>
                        </div>
                    </div>
                    
                    <!-- Q2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                What are the benefits of investing in equity?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#riskFaqs">
                            <div class="accordion-body">
                                Putting your money into equity trading can be a smart way to grow your wealth over time. It not only offers the chance for strong returns but also helps build a solid financial foundation for the future. AUM Securities makes it easy and secure to tap into the many benefits of stock trading.
                                <br><br>
                                • Compared to fixed-income investments, equities often offer greater potential for long-term gains. <br>
                                • Investors gain part-ownership in companies, along with the opportunity to earn a share of their profits. <br>
                                • Stock trading is highly liquid, with smooth and quick transactions available on both NSE trading and BSE stocks. <br>
                                • It also allows you to spread your investments across various industries, reducing risk through diversification. <br><br>
                                From a seasoned trader to a beginner in online stock trading, we offer the tools and support to help you trade with confidence.
                            </div>
                        </div>
                    </div>
                    
                    <!-- Q3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                What is the difference between equity shares and preference shares?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#riskFaqs">
                            <div class="accordion-body">
                                Understanding different share types is essential for smart share trading. AUM Securities offers tools and insights that help you manage both of them.
                                <br><br>
                                • <strong>Equity Shares:</strong> Offer ownership, voting rights in board meetings, and potential for capital appreciation. <br>
                                • <strong>Preference Shares:</strong> Typically provide fixed returns and priority in dividends but lack voting rights. <br><br>
                                Equity shares are suitable for investors seeking higher growth and are more common in stock trading. Preference shares may be preferred by conservative investors.
                                <br><br>
                                Whether you're new to share trading or experienced, we help you invest wisely.
                            </div>
                        </div>
                    </div>
                    
                    <!-- Q4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                What factors influence equity prices in the Indian stock market?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#riskFaqs">
                            <div class="accordion-body">
                                Many dynamic factors impact equity prices in the Indian equity market.
                                <br><br>
                                • Company earnings, management changes, and financial performance play a key role. <br>
                                • Economic indicators such as interest rates, inflation, and GDP growth influence investor sentiment. <br>
                                • Global events and foreign investment patterns also impact NSE trading and BSE stocks. <br>
                                • Market trends and news coverage can cause short-term fluctuations in stock trading. <br><br>
                                AUM Securities delivers real-time insights to help you stay ahead in the Indian equity market.
                            </div>
                        </div>
                    </div>
                    
                    <!-- Q5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                What is the role of a Demat account in equity trading?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#riskFaqs">
                            <div class="accordion-body">
                                A Demat account is essential for equity trading in today’s digital environment. AUM Securities offers quick setup and smooth integration with online stock trading platforms.
                                <br><br>
                                • It stores shares in electronic format, eliminating the need for physical certificates. <br>
                                • Facilitates secure and fast transactions during NSE trading and BSE stocks dealings. <br>
                                • Allows real-time tracking of holdings and corporate actions. <br>
                                • Enhances transparency and ease of use in share trading activities. <br><br>
                                With our services, your equity trading experience becomes seamless, safe, and efficient.
                            </div>
                        </div>
                    </div>
                    
                    <!-- Q6 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSix">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                Is equity trading suitable for short-term or long-term investment?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#riskFaqs">
                            <div class="accordion-body">
                                Equity trading can be tailored to suit both short-term and long-term investment goals. AUM Securities supports both strategies through its comprehensive online stock trading solutions.
                                <br><br>
                                • Short-term traders aim to profit from price movements over days or weeks. <br>
                                • Long-term investors benefit from compounding and business growth. <br>
                                • Both approaches require research, discipline, and access to reliable stock trading tools. <br><br>
                                The flexibility of online stock trading helps align with individual financial goals.
                                <br><br>
                                We empower you with the right tools and resources for both short-term equity trading and long-term investing.
                            </div>
                        </div>
                    </div>
                    
                    <!-- Q7 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSeven">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                Are equity investments regulated in India?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#riskFaqs">
                            <div class="accordion-body">
                                Yes, equity trading is well-regulated in India to ensure transparency and investor protection. AUM Securities adheres to all compliance norms for safe and legal stock trading.
                                <br><br>
                                • The Securities and Exchange Board of India (SEBI) regulates stock trading and related activities. <br>
                                • All brokers offering NSE trading and BSE stocks must be registered and compliant. <br>
                                • Investor protection measures are in place to safeguard interests in online stock trading. <br>
                                • Transparency, disclosures, and fair practices are strictly enforced. <br><br>
                                With AUM Securities, your investments in the Indian equity market are secure and fully compliant with regulatory standards.
                            </div>
                        </div>
                    </div>
            
            
                   
            
                </div>
            </div>
</section>
    <!--<section class="CTA-sec">-->
    <!--    <div class="container">-->
    <!--        <div class="row">-->
    <!--            <h1>Get in touch with our expert financial advisors for your investment and insurance requirements.</h1>-->
    <!--            <h4><img src="{{asset('public/frontend/images/investguru/telephone.png')}}"/>Number: +91 8355843430</h4>-->
    <!--            <h4><img src="{{asset('public/frontend/images/investguru/big-envelope.png')}}"/>Support Email: info@aumsecurities.in</h4>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
@endsection