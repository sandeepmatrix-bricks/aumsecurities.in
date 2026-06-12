@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					Mutual Funds
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>Mutual Funds</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    
    <section class="trading-section sec-pad invest-guru-sec">
    	<div class="container">
    		<div class="row clearfix investing-guru">
    		    <div class="sec-title light mb-3">
    		         <h1>Mutual Funds – NAV, SIP, Returns & Investment Insights</h1><br>
        			<h2><span><a href="{{ route('tax_saving_funds') }}"> Funds </span></h2>
        		</div>
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('tax_saving_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Tax Saving Funds.png')}}" alt="Tax-saving funds icon representing ELSS and tax-benefit mutual funds."></div>
    						<p>Tax Saving Funds</p>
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
    				<a href="{{ route('wealth_builder_fund')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Wealth Builder.png')}}" alt="Wealth builder icon representing long-term wealth creation funds."></div>
    						<p>Wealth Builder Funds</p>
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
    			
    			<!--<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    			<!--	<a href="{{ route('mutual_fund_news')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">-->
    			<!--		<div class="inner-box">-->
    			<!--			<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/MF News.png')}}" alt=""></div>-->
    			<!--			<p>MF News</p>-->
    			<!--			<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
               <!--                         <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
               <!--                             <rect width="28" height="28" fill="#C4C4C4"></rect>-->
               <!--                         </mask>-->
               <!--                         <g mask="url(#mask0_4243_171381)">-->
               <!--                             <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
               <!--                         </g>-->
               <!--                     </svg>-->
    			<!--		</div>-->
    			<!--	</a>-->
    			<!--</div>-->
    			
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('sub_bond_fund')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Bond Funds.png')}}" alt="Bond funds icon representing debt-based fixed-income investments."></div>
    						<p>Bond Funds</p>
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
    				<a href="{{ route('value_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Value Funds.png')}}" alt="Value funds icon showing undervalued stock investment strategies."></div>
    						<p>Value Funds</p>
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
    				<a href="{{ route('new_mutual_fund_offer')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/NFO.png')}}" alt="NFO icon representing new fund offer in mutual funds."></div>
    						<p>NFO</p>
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
    				<a href="{{ route('small_cap_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Small cap funds.png')}}" alt="Small-cap funds icon representing high-growth small company investments."></div>
    						<p>Small-Cap Funds</p>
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
    				<a href="{{ route('large_cap_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Large cap funds.png')}}" alt="Large-cap funds icon showing stable, blue-chip company investments."></div>
    						<p>Large-Cap Funds</p>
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
    				<a href="{{ route('mid_cap_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Mid cap funds.png')}}" alt="Mid-cap funds icon showing medium-sized company investment options"></div>
    						<p>Mid-Cap Funds</p>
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
    				<a href="{{ route('sectoral_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Sectoral Funds.png')}}" alt="Sectoral funds icon representing industry-specific mutual fund categories."></div>
    						<p>Sectoral Funds</p>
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
    				<a href="{{ route('thematic_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Thematic Funds.png')}}" alt="Thematic funds icon showing theme-based investment categories."></div>
    						<p>Thematic Funds</p>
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
    				<a href="{{ route('index_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Index Funds.png')}}" alt="Index funds icon representing passively managed market index funds."></div>
    						<p>Index Funds</p>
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
    		
    		<!--<div class="sec-title light mb-3">-->
    		<!--	<h2><span>Mutual Funds Trends</span></h2>-->
    		<!--</div>-->
    		
    		<div class="row clearfix investing-guru">
    		    
    			<!--<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    			<!--	<a href="{{ route('small_cap_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">-->
    			<!--		<div class="inner-box">-->
    			<!--			<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Small cap funds.png')}}" alt=""></div>-->
    			<!--			<p>Small-Cap Funds</p>-->
    			<!--			<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                   <!--                         <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
                   <!--                             <rect width="28" height="28" fill="#C4C4C4"></rect>-->
                   <!--                         </mask>-->
                   <!--                         <g mask="url(#mask0_4243_171381)">-->
                   <!--                             <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
                   <!--                         </g>-->
                   <!--                     </svg>-->
    			<!--		</div>-->
    			<!--	</a>-->
    			<!--</div>-->
    			<!--<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    			<!--	<a href="{{ route('large_cap_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">-->
    			<!--		<div class="inner-box">-->
    			<!--			<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Large cap funds.png')}}" alt=""></div>-->
    			<!--			<p>Large-Cap Funds</p>-->
    			<!--			<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
       <!--                         <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
       <!--                             <rect width="28" height="28" fill="#C4C4C4"></rect>-->
       <!--                         </mask>-->
       <!--                         <g mask="url(#mask0_4243_171381)">-->
       <!--                             <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
       <!--                         </g>-->
       <!--                     </svg>-->
    			<!--		</div>-->
    			<!--	</a>-->
    			<!--</div>-->
    			<!--<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    			<!--	<a href="{{ route('mid_cap_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">-->
    			<!--		<div class="inner-box">-->
    			<!--			<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Mid cap funds.png')}}" alt=""></div>-->
    			<!--			<p>Mid-Cap Funds</p>-->
    			<!--			<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
       <!--                         <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
       <!--                             <rect width="28" height="28" fill="#C4C4C4"></rect>-->
       <!--                         </mask>-->
       <!--                         <g mask="url(#mask0_4243_171381)">-->
       <!--                             <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
       <!--                         </g>-->
       <!--                     </svg>-->
    			<!--		</div>-->
    			<!--	</a>-->
    			<!--</div>-->
    			<!--<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    			<!--	<a href="{{ route('sectoral_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">-->
    			<!--		<div class="inner-box">-->
    			<!--			<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Sectoral Funds.png')}}" alt=""></div>-->
    			<!--			<p>Sectoral Funds</p>-->
    			<!--			<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
       <!--                         <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
       <!--                             <rect width="28" height="28" fill="#C4C4C4"></rect>-->
       <!--                         </mask>-->
       <!--                         <g mask="url(#mask0_4243_171381)">-->
       <!--                             <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
       <!--                         </g>-->
       <!--                     </svg>-->
    			<!--		</div>-->
    			<!--	</a>-->
    			<!--</div>-->
    			<!--<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    			<!--	<a href="{{ route('thematic_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">-->
    			<!--		<div class="inner-box">-->
    			<!--			<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Thematic Funds.png')}}" alt=""></div>-->
    			<!--			<p>Thematic Funds</p>-->
    			<!--			<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
       <!--                         <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
       <!--                             <rect width="28" height="28" fill="#C4C4C4"></rect>-->
       <!--                         </mask>-->
       <!--                         <g mask="url(#mask0_4243_171381)">-->
       <!--                             <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
       <!--                         </g>-->
       <!--                     </svg>-->
    			<!--		</div>-->
    			<!--	</a>-->
    			<!--</div>-->
    			<!--<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    			<!--	<a href="{{ route('index_funds')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">-->
    			<!--		<div class="inner-box">-->
    			<!--			<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Index Funds.png')}}" alt=""></div>-->
    			<!--			<p>Index Funds</p>-->
    			<!--			<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
       <!--                         <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
       <!--                             <rect width="28" height="28" fill="#C4C4C4"></rect>-->
       <!--                         </mask>-->
       <!--                         <g mask="url(#mask0_4243_171381)">-->
       <!--                             <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
       <!--                         </g>-->
       <!--                     </svg>-->
    			<!--		</div>-->
    			<!--	</a>-->
    			<!--</div>-->
    			
    			<!--<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">-->
    			<!--	<a href="{{ route('new_mutual_fund_offer') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"-->
    			<!--		data-wow-duration="1500ms">-->
    			<!--		<div class="inner-box">-->
    			<!--			<div class="icon-box"><img src="{{asset('public/frontend/images/icons/equity/Book closure.png')}}" alt=""></div>-->
    			<!--			<p>NFO Updates</p>-->
    			<!--			<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">-->
       <!--                         <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">-->
       <!--                             <rect width="28" height="28" fill="#C4C4C4"></rect>-->
       <!--                         </mask>-->
       <!--                         <g mask="url(#mask0_4243_171381)">-->
       <!--                             <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>-->
       <!--                         </g>-->
       <!--                     </svg>-->
    			<!--		</div>-->
    			<!--	</a>-->
    			<!--</div>-->
    			<div class="sec-title light mb-3">
        			<h2><span><a href="{{ route('tax_saving_funds') }}"> Other Resources </span></h2>
        		</div>
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('mutual_fund_news')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/MF News.png')}}" alt="Mutual fund news icon for latest MF updates and announcements."></div>
    						<p>MF News</p>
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
    				<a href="{{ route('sip_calculator')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/SIP Calculator.png')}}" alt="SIP calculator icon representing systematic investment planning tool."></div>
    						<p>SIP Calculator</p>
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
    <!--<section class="CTA-sec">-->
    <!--    <div class="container">-->
    <!--        <div class="row">-->
    <!--            <h1>Get in touch with our expert financial advisors for your investment and insurance requirements.</h1>-->
    <!--            <h4><img src="{{asset('public/frontend/images/investguru/telephone.png')}}"/>Number: +91 8355843430</h4>-->
    <!--            <h4><img src="{{asset('public/frontend/images/investguru/big-envelope.png')}}"/>Support Email: info@aumsecurities.in</h4>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    
    
    
    <section class="fo-section py-4" style="background-color: #f8faff;">
      <div class="container">
        
        <h2 class="equity-title text-center mb-4">What are Mutual Funds?</h2>
        <p class="equity-text">
            <b>Mutual funds</b> are investment vehicles that pool money from numerous investors to invest in a diversified portfolio of stocks, bonds, or other securities. Managed by professional fund managers, <b>mutual funds</b> offer a convenient way for individuals to access a diversified investment portfolio without the need for extensive market knowledge.
        </p>
    
        <br>
        <h2 class="equity-title text-center mb-4">Mutual Fund Categories</h2>
        <p class="equity-text">
          Here, we'll delve into the various types of <b>mutual funds</b>, exploring the distinctions and characteristics of <b>equity mutual funds</b>, hybrid mutual funds, and debt mutual funds.
        </p>
    
        <h3 class="equity-subtitle mt-4">1. Equity Mutual Funds</h3><br>
        
        <p  style="margin-left:40px;">
          <b>Equity mutual funds</b> primarily invest in stocks, representing ownership in companies. These funds are suitable for investors with a higher risk tolerance, as the value of stocks can be volatile. A <b>SIP investment</b> in equity mutual funds allows for disciplined, long-term investing while averaging out market volatility. Within the category of <b>equity mutual funds</b>, there are several sub-types:
        </p>
    
        <h4 class="custom-bullet equity-subtitle mt-3">Large-Cap Equity Funds</h4>
        <p style="margin-left:40px;"> <i>Characteristics:</i> These funds primarily invest in large, well-established companies with a market capitalisation typically in the top segment of the market. 
            <br><i>Risk and Return:</i> Generally, large-cap stocks are considered less risky than smaller ones in a <b>systematic investment plan.</b> Returns may be more stable, and these funds often provide dividends. 
            Investor Profile: Suitable for conservative investors looking for steady, long-term growth with lower volatility. </p>
    
        <h4 class="custom-bullet equity-subtitle mt-3">Mid-Cap Equity Funds</h4>
        <p style="margin-left:40px;"> <i>Characteristics:</i> These <b>equity funds</b> focus on mid-sized companies with market capitalisations between large and small caps. 
            <br><i>Risk and Return:</i> Mid-cap stocks can offer higher growth potential but come with increased volatility. Returns may be more significant over the long term. </p>
    
        <h4 class="custom-bullet equity-subtitle mt-3">Small-Cap Equity Funds</h4>
        <p style="margin-left:40px;"> <i>Characteristics:</i> Invest in small companies with the potential for high growth. These companies may be less established than their larger counterparts. 
            <br><i>Risk and Return:</i> Higher risk due to the volatility of small-cap stocks. However, they can offer substantial returns, making them suitable for aggressive investors with a long-term horizon and <b>SIP investment strategy.</b> </p>
    
        <h4 class="custom-bullet equity-subtitle mt-3">Sectoral or Thematic Funds</h4>
        <p style="margin-left:40px;"> <i>Characteristics:</i> These <b>equity funds</b> concentrate on specific sectors or themes, such as technology, healthcare, or renewable energy. 
            <br><i>Risk and Return:</i> Performance depends on the success of the chosen sector or theme. Higher potential returns come with the risk of sector-specific volatility. A <b>SIP investment</b> can help to smooth out the sectoral highs and lows at the same time.</p>
    
        <h4 class="custom-bullet equity-subtitle mt-3">Dividend Yield Funds</h4>
        <p style="margin-left:40px;"><i>Characteristics:</i> Invest in stocks with a history of paying dividends, aiming to provide a regular income stream to investors in their <b>systematic investment plan</b>. 
            <br><i>Risk and Return:</i> While dividends offer a steady income, stock prices can still fluctuate. Suited for income-orientated investors seeking a combination of stability and income. .</p>
    
        <h4 class="custom-bullet equity-subtitle mt-3">Multi-Cap Funds</h4>
        <p style="margin-left:40px;"><i>Characteristics:</i> Multi-cap <b>mutual funds</b> invest across companies of various market capitalisations, including large, mid, and small caps. Fund managers have flexibility in adjusting the portfolio composition based on market conditions. 
            <br><i>Risk and Return:</i> These funds offer a diversified approach, balancing the risk and return potential across different market segments. Suited for investors seeking a mix of growth and stability through diversification. </p>
    
        <h4 class="custom-bullet equity-subtitle mt-3">ELSS (Equity Linked Savings Scheme)</h4>
        <p style="margin-left:40px;"><i>Characteristics:</i> ELSS is a type of <b>equity mutual fund</b> with a lock-in period of three years. Investments in ELSS qualify for tax benefits under Section 80C of the Income Tax Act. 
            <br><i>Risk and Return:</i> ELSS funds primarily invest in equities, providing the potential for capital appreciation. While there is market risk, the lock-in period encourages a long-term investment approach. </p>
    
        <h3 class="custom-bullet equity-subtitle mt-4">Value Funds</h3>
        <p style="margin-left:40px;"><i>Characteristics:</i> Value funds aim to invest in stocks that are undervalued relative to their intrinsic worth. Fund managers follow a value investing approach, looking for opportunities in the market where stocks may be priced lower than their inherent value. 
            <br><i>Risk and Return:</i> While value stocks may have the potential for price appreciation, there is a risk that the market may not recognise their value immediately. Suited for patient investors with a long-term perspective, often via <b>SIP investment strategy.<b> </p>
    
        <h4 class="custom-bullet equity-subtitle mt-3">Focused Funds</h4>
        <p style="margin-left:40px;"><i>Characteristics:</i> Focused funds concentrate their investments in a limited number of stocks, typically between 20 and 30, with a focused <b>systematic investment plan.</b> 
            <br><i>Risk and Return:</i> The concentrated portfolio can lead to higher volatility, but it also allows for a more targeted approach to capitalise on the selected stocks' potential. Suited for investors seeking focused exposure and willing to accept higher risk.</p>
    
        <h4 class="custom-bullet equity-subtitle mt-3">Passive ELSS</h4>
        <p style="margin-left:40px;"><i>Characteristics:</i> Passive ELSS funds track a specific equity index and aim to replicate its performance. These <b>equity funds</b> offer a passive investment approach, contrasting with actively managed ELSS funds. 
            <br><i>Risk and Return:</i> Performance closely mirrors the underlying index, providing market returns with lower expense ratios. Suited for investors seeking tax benefits with a passive investment strategy. </p>
    
        <h4 class="custom-bullet equity-subtitle mt-3">Flexi Cap Funds</h4>
        <p style="margin-left:40px;"><i>Characteristics:</i> Flexi Cap funds have the flexibility to invest across market capitalisations based on market conditions and fund manager discretion. They can move between large, mid, and small-cap stocks. 
            <br><i>Risk and Return:</i> These <b>mutual funds</b> offer a dynamic approach to capitalising on market opportunities and adjusting the portfolio composition to optimise returns. Suited for investors seeking flexibility in asset allocation. </p>
    
        <h4 class="custom-bullet equity-subtitle mt-3">Large & Mid-Cap Funds</h4>
        <p style="margin-left:40px;"><i>Characteristics:</i> Large Mid-cap funds invest in a combination of large-cap and mid-cap stocks, providing a balanced exposure to companies with different market capitalisations. 
            <br><i>Risk and Return:</i> This category aims to offer a blend of stability from large caps and growth potential from mid-caps. Suited for investors looking for a diversified approach within the equity space. </p>
    
        <br>
        
        
        
        <h3 class="equity-subtitle mt-4">2. Hybrid Mutual Funds:</h3><br>
        
        <p  style="margin-left:40px;">
          Hybrid mutual funds, also known as balanced funds, allocate their assets across both stocks and bonds. These funds aim to balance risk and return and are suitable for investors seeking a diversified investment strategy. Subtypes of hybrid funds include:
        </p>
    
        <h4 class="custom-bullet equity-subtitle mt-3">Conservative Hybrid Funds:</h4>
        <p style="margin-left:40px;"><i>Asset Allocation:</i> Higher allocation to debt instruments (bonds) and a smaller portion to equities 
            <br><i>Risk and Return:</i> Lower risk due to the conservative approach. Suitable for investors seeking income generation and capital preservation with moderate growth potential in their <b>investment plan.</b>  </p>


        <h4 class="custom-bullet equity-subtitle mt-3">Balanced Hybrid Funds:</h4>
        <p style="margin-left:40px;"><i>Asset Allocation:</i> Maintains a balanced mix of equity and debt, providing a moderate level of risk and return. 
            <br><i>Risk and Return:</i> Appeals to investors looking for a well-balanced portfolio with a combination of capital appreciation and income.</p>



        <h4 class="custom-bullet equity-subtitle mt-3">Aggressive Hybrid Funds:</h4>
        <p style="margin-left:40px;"><i>Asset Allocation:</i> Higher allocation to equities, making them suitable for investors with a higher risk appetite. 
            <br><i>Risk and Return:</i> Potential for higher returns but with increased volatility. Suitable for those seeking a balanced approach with more emphasis on capital appreciation, especially through <b>SIP investment.</b>  </p>



        <h4 class="custom-bullet equity-subtitle mt-3">Conservative Hybrid Funds:</h4>
        <p style="margin-left:40px;"><i>Asset Allocation:</i> Higher allocation to debt instruments (bonds) and a smaller portion to equities 
            <br><i>Risk and Return:</i> Lower risk due to the conservative approach. Suitable for investors seeking income generation and capital preservation with moderate growth potential in their <b>investment plan.</b>  </p>



        <h3 class="equity-subtitle mt-4">3. Debt Mutual Funds:</h3><br>
        
        <p  style="margin-left:40px;">
          Debt <b>mutual funds</b> invest primarily in fixed-income securities, such as government and corporate bonds. These <b>mutual funds</b> are considered lower risk compared to <b>equity funds,</b> making them suitable for conservative investors or those looking for stable income in their <b>systematic investment plan.</b> The types of debt <b>mutual funds</b> include: 
        </p>
    
        <h4 class="custom-bullet equity-subtitle mt-3">Liquid Funds:</h4>
        <p style="margin-left:40px;"><i>Investment:</i> Short-term, highly liquid investments like treasury bills and certificates of deposit.
            <br><i>Risk and Return:</i> Low-risk, low-return investments suitable for parking surplus funds or short-term goals.</p>


        <h4 class="custom-bullet equity-subtitle mt-3">Income Funds:</h4>
        <p style="margin-left:40px;"><i>Investment:</i> Invest in a mix of government and corporate bonds with varying maturities. 
            <br><i>Risk and Return:</i> Moderate risk with the goal of providing regular income. Suited for investors looking for stable returns over the medium term.</p>



        <h4 class="custom-bullet equity-subtitle mt-3">Gilt Funds:</h4>
        <p style="margin-left:40px;"><i>Investment:</i> Primarily invest in government securities, considered relatively low-risk due to government backing.
            <br><i>Interest Rate Sensitivity:</i> Sensitive to interest rate changes, impacting returns. Suited for investors seeking safety and willing to bear some interest rate risk. </p>



        <h4 class="custom-bullet equity-subtitle mt-3">Credit Opportunities Funds:</h4>
        <p style="margin-left:40px;"><i>Investment:</i> Invest in lower-rated corporate bonds (higher yield but higher risk). 
            <br><i>Risk and Return:</i> Higher potential returns come with increased credit risk. Suited for investors willing to take on more risk for potentially higher income.</p>

        <h4 class="custom-bullet equity-subtitle mt-3">Dynamic Bond Funds:</h4>
        <p style="margin-left:40px;"><i>Investment:</i> Adjusts dynamically based on interest rate expectations.
            <br><i>Risk and Return:</i> Aims to capitalise on changing interest rate scenarios. Suited for investors looking for flexibility and potential capital gains.</p>


        <br>
        <h2 class="equity-title text-center mb-4">Benefits of Investing in Mutual Funds</h2>
        <p class="equity-text">
            Investing in <b>mutual funds</b> has become a popular and practical way for individuals to build wealth and work towards long-term financial goals. With options suitable for all types of investors, mutual funds, especially when invested through a <b>Systematic Investment Plan (SIP investment),</b> offer several advantages. Here’s a look at the key benefits: 
        </p>
        
        
        <h3 class="equity-subtitle mt-5">1. Diversification Across Asset Classes</h3>
        <p style="margin-left:40px;">Mutual funds spread your money across a wide mix of assets such as stocks, bonds, and other securities. This diversification helps lower risk by ensuring that poor performance in one area can be offset by gains in another. It provides better stability and protects your overall investment portfolio. </p>


        
        <h3 class="equity-subtitle mt-5">2. SIP Investment Encourages Financial Discipline </h3>
        <p style="margin-left:40px;"><b>A Systematic Investment Plan (SIP)</b> allows you to invest a fixed amount regularly—monthly or quarterly—into a chosen mutual fund. This not only makes investing affordable but also helps average out the cost over time, reducing the impact of market volatility. SIPs encourage consistent saving habits, making them ideal for salaried individuals and first-time investors. </p>

        
        <h3 class="equity-subtitle mt-5">3. Managed by Investment Experts</h3>
        <p style="margin-left:40px;">One of the biggest advantages of mutual funds is professional fund management. Skilled and experienced fund managers handle your investments by conducting in-depth research, analysing markets, and making informed decisions. Whether you choose <b>equity funds,</b> debt funds, or balanced funds, expert management aims to maximise your returns while managing risk. </p>

        
        <h3 class="equity-subtitle mt-5">4. Flexible and Affordable Investment Options</h3>
        <p style="margin-left:40px;">Mutual funds are accessible to everyone, thanks to their flexibility and low entry points. You can begin investing with as little as ₹500 through SIPs. Plus, you have the freedom to choose your investment horizon—short-term, medium-term, or long-term—based on your financial goals. </p>


        <h3 class="equity-subtitle mt-5">5. Tax Savings with ELSS Funds </h3>
        <p style="margin-left:40px;">For those looking to reduce their tax liability, <b>Equity-Linked Savings Schemes (ELSS)</b> are an attractive choice. ELSS mutual funds qualify for deductions under Section 80C of the Income Tax Act (up to ₹1.5 lakh per year) and come with a relatively short lock-in period of three years—the shortest among tax-saving instruments. </p>

        
        <h3 class="equity-subtitle mt-5">6. Liquidity and Transparency</h3>
        <p style="margin-left:40px;">Most open-ended mutual fund schemes allow you to withdraw your money anytime, offering high liquidity when you need access to funds. Additionally, mutual funds in India are closely regulated by the <b>Securities and Exchange Board of India (SEBI),</b> ensuring transparency, fair practices, and regular performance disclosures for investors. </p>


        <p class="mt-5">With benefits like expert fund management, ease of investing, tax efficiency, and flexible contribution options, <b>mutual funds</b> are a smart choice for investors at all stages of life. </p>


        <h2 class="equity-title text-center mt-5">Why choose AUM for investing in Mutual Funds?</h2>
        <p class="equity-text mt-4">
            Investing through AUM Securities gives you the right combination of <b>trust, choice, and convenience.</b> Here's why investors prefer us:  
        </p>
        
        
        <h4 class="custom-bullet equity-subtitle mt-3">Regulated & Transparent </h4>
        <p style="margin-left:40px;">As a SEBI-registered firm, AUM ensures your <b>mutual fund investments</b> follow all regulatory standards, with full compliance on KYC and AML norms.</p>


        <h4 class="custom-bullet equity-subtitle mt-3">Wide Range of Funds</h4>
        <p style="margin-left:40px;">Choose from top-rated <b>equity funds,</b> debt funds, index funds, and <b>SIP investment</b> options, including <b>Systematic Investment Plans</b> customised to your goals. </p>


        <h4 class="custom-bullet equity-subtitle mt-3">Smart Tools & Research </h4>
        <p style="margin-left:40px;">Make informed decisions using SIP calculators, fund comparison tools, and real-time performance tracking that is suitable for both new and seasoned investors. </p>


        <h4 class="custom-bullet equity-subtitle mt-3">Client-Focused Support</h4>
        <p style="margin-left:40px;">Whether you're building long-term wealth or diversifying with <b>mutual funds,</b> our expert team provides personalised guidance every step of the way. </p>

        
        <p class="equity-text mt-4">
            Begin your journey of investing in mutual funds with AUM Securities, your trusted partner for investments, customised for your financial goals.
        </p>
        
      </div>
    </section>
    
    
    
    
    <section class="faq-section">
	    <div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
            <div class="accordion" id="riskFaqs">

                <!-- Q1 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                            What is a mutual fund, and how it works?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              A mutual fund is a professionally managed investment pool that gathers money from various investors and invests it in different financial instruments.  
                            </p> 
                                <p class="custom-bullet">Funds are invested in different assets like stocks, bonds or a mix of both.</p>
                                <p class="custom-bullet">Each investor owns a part in the fund known as a share in their total holding.</p>
                                <p class="custom-bullet">Returns are based on the performance of the underlying assets.</p>
                                <p class="custom-bullet"><b>Mutual funds</b> are handled by experts, making them ideal for beginners or passive investors. </p>
                        
                            <p class="equity-text">
                              At <b>AUM Securities</b>, we help you choose the right <b>mutual funds</b> aligned with your financial goals and risk appetite. 
                            </p>
                            
                        </div>
                    </div>
                </div>
    
                <!-- Q2 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsetwo" aria-expanded="false" aria-controls="collapseOne">
                            How does a SIP work in mutual funds? 
                        </button>
                    </h2>
                    <div id="collapsetwo" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              A <b>Systematic Investment Plan (SIP)</b> allows you to invest a fixed amount regularly in a <b>mutual fund</b> scheme.
                            </p> 
                                <p class="custom-bullet"><b>SIP</b> automates investing—monthly, quarterly, or as per your schedule. </p>
                                <p class="custom-bullet">Units are bought based on the fund’s NAV at the time of each investment.</p>
                                <p class="custom-bullet">It uses rupee cost averaging to lower purchase costs over time.</p>
                                <p class="custom-bullet">Ideal for building long-term wealth with financial discipline.</p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>, offers easy <b>SIP investment</b> setup and monitoring, making <b>mutual fund</b> investing seamless and consistent. 
                            </p>
                            
                        </div>
                    </div>
                </div>
    
                <!-- Q3 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsethree" aria-expanded="false" aria-controls="collapseOne">
                            Why should I invest in SIPs instead of lump sum investments?
                        </button>
                    </h2>
                    <div id="collapsethree" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              <b>SIPs</b> are crafted to make investing more accessible and less risky compared to lump sum investments.  
                            </p> 
                                <p class="custom-bullet"><b>SIPs</b> spread investments over time, which eventually reduces market timing risk.</p>
                                <p class="custom-bullet">Encourages aligned savings and investing habits.</p>
                                <p class="custom-bullet">More affordable and flexible—start with as low as ₹500.</p>
                                <p class="custom-bullet">Ideal for long-term goals like retirement, education, or wealth creation.</p>
                        
                            <p class="equity-text">
                              With <b>AUM Securities</b>, you can start a <b>SIP investment</b> strategy customised to your risk profile and financial objectives.
                            </p>
                            
                        </div>
                    </div>
                </div>
            
                <!-- Q4 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapseOne">
                            Can I redeem mutual fund units anytime?
                        </button>
                    </h2>
                    <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Yes, most <b>mutual funds</b> offer high liquidity and allow investors to redeem units at their convenience.
                            </p> 
                                <p class="custom-bullet">Open-ended funds can be redeemed on any business day.</p>
                                <p class="custom-bullet">The redemption amount is credited directly to your bank account.</p>
                                <p class="custom-bullet">Some funds may have exit loads or lock-in periods (e.g., ELSS). </p>
                                <p class="custom-bullet">Redemption is processed based on the applicable NAV. </p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>provides complete support for <b>mutual fund</b> transactions, including smooth redemptions when you need funds.
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q5 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapseOne">
                            Can I invest in multiple SIPs at once?
                        </button>
                    </h2>
                    <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Absolutely! You can run several <b>SIPs</b> across various <b>mutual fund</b> schemes based on your financial plans. 
                            </p> 
                                <p class="custom-bullet">Offers diversification across asset classes like equity, debt, and hybrid funds.</p>
                                <p class="custom-bullet">Helps balance risk and return across different investment horizons.</p>
                                <p class="custom-bullet"><b>SIPs</b> can be customised for each financial goal—short-term or long-term. </p>
                                <p class="custom-bullet">Easy to manage and track through a single platform. <p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>enables you to invest in multiple <b>SIPs</b> effortlessly, optimising your portfolio and goal planning. 
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q6 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapseOne">
                            Is there any advisory or consultation service available for mutual fund investments? 
                        </button>
                    </h2>
                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Yes, at <b>AUM Securities</b>, expert advisory services are available to guide you at every step of your <b>mutual fund</b> journey. 
                            </p> 
                                <p class="custom-bullet">Personalised portfolio recommendations based on your goals and risk profile. </p>
                                <p class="custom-bullet">Ongoing support for fund selection, switching, and rebalancing. </p>
                                <p class="custom-bullet">Regular performance reviews and strategy updates.</p>
                                <p class="custom-bullet">Easy communication with investment experts for queries and advice.<p>
                        
                            <p class="equity-text">
                              Choose <b>AUM Securities</b> for trusted mutual fund advisory services that simplify your investment decisions.  
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q7 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseseven" aria-expanded="false" aria-controls="collapseOne">
                            How risky are equity mutual funds? 
                        </button>
                    </h2>
                    <div id="collapseseven" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                                <b>Equity mutual funds</b> invest primarily in shares of companies and carry higher risk compared to debt funds, but with greater return potential.
                            </p> 
                                <p class="custom-bullet">Market-driven returns that may fluctuate in the short term. </p>
                                <p class="custom-bullet">Suitable for long-term investors who can tolerate volatility. </p>
                                <p class="custom-bullet">Risk varies by fund type—large-cap, mid-cap, or sectoral. </p>
                                <p class="custom-bullet">Diversified <b>equity funds</b> reduce risk compared to individual stocks. <p>
                        
                            <p class="equity-text">
                              At <b>AUM Securities</b>we assess your risk profile to recommend suitable <b>equity mutual funds</b> that align with your financial goals. 
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q8 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseeight" aria-expanded="false" aria-controls="collapseOne">
                            What happens if I miss an SIP instalment?
                        </button>
                    </h2>
                    <div id="collapseeight" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Missing a <b>SIP</b> instalment isn’t the end of the world, but it’s important to understand the implications. 
                            </p> 
                                <p class="custom-bullet">No penalties or fees are charged by the <b>mutual fund</b> house. </p>
                                <p class="custom-bullet">Your investment will simply be skipped for that period. </p>
                                <p class="custom-bullet">Frequent misses may lead to <b>SIP</b> cancellation by your bank or fund house. </p>
                                <p class="custom-bullet">Resume investing by ensuring sufficient bank balance or setting up auto-debit again. <p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>helps you manage and monitor your <b>SIP investments</b> to avoid interruptions and stay on track with your goals.
                            </p>
                            
                        </div>
                    </div>
                </div>
                
            </div>
	    </div>
    </section>
	

@endsection