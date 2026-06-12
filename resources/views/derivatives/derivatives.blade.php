@extends('layouts.app')


@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					F&O
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>F&O</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    <!--<section class="trading-section sec-pad invest-guru-sec">
    	<div class="container">
    		<div class="sec-title light mb-3">
    			<h2><span>Updates</span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('get_quotes') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Get Quotes 
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('nse_nifty_futures_india') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Nifty Futures 
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('derivative_summary_bse_nse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Derivative Summary
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('fii_statistics_bse_nse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							FII Statistics 
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('daily_settlement_price_bse_nse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Daily Settlement Price 
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('list_of_underlying_bse_nse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							List Of Underlying
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('put_call_ratio_bse_nse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Put Call Ratio
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('derivative_market_news') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Derivative News
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('most_active_calls_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Most Active Calls
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('most_active_puts_bse_nse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Most Active Puts
    						</div>
    					</div>
    				</a>
    			</div>
    		</div>
    		<div class="sec-title light mb-3">
    			<h2><span>Market Report</span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('most_active_contracts_bse_nse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Most Active Contracts
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('all_index_futures_price') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							All Index Futures
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('nse_bse_top_gainers') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Top Gainers
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('top_losers') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Top Losers
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('top_value') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Top Value
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('top_volume') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Top Volume
    						</div>
    					</div>
    				</a>
    			</div>
    		</div>
    		<div class="sec-title light mb-3">
    			<h2><span>Overview</span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('open_interest_live_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Open Interest 
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('contracts_available_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Contracts Available 
    						</div>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
    				<a href="{{ route('basis_in_futures_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
    							Basis In Futures
    						</div>
    					</div>
    				</a>
    			</div>
    		</div>
    		<div class="sec-title light mb-3">
    			<h2><span>Instruments</span></h2>
    		</div>
    		<div class="row clearfix investing-guru" id="instruments_data_container">
    			
    			
    		</div>
    	</div>
    </section>-->
    

    <section class="trading-section sec-pad invest-guru-sec">
    	<div class="container">
    	    
            
    		<div class="row clearfix investing-guru">
    		    <div class="mb-4">
                    <h1>
                        Futures & Options (F&O) – Derivatives Market Data & Insights
                    </h1>
                </div>
    
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    			    
    	        
    				<a href="{{ route('most_active_contracts_bse_nse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						 <div class="icon-box">
                                <div class="icon-circle">
                                    <img src="{{asset('public/frontend/images/icons/f&o/contract.png')}}" alt="Futures contract icon representing derivative agreements.">
                                </div>
                            </div>
    						<p>Most Active Contracts</p>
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
    				<a href="{{ route('nse_bse_top_gainers') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box">
                                <div class="icon-circle">
                                    <img src="{{asset('public/frontend/images/icons/f&o/reach-goal.png')}}" alt="Goal achievement icon representing investment target tracking.">
                                </div>
                            </div>
    						<p>Top Gainers</p>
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
    				<a href="{{ route('top_losers') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box">
                                <div class="icon-circle">
                                    <img src="{{asset('public/frontend/images/icons/f&o/loses.png')}}" alt="Top losers icon showing declining futures and options contracts.">
                                </div>
                            </div>
    						<p>Top Losers</p>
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
    				<a href="{{ route('top_value') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box">
                                <div class="icon-circle">
                                    <img src="{{asset('public/frontend/images/icons/f&o/value.png')}}" alt="Value analysis icon representing market valuation metrics.">
                                </div>
                            </div>
    						<p>Top Value</p>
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
    				<a href="{{ route('top_volume') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    					    <div class="icon-box">
                                <div class="icon-circle">
                                    <img src="{{asset('public/frontend/images/icons/f&o/volume.png')}}" alt="Volume analysis icon showing traded contract volumes.">
                                </div>
                            </div>
    						<p>Top Volume</p>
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
    				<a href="{{ route('most_active_calls_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						 <div class="icon-box">
                                <div class="icon-circle">
                                    <img src="{{asset('public/frontend/images/icons/f&o/most_active.png')}}" alt="Most active contracts icon representing high-volume F&O instruments.">
                                </div>
                            </div>
    						<p>Most Active Calls</p>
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
    				<a href="{{ route('most_active_puts_bse_nse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						 <div class="icon-box">
                                <div class="icon-circle">
                                    <img src="{{asset('public/frontend/images/icons/f&o/put.png')}}" alt="Put option icon representing bearish options strategy">
                                </div>
                            </div>
    						<p>Most Active Puts</p>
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
    				<a href="{{ route('open_interest_live_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						 <div class="icon-box">
                                <div class="icon-circle">
                                    <img src="{{asset('public/frontend/images/icons/f&o/open_interest.png')}}" alt="Open interest icon showing derivative contract activity.">
                                </div>
                            </div>
    						<p>Open Interest</p>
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
    				<a href="{{ route('basis_in_futures_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box">
                                <div class="icon-circle">
                                    <img src="{{asset('public/frontend/images/icons/f&o/basis_future.png')}}" alt="">
                                </div>
                            </div>
    						<p>Basis In Future</p>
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
    				<a href="{{ route('fii_statistics_bse_nse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box">
                                <div class="icon-circle">
                                    <img src="{{asset('public/frontend/images/icons/f&o/fii_data.png')}}" alt="FII data icon showing foreign institutional investor activity.">
                                </div>
                            </div>
    						<p>FII Data</p>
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
    				<a href="{{ route('derivative_market_news') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box">
                                <div class="icon-circle">
                                    <img src="{{asset('public/frontend/images/icons/f&o/news.png')}}" alt="Market news icon representing latest F&O updates.">
                                </div>
                            </div>
    						<p>F&O News</p>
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
    				<a href="{{ route('put_call_ratio_bse_nse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box">
                                <div class="icon-circle">
                                    <img src="{{asset('public/frontend/images/icons/f&o/ratio.png')}}" alt="Put-call ratio icon representing market sentiment indicator.">
                                </div>
                            </div>
    						<p>Put Call Ratio</p>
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
    
    <section class="fo-section py-4" style="background-color: #f8faff;">
      <div class="container">
        <h2 class="equity-title text-center mb-4">What is F&O Trading?</h2>
    
        <p class="equity-text">
          F&O, i.e., <b>Futures and Options trading</b>, involves the buying and selling of contracts based on underlying assets like <b>stocks, commodities, currencies,</b> or <b>indices</b>.
        </p>
    
        <p class="equity-text">
          In <b>futures trading</b>, you agree to buy or sell an asset at a future date at a predetermined price.
        </p>
    
        <p class="equity-text">
          <b>Options trading</b> gives you the right — but not the obligation — to buy or sell an asset at a fixed price before a set date.
        </p>
    
        <p class="equity-text">
          This instrument helps traders <b>hedge risks</b>, <b>leverage capital</b>, and <b>profit</b> in both rising and falling markets.
        </p>
    
        <h3 class="equity-subtitle mt-5">Benefits of F&O</h3><br>
    
        <p class="custom-bullet"><b>Purchase through Margin Trading:</b> Control large trading positions with less capital using <b>futures trading margins</b>.</p>
        <p class="custom-bullet"><b>Diversified Market Access:</b> Trade across <b>currency trading</b>, <b>commodity trading</b>, and <b>equities</b> seamlessly.</p>
        <p class="custom-bullet"><b>Strategic Flexibility:</b> Use effective <b>futures</b> and <b>options trading strategies</b> tailored to your market view.</p>
        <p class="custom-bullet"><b>Profit in Any Market:</b> Earn in both <b>bullish</b> and <b>bearish</b> market conditions using <b>intraday</b> or <b>positional setups</b>.</p>
    
        <br>
        <h3 class="equity-subtitle mt-4">Why Choose <span class="text-gradient">AUM Securities</span> for F&O Trading</h3><br>
    
        <p class="custom-bullet">Advanced trading platform with real-time market updates.</p>
        <p class="custom-bullet">Competitive <b>futures trading margins</b> and transparent pricing.</p>
        <p class="custom-bullet">Expert insights into the latest <b>futures and options trading strategies</b>.</p>
        <p class="custom-bullet">Access to <b>equity, currency,</b> and <b>commodity trading</b> from a single account.</p>
        <p class="custom-bullet">Dedicated support and smart <b>risk management tools</b> for safer trading.</p>
    
      </div>
    </section>

    <!-- === F&O Trading Workflow Section === -->
    <section class="fo-workflow-sec py-5" style="background-color:#cbe0f4;">
      <div class="container">
        <h2 class="text-center mb-5" style="font-size:28px; font-weight:700; background:linear-gradient(90deg,#1C6A9D 0%,#7A356B 98%); -webkit-background-clip:text; -webkit-text-fill-color:transparent;">
          How to start F&O trading
        </h2>
    
        <div class="timeline-horizontal d-flex flex-wrap justify-content-between align-items-start">
    
          <!-- Step 1 -->
          <div class="timeline-step text-center">
            <div class="step-icon mx-auto mb-3">
              <i class="fas fa-user-plus"></i>
            </div>
            <h5>Step 1</h5>
            <p><b>Open a Demat & Trading Account</b> with <b>AUM Securities</b>, a <b>SEBI-registered brokerage</b> offering access to <b>F&O</b>.</p>
          </div>
    
          <!-- Step 2 -->
          <div class="timeline-step text-center">
            <div class="step-icon mx-auto mb-3">
              <i class="fas fa-id-card"></i>
            </div>
            <h5>Step 2</h5>
            <p>Submit your <b>KYC documents</b> and enable <b>derivatives trading</b> on your account.</p>
          </div>
    
          <!-- Step 3 -->
          <div class="timeline-step text-center">
            <div class="step-icon mx-auto mb-3">
              <i class="fas fa-coins"></i>
            </div>
            <h5>Step 3</h5>
            <p>Learn about <b>margin requirements</b> and <b>leverage rules</b> before placing your first trade.</p>
          </div>
    
          <!-- Step 4 -->
          <div class="timeline-step text-center">
            <div class="step-icon mx-auto mb-3">
              <i class="fas fa-lightbulb"></i>
            </div>
            <h5>Step 4</h5>
            <p>Master techniques like <b>spreads</b>, <b>straddles</b>, and <b>hedging</b> for smart trading decisions.</p>
          </div>
    
          <!-- Step 5 -->
          <div class="timeline-step text-center">
            <div class="step-icon mx-auto mb-3">
              <i class="fas fa-chart-line"></i>
            </div>
            <h5>Step 5</h5>
            <p>Start with <b>small trades</b>, monitor performance, and <b>scale up gradually</b> as you gain experience.</p>
          </div>
    
        </div>
      </div>
    </section>

    <section class="list-stock-info-wrap mutual-register">
    	<div class="container">
    		<div class="row">
    		    <div class="sec-title light mb-3">
        			<h3><span><strong>Future and Options</strong></span></h3>
        		</div>
    			<div class="col-md-12 col-sm-12">
    				<div class="mutual-register-1" style="width:100%;">
    					<div class="knowledge-text">
    						<ul class="accordion-box">
    							<li class="accordion block">
    								<div class="acc-btn">
    									<div class="icon-box"><i class="flaticon-plus"></i></div>
    									<h4>What is Future and Options Trading?</h4>
    								</div>
    								<div class="acc-content" style="">
    									<div class="text">
    										<p>Future and options trading is a specialised form of derivative trading that allows investors to speculate on the future price movements of underlying assets such as stocks, indices, currencies, and commodities. Options provide traders with the right, but not the obligation, to buy or sell an underlying asset at a specified price (strike price) within a predetermined time frame (expiration date).</p>
    									</div>
    								</div>
    							</li>
    							<li class="accordion block">
    								<div class="acc-btn">
    									<div class="icon-box"><i class="flaticon-plus"></i></div>
    									<h4>Key Differences</h4>
    								</div>
    								<div class="acc-content" style="">
    									<div class="text">
    										<p><b>Futures Contracts:</b></p>
    										<p>Definition: Futures contracts are agreements to buy or sell an asset at a predetermined price on a specified future date.</p>
    										<p>Obligation: Both parties are obligated to fulfil the terms of the contract upon expiry, regardless of the asset's market price.</p>
    										<p>Risk: Futures involve higher risk due to the obligation to buy or sell, potentially leading to unlimited losses.</p>
    										<p><b>Options Contracts:</b></p>
    										<p>Definition: Options contracts provide the right, but not the obligation, to buy or sell an asset at a predetermined price within a specified timeframe.</p>
    										<p>Flexibility: Option holders have the choice to exercise or not exercise their rights, depending on market conditions.</p>
    										<p>Risk: Options offer limited risk, as the holder can only lose the premium paid for the contract.</p>
    									</div>
    								</div>
    							</li>
    							<li class="accordion block">
    								<div class="acc-btn">
    									<div class="icon-box"><i class="flaticon-plus"></i></div>
    									<h4>Choosing the Right Strategy</h4>
    								</div>
    								<div class="acc-content" style="">
    									<div class="text">
    										<p>Market Alignment: Selecting the appropriate strategy ensures alignment with market conditions, maximizing potential returns and minimizing risks.</p>
    										<p>Risk Management: Different strategies offer varying levels of risk exposure. Choosing the right strategy enables effective risk management, safeguarding capital and optimizing risk-adjusted returns.</p>
    										<p>Capital Efficiency: Matching the strategy to available capital ensures efficient utilization and scalability, enhancing portfolio performance and diversification.</p>
    										<p>Flexibility and Adaptability: Tailoring the strategy to individual objectives and market outlook provides flexibility to capitalize on opportunities and navigate changing market dynamics effectively.</p>
    										<p>Time Horizon Considerations: Matching the strategy to the investment time horizon ensures optimal positioning for short-term trading opportunities or longer-term strategic objectives.</p>
    									</div>
    								</div>
    							</li>
    							<li class="accordion block">
    								<div class="acc-btn">
    									<div class="icon-box"><i class="flaticon-plus"></i></div>
    									<h4>Critical Risks</h4>
    								</div>
    								<div class="acc-content" style="">
    									<div class="text">
    										<p>Leverage Risk: Trading on margin amplifies both profits and losses, making it essential to use leverage judiciously and employ risk management strategies.</p>
    										<p>Market Risk: Exposure to price fluctuations caused by factors like economic events, geopolitical tensions, and supply-demand dynamics, requiring traders to use analysis and risk management techniques.</p>
    										<p>Counterparty Risk: The risk of default by the party with whom you have a contract, mitigated by trading on regulated exchanges with robust clearing mechanisms.</p>
    										<p>Time Decay (Options): Options lose value over time, especially as expiration approaches, impacting options buyers who must contend with diminishing time value.</p>
    										<p>Volatility Risk (Options): Fluctuations in market volatility affect options prices, making them more or less expensive to purchase and impacting potential profits or losses. Traders may adjust strategies to manage volatility risk effectively.</p>
    									</div>
    								</div>
    							</li>
    						</ul>
    					</div>
    				</div>
    			</div>
    		</div>
    		<div class="row mT70">
    		    <div class="sec-title light mb-3">
        			<h3><span><strong>Commodity Trading</strong></span></h3>
        		</div>
    			<div class="col-md-12 col-sm-12">
    				<div class="mutual-register-1" style="width:100%;">
    					<div class="knowledge-text">
    						<ul class="accordion-box">
    							<li class="accordion block">
    								<div class="acc-btn">
    									<div class="icon-box"><i class="flaticon-plus"></i></div>
    									<h4>What is Commodity Trading?</h4>
    								</div>
    								<div class="acc-content" style="">
    									<div class="text">
    										<p>Commodity trading involves the buying and selling of physical commodities such as precious metals, energy products, agricultural products, and industrial metals. Unlike stocks and bonds, commodities are tangible assets with intrinsic value that are traded on commodity exchanges worldwide.</p>
    									</div>
    								</div>
    							</li>
    							<li class="accordion block">
    								<div class="acc-btn">
    									<div class="icon-box"><i class="flaticon-plus"></i></div>
    									<h4>Advantages of Commodity Trading</h4>
    								</div>
    								<div class="acc-content" style="">
    									<div class="text">
    										<p>Portfolio Diversification: Investing in commodities provides an additional layer of diversification to investors' portfolios, helping to reduce overall portfolio risk and enhance risk-adjusted returns. Commodities have historically exhibited a low correlation with traditional asset classes such as stocks and bonds.</p>
    										<p>Inflation Hedge: Commodities are often viewed as an effective hedge against inflation, as their prices tend to rise in periods of inflationary pressure. By investing in commodities, investors can protect the purchasing power of their wealth and preserve capital in times of rising prices and currency devaluation.</p>
    										<p>Potential for High Returns: Commodities have the potential to deliver high returns over time, by correctly anticipating market trends and effectively timing their trades, investors can capitalize on price movements in commodity markets and generate significant profits.</p>
    										<p>Global Economic Influence: Commodity markets reflect global economic trends, offering exposure to diverse sectors like energy, agriculture, metals, and soft commodities. Investing in commodities allows access to opportunities driven by global supply and demand dynamics.</p>
    										<p>Commodity Market Liquidity: Commodity markets offer high liquidity and accessibility, trading on major exchanges worldwide. This liquidity enables seamless buying and selling of commodities at competitive prices, ensuring efficiency in trade execution and portfolio management.</p>
    									</div>
    								</div>
    							</li>
    							<li class="accordion block">
    								<div class="acc-btn">
    									<div class="icon-box"><i class="flaticon-plus"></i></div>
    									<h4>Eligibility for Commodity Trading</h4>
    								</div>
    								<div class="acc-content" style="">
    									<div class="text">
    										<p>Individuals, institutional investors, and eligible entities such as corporations, trusts, and registered partnership firms are eligible to invest in commodity trading in India. Investors must have a valid trading account with a registered commodity broker and comply with the regulations set by the Securities and Exchange Board of India (SEBI).</p>
    									</div>
    								</div>
    							</li>
    							<li class="accordion block">
    								<div class="acc-btn">
    									<div class="icon-box"><i class="flaticon-plus"></i></div>
    									<h4>Potential Risks Associated with Commodity Trading</h4>
    								</div>
    								<div class="acc-content" style="">
    									<div class="text">
    										<p>Price Volatility: Commodities are inherently volatile assets, with prices susceptible to fluctuations due to factors such as supply and demand dynamics, geopolitical tensions, and macroeconomic events. Investors should be prepared for price volatility and fluctuations in the value of their investments.</p>
    										<p>Leverage Risk: Commodity trading often involves the use of leverage, which can amplify both gains and losses. While leverage can magnify returns, it also increases the potential for losses, especially in volatile market conditions. Investors should exercise caution when using leverage and carefully manage their risk exposure.</p>
    										<p>Market Risk: Commodity markets are subject to regulatory changes, market disruptions, and unforeseen events that can impact prices and trading conditions. Investors should stay informed about market developments and be prepared to adapt their trading strategies accordingly.</p>
    									</div>
    								</div>
    							</li>
    							<li class="accordion block">
    								<div class="acc-btn">
    									<div class="icon-box"><i class="flaticon-plus"></i></div>
    									<h4>Commodity Trading Strategies</h4>
    								</div>
    								<div class="acc-content" style="">
    									<div class="text">
    										<p>Trend Following: This strategy involves identifying and trading in the direction of prevailing market trends. Traders use technical indicators like moving averages and trendlines to enter and exit positions.</p>
    										<p>Spread Trading: Spread trading involves simultaneously buying and selling related futures contracts to profit from price differentials between them. Common spread strategies include calendar spreads and inter-commodity spreads.</p>
    										<p>Fundamental Analysis: Fundamental analysis focuses on analyzing supply and demand fundamentals, geopolitical factors, and macroeconomic trends to forecast future price movements. Traders may use reports on crop yields, inventory levels, and economic indicators to make informed trading decisions.</p>
    									</div>
    								</div>
    							</li>
    						</ul>
    					</div>
    				</div>
    			</div>
    		</div>
    		<div class="row mT70">
    		    <div class="sec-title light mb-3">
        			<h3><span><strong>Currency</strong></span></h3>
        		</div>
    			<div class="col-md-12 col-sm-12">
    				<div class="mutual-register-1" style="width:100%;">
    					<div class="knowledge-text">
    						<ul class="accordion-box">
    							<li class="accordion block">
    								<div class="acc-btn">
    									<div class="icon-box"><i class="flaticon-plus"></i></div>
    									<h4>Significance of Currency in Trading</h4>
    								</div>
    								<div class="acc-content" style="">
    									<div class="text">
    										<p>Currency is the backbone of the financial markets, facilitating international trade and investment. In trading, currencies are bought and sold against each other in pairs, with the value of one currency determined relative to another. This exchange rate fluctuates based on various factors, creating opportunities for profit or loss in trading.</p>
    									</div>
    								</div>
    							</li>
    							<li class="accordion block">
    								<div class="acc-btn">
    									<div class="icon-box"><i class="flaticon-plus"></i></div>
    									<h4>Major Currency Pairs</h4>
    								</div>
    								<div class="acc-content" style="">
    									<div class="text">
    										<p>There are numerous currencies traded in the forex market, but some pairs are more widely traded and have higher liquidity than others. The major currency pairs include:</p>
    										<p>EUR/USD (Euro/US Dollar)</p>
    										<p>USD/JPY (US Dollar/Japanese Yen)</p>
    										<p>GBP/USD (British Pound/US Dollar)</p>
    										<p>USD/CHF (US Dollar/Swiss Franc)</p>
    										<p>AUD/USD (Australian Dollar/US Dollar)</p>
    										<p>USD/CAD (US Dollar/Canadian Dollar)</p>
    										<p>These pairs often have lower spreads and are favoured by traders due to their liquidity and volatility.</p>
    									</div>
    								</div>
    							</li>
    							<li class="accordion block">
    								<div class="acc-btn">
    									<div class="icon-box"><i class="flaticon-plus"></i></div>
    									<h4>Factors Influencing Exchange Rates</h4>
    								</div>
    								<div class="acc-content" style="">
    									<div class="text">
    										<p>Economic Indicators: GDP growth, inflation rates, employment data, and interest rates influence investor sentiment and currency valuation.</p>
    										<p>Political Stability: Political events, elections, and government policies can affect a country's currency value.</p>
    										<p>Market Sentiment: Investor perception of a currency's future performance can drive short-term fluctuations.</p>
    										<p>Geopolitical Events: Conflicts, trade tensions, and global events can create uncertainty in the forex market.</p>
    										<p>Central Bank Policies: Monetary policy decisions, such as interest rate changes and quantitative easing, directly influence currency valuation.</p>
    									</div>
    								</div>
    							</li>
    							<li class="accordion block">
    								<div class="acc-btn">
    									<div class="icon-box"><i class="flaticon-plus"></i></div>
    									<h4>Strategies for Trading Currencies</h4>
    								</div>
    								<div class="acc-content" style="">
    									<div class="text">
    										<p>Trend Following: Trading in the direction of the prevailing trend based on technical indicators and price patterns.</p>
    										<p>Range Trading: Identifying support and resistance levels and trading within the price range.</p>
    										<p>Breakout Trading: Entering trades when the price breaks out of a predefined range, indicating potential momentum.</p>
    										<p>Carry Trade: Taking advantage of interest rate differentials between currencies to earn interest income.</p>
    										<p>Fundamental Analysis: Analyzing economic data, central bank policies, and geopolitical events to forecast currency movements.</p>
    									</div>
    								</div>
    							</li>
    						</ul>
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
    
    <!-- F&O Trading FAQ Section -->
    <section class="faq-section" style="background: #f8f9fa;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
    
                    <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
    
                    <div class="accordion" id="foFaqs">
    
                        <!-- Accordion Item 1 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFo1">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFo1" aria-expanded="false" aria-controls="collapseFo1">
                                    What is F&O trading and how does it work?
                                </button>
                            </h2>
                            <div id="collapseFo1" class="accordion-collapse collapse" aria-labelledby="headingFo1" data-bs-parent="#foFaqs">
                                <div class="accordion-body fw-semibold">
                                    F&O trading, short for futures and options trading, involves contracts that derive value from underlying assets like stocks, indices, or commodities. It is a strategic tool used by traders for hedging or speculation.
                                    <br><br>
                                    • Futures contracts bind both buyer and seller to transact at a specific price and date in the future.
                                    <br>
                                    • Options contracts give the holder the right (not obligation) to buy/sell at a set price before expiry.
                                    <br>
                                    • These instruments help manage risk or profit from market volatility.<br>
                                    • F&O trading is often used in equities, commodities, and currencies.
                                    <br><br>
                                    AUM Securities offers the technology and support to help clients actively participate in F&O trading with ease and confidence.
                                </div>
                            </div>
                        </div>
    
                        <!-- Accordion Item 2 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFo2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFo2" aria-expanded="false" aria-controls="collapseFo2">
                                    What is the margin requirement in futures trading?
                                </button>
                            </h2>
                            <div id="collapseFo2" class="accordion-collapse collapse" aria-labelledby="headingFo2" data-bs-parent="#foFaqs">
                                <div class="accordion-body fw-semibold">
                                    Futures trading margin is the minimum amount required to enter and maintain a position in the futures trading market.
                                    <br><br>
                                    • The margin trading system allows traders to leverage capital for higher exposure.<br> 
                                    • Margin requirements vary based on volatility, asset type, and position size.
                                    <br>
                                    • Traders must maintain a minimum balance to avoid margin calls. <br>
                                    • F&O trading participants should monitor their margins regularly.
                                    <br>                                <br>
    
                                    AUM Securities provides tools to track your futures trading margin and manage risk effectively.
                                </div>
                            </div>
                        </div>
    
                        <!-- Accordion Item 3 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFo3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFo3" aria-expanded="false" aria-controls="collapseFo3">
                                    What is the difference between futures and options?
                                </button>
                            </h2>
                            <div id="collapseFo3" class="accordion-collapse collapse" aria-labelledby="headingFo3" data-bs-parent="#foFaqs">
                                <div class="accordion-body fw-semibold">
                                    Futures trading and options trading are both forms of F&O trading, but they differ in structure and risk.
                                    <br><br>
                                    • Futures trading involves a binding agreement to transact at a future date.
                                    <br>
                                    • Options trading gives flexibility, requiring a premium for the right without obligation.
                                    <br>
                                    • Risk and return potential differ between futures and options.
                                    <br>
                                    • Both can be used in currency trading, commodity trading, and equities.
                                    <br><br>
                                    AUM Securities provides education and support to help investors choose between futures and options trading strategies.
                                </div>
                            </div>
                        </div>
    
                        <!-- Accordion Item 4 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFo4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFo4" aria-expanded="false" aria-controls="collapseFo4">
                                    How does commodity trading work in futures and options?
                                </button>
                            </h2>
                            <div id="collapseFo4" class="accordion-collapse collapse" aria-labelledby="headingFo4" data-bs-parent="#foFaqs">
                                <div class="accordion-body fw-semibold">
                                    Commodity trading in the F&O trading segment allows investors to trade contracts on physical goods like gold, oil, or grains.
                                    <br><br>
                                    • Futures trading in commodities involves price agreements for future delivery.
                                    <br>
                                    • Options trading gives the right to buy or sell a commodity contract before expiry.
                                    <br>
                                    • Traders use futures and options to hedge price risks or speculate.
                                    <br>
                                    • Margin trading is applicable here for leveraging positions.
                                    <br><br>
                                    AUM Securities enables clients to trade on futures trading platforms for multiple commodities.
                                </div>
                            </div>
                        </div>
    
                        <!-- Accordion Item 5 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFo5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFo5" aria-expanded="false" aria-controls="collapseFo5">
                                    How does margin trading apply in the F&O segment?
                                </button>
                            </h2>
                            <div id="collapseFo5" class="accordion-collapse collapse" aria-labelledby="headingFo5" data-bs-parent="#foFaqs">
                                <div class="accordion-body fw-semibold">
                                    Margin trading in the F&O trading segment helps traders amplify their positions using borrowed capital.
                                    <br><br>
                                    • Both futures trading and options trading require margin deposits.
                                    <br>
                                    • The futures trading margin can vary based on market conditions.
                                    <br>
                                    • Intraday option trading often benefits from lower margin needs.
                                    <br>
                                    • Proper use of options trading strategies and futures trading strategies can help manage risks.
                                    <br><br>
                                    AUM Securities offers calculators and alerts to simplify margin trading in the F&O space.
                                </div>
                            </div>
                        </div>
    
                        <!-- Accordion Item 6 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFo6">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFo6" aria-expanded="false" aria-controls="collapseFo6">
                                    How can I open an F&O trading account with AUM Securities?
                                </button>
                            </h2>
                            <div id="collapseFo6" class="accordion-collapse collapse" aria-labelledby="headingFo6" data-bs-parent="#foFaqs">
                                <div class="accordion-body fw-semibold">
                                    Opening an F&O trading account with AUM Securities is simple and fast.
                                    <br><br>
                                    • Submit basic KYC documents and proof of income to activate F&O trading.
                                    <br>
                                    • Choose your preferred futures trading platform for access.
                                    <br>
                                    • Decide whether to participate in commodity trading, currency trading, or equity derivatives.
                                    <br>
                                    • Start trading using tested futures trading strategies and options trading strategies.
                                    <br><br>
                                    AUM Securities guides clients through the entire F&O trading onboarding process.
                                </div>
                            </div>
                        </div>
    
                        <!-- Accordion Item 7 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFo7">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFo7" aria-expanded="false" aria-controls="collapseFo7">
                                    How long does it take to activate F&O trading after submitting documents?
                                </button>
                            </h2>
                            <div id="collapseFo7" class="accordion-collapse collapse" aria-labelledby="headingFo7" data-bs-parent="#foFaqs">
                                <div class="accordion-body fw-semibold">
                                    Once documents are submitted, F&O trading is usually activated within 24–48 working hours.
                                    <br><br>
                                    • Quick verification allows access to futures trading and options trading platforms.
                                    <br>
                                    • Delays may happen due to missing margin trading proofs or incomplete KYC.
                                    <br>
                                    • Once active, traders can start intraday option trading or explore commodity trading and currency trading.
                                    <br>
                                    • Clients can immediately implement their option trading strategies and futures trading strategies.
                                    <br><br>
                                    AUM Securities ensures timely activation so you can start exploring the full potential of F&O trading.
                                </div>
                            </div>
                        </div>
    
                    </div><!-- End Accordion -->
    
                </div>
            </div>
        </div>
    </section>

    
    <script>
		document.addEventListener("DOMContentLoaded", function() {
		    const instruments_data_container = document.getElementById('instruments_data_container');
			
			function fetch_instruments_list() 
			{
				let bse_api_url;
		
				bse_api_url = `https://derivatives.accordwebservices.com/Derivative/GetInstName?token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				fetch(bse_api_url)
				.then(response => response.json())
				.then(data => {
					const list_instruments = data.Table;
					
					if(list_instruments.length > 0)
	                {
						const instrumentsHTML = list_instruments.map(list_instruments_ind => {
						    
						    const generate_slug = (text) => {
                                return text.toString().toLowerCase()
                                    .replace(/\s+/g, '-')           
                                    .replace(/[^\w\-]+/g, '')       
                                    .replace(/\-\-+/g, '-')         
                                    .replace(/^-+/, '')             
                                    .replace(/-+$/, '');            
                            };
            
                            const base_url = "{{ url('/') }}";
                            const slug = generate_slug(list_instruments_ind.InstDesc);
                            
                            const instrument_details_url = `${base_url}/instrument-details/${slug}`;
						    
						    return `
								<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
                    				<a href="${instrument_details_url}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
                    					data-wow-duration="1500ms">
                    					<div class="inner-box">
                    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
                    							${list_instruments_ind.InstDesc}
                    						</div>
                    					</div>
                    				</a>
                    			</div>
                            `;
                        }).join('');
		
						instruments_data_container.innerHTML = instrumentsHTML;
	                }
	                else
	                {
	                    instruments_data_container.innerHTML = `<div class="col-lg-4 col-md-6 col-sm-12 trading-block">
                                                    				<a href="javascript:void(0);" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                                                    					<div class="inner-box">
                                                    						<div class="icon-box text-center">No Data Found!</div>
                                                    					</div>
                                                    				</a>
                                                    			</div>`;
	                }
				})
				.catch(error => {
					console.error('Error fetching data:', error);
				});
			}
		
			fetch_instruments_list();
		});
	</script>
@endsection