@extends('layouts.app')

@section('title', 'AUM Securities: Online Trading, Equity Broking, IPO Investment Platform in India')

@section('meta_description', 'Trade equities, apply for IPOs, and invest in mutual funds with a secure, transparent, and research-driven platform. AUM Securities empowers smarter investment decisions.')

@section('meta')
    <meta name="description" content="Trade equities, apply for IPOs, and invest in mutual funds with a secure, transparent, and research-driven platform. AUM Securities empowers smarter investment decisions.">
@endsection

@section('content')
<!-- Owl Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"/>
<!-- jQuery (required) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
$(document).ready(function(){
  $(".tools-carousel").owlCarousel({
    loop: true,
    margin: 20,
    nav: true,
    dots: false,
    autoplay: true,
    autoplayTimeout: 4000,
    responsive:{
      0:{ items:1 },
      768:{ items:1 },
      992:{ items:1 }
    }
  });
});
</script>
<style>
    

.owl-carousel .owl-item img {
    display: block;
     width: 20%; 
}
</style>


    <!-- === Investment Banner Section === -->
    <section class="investment-banner-sec py-3 mt-3" style="background-color: #f5f5f5; text-align: center;">
        <div class="container">
            <h2 style="font-size: 18px; color: #333; margin: 0; font-weight: 700; font-style: italic;">
                Your gateway to smart investing starts here with 
                <span style="background: linear-gradient(90deg, #1C6A9D 0%, #7A356B 98%);
                             -webkit-background-clip: text;
                             -webkit-text-fill-color: transparent;
                             font-weight: 700;
                             font-style: italic;">
                    AUM Securities Pvt. Ltd. 
                </span>; 
                your go-to broker in India
            </h2>
        </div>
    </section>



	<section class="chart-sec">
		<div class="container">
			<div class="row">
				<div class="col-xl-6 col-lg-12 col-sm-12">
                    <div class="mktgraphsec">
                        <div class="mkttopul clearfix">
                            <ul>
                                <li class="act" id="NSE"><a href="javascript:void(0);" onclick="switch_market('NSE');">NSE</a></li>
                                <li id="BSE"><a href="javascript:void(0);" onclick="switch_market('BSE');">BSE</a></li>
                            </ul>
                            <span id="mktdate">
                                @php
                                    date_default_timezone_set('Asia/Kolkata');
                                    $current_date_and_time = date('d-M-y H:i');
                                @endphp
                                AS ON {{$current_date_and_time}} HRS IST
                            </span>
                        </div>
                        <div class="mkttopvalue clearfix">
                            <h4 id="market_index"></h4>
                            <ul>
                                <li class="li_1D act"><a href="javascript:void(0);" onclick="get_equity_period('1D');">1D</a></li>
                                <li class="li_1M"><a href="javascript:void(0);" onclick="get_equity_period('1M');">1M</a></li>
                                <li class="li_3M"><a href="javascript:void(0);" onclick="get_equity_period('3M');">3M</a></li>
                                <li class="li_1Y"><a href="javascript:void(0);" onclick="get_equity_period('1Y');">1Y</a></li>
                                <li class="li_3Y"><a href="javascript:void(0);" onclick="get_equity_period('3Y');">3Y</a></li>
                            </ul>
                        </div>
                        <div id="mktequitychart" class="mktgraph" style="overflow: hidden; text-align: left;">
                            <canvas id="nse_bse_price_chart"></canvas>
                        </div>
                        <div class="mktbtmsec clearfix">
                            <div class="globalup" id="todays_high"></div>
                            <div class="globaldown" id="todays_low"></div>
                            <!--<div id="advances"></div>
                            <div id="declines"></div>
                            <div id="unchanged"></div>-->
                        </div>
                    </div>
                </div>
				<div class="col-xl-3 col-lg-12 col-sm-12 ">
					<div class="mkttablesec">
						<div class="mkttabledata pr" style="height:100%;">
							<div class="clearfix" id="nifty50-data">
								
								
							</div>
							<div class="clearfix" id="niftybank-data">
								
								
							</div>
							<div class="clearfix" id="sensex-data">
								
								
							</div>
							<div class="clearfix" id="nasdaq-data">
								
								
							</div>
							<div class="clearfix" id="dowjones-data">
								
								
							</div>
						</div>
					</div>
				</div>
			
<div class="col-xl-3 col-lg-12 col-md-12">
    <div class="banner-form h-100">
        <!-- Heading -->
        <!--<h3>-->
        <!--    Maximise Your Returns with <span class="highlight">Zero Brokerage*</span>-->
        <!--</h3>-->
        <h5>Get started</h5>
        <!--<br>-->


        <!-- Button -->
<div style="display:flex; justify-content:center; gap:15px; flex-wrap:wrap;">
    <div class="message-btn">
        <a href="https://openaccount.aumsecurities.in" class="theme-btn btn-three" target="_blank" rel="noopener noreferrer">
            <span>Open An Account Online</span>
        </a>
    </div>
<div class="message-btn">
    <a href="https://aumsecurities.in/contact-us" class="theme-btn btn-three" target="_blank" rel="noopener noreferrer">
        <span>Open An Account Offline</span>
        <div class="text-box">
            <p style="font-size:14px; line-height:17px;">
                (Do visit HO / visit AP office / by phone / RM / customer care)
            </p>
        </div>
    </a>
</div>

<style>
    .message-btn a {
        color: white; /* default text color */
        display: inline-block;
        text-align: center;
        transition: color 0.3s ease;
    }

    /* Apply hover to entire a block */
    .message-btn a:hover {
        color: #116a9a;
    }

    /* Make sure child text (span + p) inherits color */
    .message-btn a span,
    .message-btn a p {
        color: inherit;
        transition: inherit;
    }
</style>
    <div class="message-btn">
        <a href="https://openaccount.aumsecurities.in/re-ekyc" class="theme-btn btn-three" target="_blank" rel="noopener noreferrer">
            <span>Update Account Details</span>
        </a>
    </div>
</div>


        <br>
        <!-- Image -->
        <img src="https://aumsecurities.in/public/frontend/images/199711464_465db89b-1e0c-4170-8bac-4e9ceaa3b318.svg" 
             alt="Open Account" 
             class="img-fluid mb-4" />

        <!-- Info Links -->
        <div class="info-links">
            <p class="info-text" style="
    margin-top: -26px;
">For more information, click on the below links:</p>
            <ul class="info-list">
                <li>
                    &#x2022; <a href="{{ asset('public/assets/documents/ONLINE_ACCOUNT_PROCESS.pdf') }}" 
                       target="_blank" class="info-link">
                       Account Opening Process
                    </a>
                </li>
                <li>
                    &#x2022; <a href="{{ asset('public/assets/documents/CLOSURE_SOP.pdf') }}" 
                       target="_blank" class="info-link">
                        Account Closure / Modification Process
                    </a>
                </li>
            </ul>
            <br>
        </div>
    </div>
</div>
			</div>
		</div>
	</section>


	<section class="cus-chart-sec">
		<div class="container">
			<div class="row">
			    {{-- Top Gainers/Losers --}}
			    <div class="col-xl-4 col-lg-12 col-sm-12 ">
					<div class="mkttablesec">
						<div class="mkttablehead">
							<select id="top_selection">
								<option value="Gain">Top Gainers</option>
								<option value="Lose">Top Losers</option>
								<!--<option value="Volume">Top Volume</option>-->
								<!--<option value="Value">Top Value</option>-->
							</select>
							<select id="exchange_selection">
								<option value="BSE">BSE</option>
								<option selected="selected" value="NSE">NSE</option>
							</select>
							<a href="{{ route('top_gainers_and_losers') }}" id="home-top-gain-link" class="mkthomeMore">MORE</a>
						</div>
						<div id="stock_data_container" class="mkttabledata pr">
							

						</div>
					</div>
				</div>
				
			    {{-- Only Buyers/Sellers --}}
				<!--<div class="col-xl-4 col-lg-12 col-sm-12 ">
					<div class="mkttablesec">
						<div class="mkttablehead">
							<select id="buyers_sellers_selection">
								<option value="B">Only Buyers</option>
								<option value="S">Only Sellers</option>
							</select>
							<select id="buyers_sellers_exchange_selection">
								{{-- <option value="BSE">BSE</option> --}}
								<option selected="selected" value="NSE">All NSE</option>
							</select>
							<a href="{{ route('nse_bse_buyers_and_sellers') }}" id="home-top-gain-link" class="mkthomeMore">MORE</a>
						</div>
						<div id="buyers_sellers_data_container" class="mkttabledata pr">

							
						</div>
					</div>
				</div>-->

				{{-- Most Active Value --}}
				<div class="col-xl-4 col-lg-12 col-sm-12 ">
					<div class="mkttablesec">
						<div class="mkttablehead">
							<select id="value_selection">
								<option value="Active Value" selected="selected">Most Active Value</option>
								<!--<option value="Active Volume">Most Active Volume</option>-->
							</select>
							<select id="value_exchange_selection">
								<option value="BSE">BSE</option>
								<option selected="selected" value="NSE">NSE</option>
							</select>
							<a href="{{ route('nse_bse_active_volume_analysis') }}" id="home-top-gain-link" class="mkthomeMore">MORE</a>
						</div>
						<div id="value_data_container" class="mkttabledata pr">

							
						</div>
					</div>
				</div>
				
				{{-- Most Active Volume --}}
				<div class="col-xl-4 col-lg-12 col-sm-12 ">
					<div class="mkttablesec">
						<div class="mkttablehead">
							<select id="volume_selection">
								<!--<option value="Active Value" selected="selected">Most Active Value</option>-->
								<option value="Active Volume" selected>Most Active Volume</option>
							</select>
							<select id="volume_exchange_selection">
								<option value="BSE">BSE</option>
								<option selected="selected" value="NSE">NSE</option>
							</select>
							<a href="{{ route('nse_bse_active_volume_analysis') }}" id="home-top-gain-link" class="mkthomeMore">MORE</a>
						</div>
						<div id="volume_data_container" class="mkttabledata pr">

							
						</div>
					</div>
				</div>

				{{-- 52 Week Highs/Lows --}}
				<!--<div class="col-xl-4 col-lg-12 col-sm-12">
					<div class="mkttablesec">
						<div class="mkttablehead">
							<select id="highs_lows_selection">For more information, click on the below links:


								<option value="High">52 Week High</option>
								<option value="Low">52 Week Low</option>
							</select>
							<select id="highs_lows_exchange_selection">
								<option value="BSE">BSE</option>
								<option selected="selected" value="NSE">NSE</option>
							</select>
							<a href="{{ route('highest_lowest_stock_price') }}" id="home-top-gain-link" class="mkthomeMore">MORE</a>
						</div>
						<div id="highs_lows_data_container" class="mkttabledata pr">
							

						</div>
					</div>
				</div>-->

				{{-- 5 Days Up/Down --}}
				<!--<div class="col-xl-4 col-lg-12 col-sm-12 mT50">
					<div class="mkttablesec">
						<div class="mkttablehead">
							<select id="days_up_down_selection">
								<option value="U">5 Days Up</option>
								<option value="D">5 Days Down</option>
							</select>
							<select id="days_up_down_exchange_selection">
								<option value="BSE">BSE</option>
								<option selected="selected" value="NSE">NSE</option>
							</select>
							<a href="{{ route('five_days_up_and_down') }}" id="home-top-gain-link" class="mkthomeMore">MORE</a>
						</div>
						<div id="days_up_down_data_container" class="mkttabledata pr">
							
							
						</div>
					</div>
				</div>-->
			</div>
			<!--<div class="row">
				<div class="col-md-12">
					<div class="homenfodetails clearfix">
						<div class="nfoleft">
							<select id="nfocategory" onchange="bindNFOUpdates(this.value);" data-gtm-form-interact-field-id="0">
								<option value="Fnfo$ASC">Forthcoming NFO</option>
								<option value="Enfo$DESC" selected="selected">Existing NFO</option>
								<option value="nfoFMP">Latest FMP Series</option>
							</select>
							<i class="fa fa-angle-down"></i>
						</div>
						<div class="nforight gutterpadding">
							<div class="row no-gutter">
								<div class="col-md-3 col-sm-6">
									<div class="nfobox">
										<a href="https://www.nirmalbang.com/mutual-funds/nfo-details/View/48827" title="Aditya Birla SL FMP-UU-91D-Reg(G)">
											Aditya Birla SL FMP-UU-91D-Reg(G)
										</a><span>Close Date: <b>06-May-2024</b></span>
									</div>
								</div>
								<div class="col-md-3 col-sm-6">
									<div class="nfobox">
										<a href="https://www.nirmalbang.com/mutual-funds/nfo-details/View/48829" title="Aditya Birla SL FMP-UU-91D(G)-Direct Plan">
											Aditya Birla SL FMP-UU-91D(G)-Direct Plan
										</a><span>Close Date: <b>06-May-2024</b></span>
									</div>
								</div>
								<div class="col-md-3 col-sm-6">
									<div class="nfobox">
										<a href="https://www.nirmalbang.com/mutual-funds/nfo-details/View/48469" title="Aditya Birla SL Nifty PSE ETF">
											Aditya Birla SL Nifty PSE ETF
										</a><span>Close Date: <b>16-May-2024</b></span>
									</div>
								</div>
								<div class="col-md-3 col-sm-6">
									<div class="nfobox border-hide">
										<a href="https://www.nirmalbang.com/mutual-funds/nfo-details/View/48681" title="Mirae Asset Nifty MidSmallcap400 Momentum Quality 100 ETF">
											Mirae Asset Nifty MidSmallcap400 Momentum Quality 100 ETF
										</a><span>Close Date: <b>17-May-2024</b></span>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>-->
		</div>
	</section>
	
	<section class="explore-endless-sec">
	    <div class="container">
	        <div class="row">
	            <div class="col-lg-12 col-md-12 col-sm-12">
	                <div class="expolre-endless-title-sec">
	                    <h2>Explore endless paths to financial growth</h2>
	                    <p>Take the first step toward smarter online trading with AUM Securities, your trusted online trading platform, in building tomorrow’s success through today’s expertise.</p>
                    </div>
                </div>
            </div>
            <div class="explore-endless-listing-sec">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="explore-endless-col-sec">
                <a href="https://aumsecurities.in/equity">
                  <div class="eecol-inner-sec">
                    <div class="ee-col-icon-box">
                      <img src="https://aumsecurities.in/public/assets/images/icons/equity-icon.png" alt="Equity Market Icon">
                    </div>
                    <h5>Equity</h5>
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                        width="28" height="28">
                        <rect width="28" height="28" fill="#C4C4C4"></rect>
                      </mask>
                      <g mask="url(#mask0_4243_171381)">
                        <path
                          d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z"
                          fill="#5B6471"></path>
                      </g>
                    </svg>
                  </div>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="explore-endless-col-sec">
                <a href="https://aumsecurities.in/f-and-o">
                  <div class="eecol-inner-sec">
                    <div class="ee-col-icon-box">
                      <img src="https://aumsecurities.in/public/assets/images/icons/hot-stock.png" alt="Hot Stock Icon">
                    </div>
                    <h5>F&O</h5>
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                        width="28" height="28">
                        <rect width="28" height="28" fill="#C4C4C4"></rect>
                      </mask>
                      <g mask="url(#mask0_4243_171381)">
                        <path
                          d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z"
                          fill="#5B6471"></path>
                      </g>
                    </svg>
                  </div>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="explore-endless-col-sec">
                <a href="https://aumsecurities.in/ipo">
                  <div class="eecol-inner-sec">
                    <div class="ee-col-icon-box">
                      <img src="https://aumsecurities.in/public/assets/images/icons/price-analysis.png" alt="Price Analysis Icon">
                    </div>
                    <h5>IPO</h5>
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                        width="28" height="28">
                        <rect width="28" height="28" fill="#C4C4C4"></rect>
                      </mask>
                      <g mask="url(#mask0_4243_171381)">
                        <path
                          d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z"
                          fill="#5B6471"></path>
                      </g>
                    </svg>
                  </div>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="explore-endless-col-sec">
                <a href="https://aumsecurities.in/mutual-funds">
                  <div class="eecol-inner-sec">
                    <div class="ee-col-icon-box">
                      <img src="https://aumsecurities.in/public/assets/images/icons/volume-analysis.png" alt="Volume Analysis Market Icon">
                    </div>
                    <h5>Mutual Funds</h5>
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                        width="28" height="28">
                        <rect width="28" height="28" fill="#C4C4C4"></rect>
                      </mask>
                      <g mask="url(#mask0_4243_171381)">
                        <path
                          d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z"
                          fill="#5B6471"></path>
                      </g>
                    </svg>
                  </div>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="explore-endless-col-sec">
                <a href="https://aumsecurities.in/investguru">
                  <div class="eecol-inner-sec">
                    <div class="ee-col-icon-box">
                      <img src="https://aumsecurities.in/public/assets/images/icons/index-analysis.png" alt="Index Analysis Icon">
                    </div>
                    <h5>InvestGuru</h5>
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                        width="28" height="28">
                        <rect width="28" height="28" fill="#C4C4C4"></rect>
                      </mask>
                      <g mask="url(#mask0_4243_171381)">
                        <path
                          d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z"
                          fill="#5B6471"></path>
                      </g>
                    </svg>
                  </div>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="explore-endless-col-sec">
                <a href="https://aumsecurities.in/comming-soon">
                  <div class="eecol-inner-sec">
                    <div class="ee-col-icon-box">
                      <img src="https://aumsecurities.in/public/assets/images/icons/other-markets.png" alt="Global and Other Markets Icon">
                    </div>
                    <h5>Research</h5>
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                        width="28" height="28">
                        <rect width="28" height="28" fill="#C4C4C4"></rect>
                      </mask>
                      <g mask="url(#mask0_4243_171381)">
                        <path
                          d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z"
                          fill="#5B6471"></path>
                      </g>
                    </svg>
                  </div>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="explore-endless-col-sec">
                <a href="https://aumsecurities.in/support-center">
                  <div class="eecol-inner-sec">
                    <div class="ee-col-icon-box">
                      <img src="https://aumsecurities.in/public/assets/images/icons/fundamental-analysis.png" alt="Fundamental Analysis Icon">
                    </div>
                    <h5>Support Centre</h5>
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                        width="28" height="28">
                        <rect width="28" height="28" fill="#C4C4C4"></rect>
                      </mask>
                      <g mask="url(#mask0_4243_171381)">
                        <path
                          d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z"
                          fill="#5B6471"></path>
                      </g>
                    </svg>
                  </div>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="explore-endless-col-sec">
                <a href="https://aumsecurities.in/pricing">
                  <div class="eecol-inner-sec">
                    <div class="ee-col-icon-box">
                      <img src="https://aumsecurities.in/public/assets/images/icons/sector-performance.png" alt="Sector Performance Icon">
                    </div>
                    <h5>Pricing</h5>
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                        width="28" height="28">
                        <rect width="28" height="28" fill="#C4C4C4"></rect>
                      </mask>
                      <g mask="url(#mask0_4243_171381)">
                        <path
                          d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z"
                          fill="#5B6471"></path>
                      </g>
                    </svg>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
	
	<section class="platform-section sec-pad">
		<video id="background-video" autoplay="" loop="" muted=""
			poster="https://assets.codepen.io/6093409/river.jpg">
			<source src="assets/images/about-video.mp4" type="video/mp4">
		</video>
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-10 col-md-12 col-sm-12 content-column offset-lg-1">
					<div class="content-box text-center">
						<div class="sec-title">
							<span class="sub-title">About Us
							</span>
							<h2 class="wow fadeInUp"><span>Redefining Investing</span> in India</h2>
						</div>
						<div class="text-box">
							<p>
								Welcome to AUM Securities Pvt. Ltd. , where innovation meets integrity in the world of stock
								trading. As a dynamic startup in the heart of India, we offer a refre&shy;shing
								outlook on financial markets, transforming how you handle investme&shy;nts
								and trades. At AUM, we believe in empowering every investor with the right resources
								and opportunities needed to thrive in the stock market.
							</p>
						</div>
						<div class="lower-box">
							<div class="btn-box">
								<a href="{{ route('about_us') }}" class="theme-btn"><span>Read More</span></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- courses-section -->
<!--<section class="courses-section news-update centred">
		<div class="container">
			<div class="sec-title wow fadeInUp">
				<h2><span>News</span> Updates
				</h2>
			</div>
			<div class="courses-tab">
				<div class="tab-btns courses-tab-btns">
					<div class="p-tab-btn active-btn" data-tab="#tab-1">
						<h5>All</h5>
					</div>
					<div class="p-tab-btn" data-tab="#tab-2">
						<h5>Global Market</h5>
					</div>
					<div class="p-tab-btn" data-tab="#tab-3">
						<h5>IPO</h5>
					</div>
					<div class="p-tab-btn" data-tab="#tab-4">
						<h5>Indian Market</h5>
					</div>
					<div class="p-tab-btn" data-tab="#tab-5">
						<h5>Mutual Funds</h5>
					</div>
					<div class="p-tab-btn" data-tab="#tab-6">
						<h5>Corporate Actions</h5>
					</div>
					<div class="p-tab-btn" data-tab="#tab-7">
						<h5>Currencies</h5>
					</div>
					<div class="p-tab-btn" data-tab="#tab-8">
						<h5>Budget</h5>
					</div>
				</div>
				<div class="container">
					<div class="p-tabs-content">
						<div class="p-tab active-tab" id="tab-1">
							<div class="three-item-carousel owl-carousel owl-theme">
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a>
											</h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="p-tab" id="tab-2">
							<div class="three-item-carousel owl-carousel owl-theme">
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="p-tab" id="tab-3">
							<div class="three-item-carousel owl-carousel owl-theme">
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="p-tab" id="tab-4">
							<div class="three-item-carousel owl-carousel owl-theme">
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="p-tab" id="tab-5">
							<div class="three-item-carousel owl-carousel owl-theme">
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="p-tab" id="tab-6">
							<div class="three-item-carousel owl-carousel owl-theme">
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="p-tab" id="tab-7">
							<div class="three-item-carousel owl-carousel owl-theme">
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="p-tab" id="tab-8">
							<div class="three-item-carousel owl-carousel owl-theme">
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a>
											</h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
								<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms"
									data-wow-duration="1500ms">
									<div class="inner-box">
										<div class="lower-content">
											<h3><a href="#">GSPL share breaks the fall, gains despite UBS 'sell</a></h3>
											<div class="date">Apr 24, 2024 | 12:52 PM</div>
											<p>
												The Gujrat State Petronet  sharetraded 3 percent higher early on April 24 in a huge relief for investors aft...
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>-->
	<!-- courses-section end -->
	<section class="Free-Research-Tools">
		<div class="container">
		    <h2 style="text-align: center;">Sign up to gain full access to our research advisory<br>& cutting-edge trading features</h2><br><br>


		    <div class="row align-items-center expert-cell">
				<div class="col-lg-8 col-md-12">
					<div class="content-box">
						<h2 class="wow fadeInUp"><span>Expert</span> Research Calls</h2>
						<p>
							Elevate your investment game with insights curated by seasoned professionals. Navigate market intricacies with clarity and seize opportunities with confidence.
						</p>
						<p>
							AUM Securities Pvt. Ltd. , your partner in decoding the investment landscape for strategic success.
						</p>
						</ul>
					</div>
				</div>
				<div class="col-lg-4 col-md-12">
					<figure class="image-box wow fadeInRight"><img src="{{asset('public/frontend/images/icons/Expert-Research-Calls.png')}}" alt="Expert Research Calls Icon"></figure>
				</div>
			</div>
			
			<!--<div class="row align-items-center">-->
			<!--	<div class="col-lg-6 col-md-12">-->
			<!--		<figure class="image-box wow fadeInLeft" ><img src="{{asset('public/frontend/images/icons/Free-Research-Tools.png')}}" alt=""></figure>-->
			<!--	</div>-->
			<!--	<div class="col-lg-6 col-md-12">-->
			<!--		<div class="content-box">-->
			<!--			<h2 class="wow fadeInUp"><span>Free</span> Research Tools</h2>-->
			<!--			<p>-->
			<!--				Delve into market dynamics and stock evaluations effortlessly. By democratizing access to essential data, investors cultivate a deeper understanding of financial landscapes.-->
			<!--			</p>-->
			<!--			<p>-->
			<!--				AUM Securities creates a pathway where knowledge fuels prosperity, shaping a more enlightened investment-->
			<!--			</p>-->
			<!--			</ul>-->
			<!--		</div>-->
			<!--	</div>-->
			<!--</div>-->
			
			<div class="row align-items-center">
				<div class="col-lg-6 col-md-12">
					<figure class="image-box wow fadeInLeft" ><img src="{{asset('public/frontend/images/icons/Free-Research-Tools.png')}}" alt="Free Research Tools Icon"></figure>
				</div>
				<div class="col-lg-6 col-md-12">
					<div class="content-box">
						<h2 class="wow fadeInUp"><span>Free</span> Research Tools</h2>
						<p>
							Delve into market dynamics and stock evaluations effortlessly. By democratizing access to essential data, investors cultivate a deeper understanding of financial landscapes.
						</p>
						<p>
							AUM Securities Pvt. Ltd. creates a pathway where knowledge fuels prosperity, shaping a more enlightened investment
						</p>
						</ul>
					</div>
				</div>
			</div>
			
			
			<!--<div class="row align-items-center expert-cell">-->
			<!--	<div class="col-lg-8 col-md-12">-->
			<!--		<div class="content-box">-->
			<!--			<h2 class="wow fadeInUp"><span>Expert</span> Research Calls</h2>-->
			<!--			<p>-->
			<!--				Elevate your investment game with insights curated by seasoned professionals. Navigate market intricacies with clarity and seize opportunities with confidence.-->
			<!--			</p>-->
			<!--			<p>-->
			<!--				AUM Securities, your partner in decoding the investment landscape for strategic success.-->
			<!--			</p>-->
			<!--			</ul>-->
			<!--		</div>-->
			<!--	</div>-->
			<!--	<div class="col-lg-4 col-md-12">-->
			<!--		<figure class="image-box wow fadeInRight"><img src="{{asset('public/frontend/images/icons/Expert-Research-Calls.png')}}" alt=""></figure>-->
			<!--	</div>-->
			<!--</div>-->
		</div>
	</section>
	<section class="tools-section">
		<div class="container">
			<div class="sec-title text-center">
				<h2 class="wow fadeInUp"><span>Calculate</span> Brokerage</span></h2>
				<p>
					This tool provides you with essential calculations to help you<br/> plan your investments and trades effectively.
				</p>
			</div>
			<div class="row clearfix">
				<div class="col-lg-6 col-md-12 col-sm-12 image-column">
					<figure class="image-box wow fadeInLeft" ><img src="{{asset('public/frontend/images/icons/calculator.png')}}" alt="Financial Calculator Icon"></figure>
				</div>
				<div class="col-lg-6 col-md-12 col-sm-12 content-column">
					<div class="content-box">
						<div class="tools-carousel owl-carousel owl-theme owl-dots-none">
							<div class="tools-block-one">
								<div class="inner-box">
									<div class="overlay-title">
										<span class="count-text">02</span>
										<h3>Margin Calulator1222</h3>
									</div>
									<div class="overlay-title style-two">
										<span class="count-text">03</span>
										<h3>SIP Calculator</h3>
									</div>
									<div class="title-box">
										<h3><a href="{{ route('sip_calculator') }}"><img src="{{asset('public/frontend/images/slider/Calculator-1.png')}}" alt="Financial Calculator Illustration">
											Brokerage Calculator</a>
										</h3>
										<span class="count-text">01</span>
									</div>
									<div class="text-box">
										<p>Determine the exact brokerage costs for your trades, making it easier to manage and minimise trading expenses.
										</p>
									</div>
								</div>
							</div>
							<div class="tools-block-one">
								<div class="inner-box">
									<div class="overlay-title">
										<span class="count-text">03</span>
										<h3>SIP Calculator</h3>
									</div>
									<div class="overlay-title style-two">
										<span class="count-text">01</span>
										<h3>Brokerage Calculator</h3>
									</div>
									<!-- <div class="icon-box">
										<div class="icon"><img src="assets/images/slider/Calculator-1.png" alt=""></div>
									</div> -->
									<div class="title-box">
										<h3><a href="{{ route('sip_calculator') }}"><img src="{{asset('public/frontend/images/slider/Calculator-1.png')}}" alt="">Margin Calulator</a></h3>
										<span class="count-text">02</span>
									</div>
									<div class="text-box">
										<p>Calculate the margin required to place trades, ensuring you optimise your trading capital effectively.</p>
									</div>
								</div>
							</div>
							<div class="tools-block-one">
								<div class="inner-box">
									<div class="overlay-title">
										<span class="count-text">01</span>
										<h3>Brokerage Calculator</h3>
									</div>
									<div class="overlay-title style-two">
										<span class="count-text">02</span>
										<h3>Margin Calulator</h3>
									</div>
									<!-- <div class="icon-box">
										<div class="icon"><img src="assets/images/slider/Calculator-1.png" alt=""></div>
									</div> -->
									<div class="title-box">
										<h3><a href="{{ route('sip_calculator') }}"><img src="{{asset('public/frontend/images/slider/Calculator-1.png')}}" alt=""> SIP Calculator</a></h3>
										<span class="count-text">03</span>
									</div>
									<div class="text-box">
										<p>Plan your investment journey by estimating returns for systematic monthly investments, helping you achieve your financial goals.</p>
									</div>
								</div>
							</div>
						</div>
						<div class="link-box">
							<a href="{{ route('sip_calculator') }}"><span>Explore all Calculators</span></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	
	<section class="sebi-six-col-home-sec">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="sebi-six-title-sec">
              <p>AUM Securities is a SEBI-registered stock brokerage company that offers a complete trading experience
                to both newcomers and pros with powerful tools and real-time insights. We provide:</p>
            </div>
          </div>
        </div>

        <div class="sebi-six-main-sub-sec">
          <div class="row justify-content-center">

            <!--<div class="col-12 col-sm-12 col-md-12 col-lg-6">-->
            <!--  <div class="sebi-six-sub-col">-->
            <!--    <div class="ssms-content-sec">-->
            <!--      <div class="row">-->
            <!--        <div class="col-lg-2 col-md-2 col-sm-12">-->
            <!--          <div class="ssms-icon-sec">-->
            <!--            <img src="https://aumsecurities.in/public/frontend/images/icons/zero-brokerage.png" alt="Zero Brokerage Trading Icon">-->
            <!--          </div>-->
            <!--        </div>-->
            <!--        <div class="col-lg-10 col-md-10 col-sm-12">-->
            <!--          <div class="ssms-para-sec">-->
            <!--            <h5>Zero brokerage on all trades (for first 3 months)</h5>-->
            <!--            <p>Start trading with no brokerage charges for the first three months. From exploring-->
            <!--              investments-->
            <!--              to-->
            <!--              expanding your portfolio, this offer helps you to save your initial investment on our secure-->
            <!--              online-->
            <!--              trading platform.</p>-->
            <!--          </div>-->
            <!--        </div>-->
            <!--      </div>-->
            <!--    </div>-->
            <!--  </div>-->
            <!--</div>-->
            
            <div class="col-12 col-sm-12 col-md-12 col-lg-6">
              <div class="sebi-six-sub-col">
                <div class="ssms-content-sec">
                  <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-12">
                      <div class="ssms-icon-sec">
                        <img src="https://aumsecurities.in/public/frontend/images/icons/equity-fo-ipos-mutual-funds.png" alt="Equity, F&O, IPOs and Mutual Funds Icon">
                      </div>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-12">
                      <div class="ssms-para-sec">
                        <h5>Equity, F&O, IPOs, mutual funds, etc.</h5>
                        <p>Buy and sell across multiple segments, including equities, F&O, IPOs, and mutual funds—all
                          through one simplified platform. Our trading app is built for ease, making it ideal for
                          everyone.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-6">
              <div class="sebi-six-sub-col">
                <div class="ssms-content-sec">
                  <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-12">
                      <div class="ssms-icon-sec">
                        <img src="https://aumsecurities.in/public/frontend/images/icons/research-tools-expert-research-calls.png" alt="Expert Research Calls and Tools Icon">
                      </div>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-12">
                      <div class="ssms-para-sec">
                        <h5>Research tools & expert research calls</h5>
                        <p>Take a right and informed trading decision with access to our research tools and expert
                          commentaries that can help to understand the market trends and maximize your investment.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-6">
              <div class="sebi-six-sub-col">
                <div class="ssms-content-sec">
                  <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-12">
                      <div class="ssms-icon-sec">
                        <img src="https://aumsecurities.in/public/frontend/images/icons/calculators-brokerage-margin-sip.png" alt="Brokerage, Margin & SIP Calculators Icon">
                      </div>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-12">
                      <div class="ssms-para-sec">
                        <h5>Calculators: Brokerage, Margin, SIP, etc.</h5>
                        <p>Use our easy-to-use calculators to estimate brokerage fees, plan Systematic Investment Plans
                          (SIPs), and check margin requirements. These tools are especially useful for those just
                          getting started with online trading.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-6">
              <div class="sebi-six-sub-col">
                <div class="ssms-content-sec">
                  <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-12">
                      <div class="ssms-icon-sec">
                        <img src="https://aumsecurities.in/public/frontend/images/icons/market-data.png" alt="Market Data Icon">
                      </div>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-12">
                      <div class="ssms-para-sec">
                        <h5>Live market data: Top gainers/losers, active stocks, indices, etc.</h5>
                        <p>Stay connected to the markets with real-time information on top-performing stocks, most
                          active shares, biggest losers, and key index movements. Our platform ensures you never miss a
                          market move.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-6">
              <div class="sebi-six-sub-col">
                <div class="ssms-content-sec">
                  <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-12">
                      <div class="ssms-icon-sec">
                        <img src="https://aumsecurities.in/public/frontend/images/icons/trading.png" alt="Online Trading Icon">
                      </div>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-12">
                      <div class="ssms-para-sec">
                        <h5>Beginner-Friendly Trading Experience</h5>
                        <p>Designed with simplicity in mind, our trading app for beginners offers a smooth and intuitive
                          experience. Learn the ropes of trading while using powerful tools—all in one easy-to-navigate
                          platform.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>


          </div>
        </div>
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
            What is the difference between a demat account and a trading account?
        </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            The ones who want to start with online share trading, understanding the difference between a demat account and a trading account is very important. Both are essential components of seamless online trading through a trusted stockbroker in India.
            <br><br>
            <strong>1. Demat Account:</strong> This account holds your shares and securities in electronic form, eliminating physical certificates. It acts as a secure digital locker for all your investments, maintained by a SEBI-registered broker.
            <br><br>
            <strong>2. Trading Account:</strong> This is the account you use to buy and sell shares in real-time trading. It connects you to the stock market via a reliable online trading platform or trading app for beginners.
            <br><br>
            <strong>3. Working Together:</strong> When you execute trades through your online share trading account or trading platform, your trading account places the order, and the demat account holds the shares safely.
            <br><br>
            AUM Securities offers easy account opening for both demat and trading accounts. As a SEBI-registered broker, we provide real-time trading, making it one of the reliable brokers for intraday trading.
        </div>
    </div>
</div>


       <!-- Q2 -->
       <div class="accordion-item">
    <h2 class="accordion-header" id="headingTwo">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
            What documents are needed to open a trading & Demat account (KYC, PAN, address proof, etc.)?
        </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Opening a trading account and demat account with a reliable SEBI-registered broker requires submitting a few essential documents to complete your KYC (Know Your Customer) process:
            <br><br>
            <ul class="list-unstyled ps-3">
                <li> • <strong>PAN Card:</strong> This is mandatory for identity verification and tax purposes.</li>
                <li> • <strong>Address Proof:</strong> Documents like Aadhaar card, passport, driving license, or utility bills are accepted.</li>
                <li> • <strong>Proof of Identity:</strong> Sometimes, additional ID like a passport or voter ID may be requested.</li>
                <li> • <strong>Passport-sized Photographs:</strong> Recent photos for account records.</li>
                <li> • <strong>Bank Proof:</strong> A cancelled cheque or bank statement to link your bank account for transactions.</li>
            </ul><br>
            <p>
                AUM Securities, recognised as one of the trusted online stockbrokers in India, simplifies the documentation process for opening your online share trading account. Our user-friendly trading platform and expert support make account setup fast and hassle-free.
            </p>
        </div>
    </div>
</div>

        <!-- Q3 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    How to check an upcoming IPO in India?
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#riskFaqs">
                <div class="accordion-body">
                    Keeping track of upcoming IPOs is essential for investors looking to participate early in promising companies. Here’s how you can easily check upcoming IPOs in India:
                    <br><br>
                    <ul class="list-unstyled ps-3">
                        <li> • <strong>Stockbroker Websites and Apps:</strong> Leading online stockbrokers and trading platforms often list details of upcoming IPOs, including issue dates and subscription information.</li>
                        <li> • <strong>SEBI and Stock Exchange Portals:</strong> The official websites of SEBI and stock exchanges like NSE and BSE regularly update IPO calendars.</li>
                        <li> • <strong>Financial News and Share Trading Platforms:</strong> Many of the best stock trading platforms provide real-time updates and notifications about new IPO launches.</li>
                    </ul>
                    <br>
                    <p>
                        With AUM Securities, investors can stay informed and make the most of IPO opportunities using a secure and reliable online trading platform.
                    </p>
                </div>
            </div>
        </div>
<!-- Q4 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingFour">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
            What is the difference between a growth plan vs a dividend plan in a mutual fund?
        </button>
    </h2>
    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Choosing between a growth plan and a dividend plan in mutual funds depends on your investment goals and income needs. Here’s a quick comparison:
            <br><br>
            <ul class="list-unstyled ps-3">
                <li> • <strong>Growth Plan:</strong> In this plan, the returns earned by the mutual fund are reinvested back into the scheme. You do not receive periodic payouts, and your investment value grows over time. It’s ideal for investors looking for long-term investing and wealth accumulation.</li>
                <li> • <strong>Dividend Plan:</strong> This plan pays out dividends to investors at regular intervals when the fund earns profits. It suits those who want regular income from their investments rather than capital appreciation.</li>
                <li> • <strong>Tax Implications:</strong> Growth plans typically lead to capital gains taxation on redemption, whereas dividend plans may have dividend distribution tax and different tax treatments.</li>
            </ul>
            <br>
            <p>
                AUM Securities, a SEBI-registered broker, offers access to various mutual funds through their online trading platform. Investors can conveniently choose plans that align with their financial goals using AUM Securities’ investment services.
            </p>
        </div>
    </div>
</div>
<!-- Q5 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingFive">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
            What kind of returns can I expect from shares or mutual funds?
        </button>
    </h2>
    <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Investing in shares or mutual funds can offer solid returns, but results vary based on market conditions, risk level, and how long you stay invested.<br><br>
            <li> • Direct shares can deliver 12–20% annual returns over the long term but carry higher risk. </li>
            <li> • Equity mutual funds (large-cap, mid-cap) typically offer 10–15% returns if held for 5+ years. </li>
            <li> • Debt mutual funds are lower risk and return around 6–9% annually. </li>
            <li> • Hybrid funds give a balanced return of 8–12%, mixing equity and debt. </li><br>
           AUM Securities provides expert support, real-time trading, and access to one of the best stock trading platforms in India. Whether you're a long-term investor or need a trading app for beginners, we offer a seamless online share trading account experience with reliable service and research.
        </div>
    </div>
</div>

<!-- Q6 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingSix">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
            How do I start investing in the stock market in India?
        </button>
    </h2>
    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Getting started with stock market investing in India is simple if you follow the right steps:
            <li> • Open a Demat and trading account with a SEBI-registered broker like AUM Securities. </li>
            <li> • Complete KYC verification using your PAN, Aadhaar, and bank details. </li>
            <li> • Fund your account and research stocks or mutual funds based on your goals. </li>
            <li> • Use a reliable online trading platform to start buying and selling. </li><br>
            AUM Securities, considered among the trusted stockbrokers in India, offers everything from real-time trading tools to expert guidance for both new and experienced investors. With our smooth share trading account setup and user-friendly interface, investing becomes efficient, secure, and goal orientated.
        </div>
    </div>
</div>

<!-- Q7 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingSeven">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
            Is mutual fund investment safe and profitable?
        </button>
    </h2>
    <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Mutual funds are a popular choice for investors in India looking for a balance between safety and returns. As a part of regulated online trading and wealth-building, mutual funds can be both safe and profitable when chosen wisely through a trusted SEBI-registered broker. </li>
            <li> • Equity mutual funds, available on top stock trading platforms, can give 10–15% returns annually over the long term, though they carry moderate market risk. </li>
            <li> • Debt mutual funds are safer options, ideal for conservative investors, offering 6–9% returns with lower volatility — suitable for those using a trading app for beginners. </li>
            <li> • Hybrid funds, available via most online brokerage accounts, combine equity and debt for balanced risk and steady returns. </li>
            <li> • Investing through a reliable online share trading account helps you diversify and automate your investments securely. </li><br>
            AUM Securities offers expert guidance and tools through its online trading platform. With features like fund recommendations and easy access to mutual funds, AUM stands out as a reliable trading platform for both beginners and long-term investors.
        </div>
    </div>
</div>

<!-- Q8 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingEight">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
            Is it necessary to choose a SEBI-registered broker for stock trading in India?
        </button>
    </h2>
    <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Choosing a SEBI-registered broker is a must for safe, legal online trading in India.<br><br>
            <li> • SEBI registration means the stockbroker is regulated and must follow investor protection norms. </li>
            <li> • It lowers the risk of fraud or malpractices in real-time trading and online share trading. </li>
            <li> • Many services (like access to stock exchanges) are granted only to brokers with SEBI approval. </li>
            <li> • builds trust: only SEBI-registered online stockbrokers can reliably use stock trading platforms in India. </li><br>
            AUM Securities is a fully SEBI-registered broker, delivering secure online share trading and compliance you can trust.
        </div>
    </div>
</div>

<!-- Q9 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingNine">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
            Which online stockbroker offers real-time trading features?
        </button>
    </h2>
    <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Many leading online stockbrokers in India provide real-time trading as a basic service.<br><br>
            <li> • They deliver live price feeds, intraday charts, and order book updates. </li>
            <li> • Features often include alerts, streaming quotes, and fast order execution via online share trading. </li>
            <li> • The best online stockbroker platforms also let you trade multiple segments (equity, derivatives, mutual funds) in real time. </li>
            <li> • Some brokers even offer APIs or advanced modules for power users. </li><br>
            AUM Securities is among the brokers offering robust real-time trading on its online trading platform, making it a top choice for serious investors.
        </div>
    </div>
</div>

<!-- Q10 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingTen">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
            What is the difference between a stockbroker and a trading platform?
        </button>
    </h2>
    <div id="collapseTen" class="accordion-collapse collapse" aria-labelledby="headingTen" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Understanding the distinction helps you pick the right services within online trading and online brokerage.<br><br>
            <li> • A stockbroker is the licensed firm or individual who executes your buy/sell orders on exchanges. </li>
            <li> • A trading platform is the software or interface (web/app) you use to place and monitor those trades. </li>
            <li> • You might use one broker with multiple trading platforms, or one platform may host several brokers. </li>
            <li> • The broker handles settlement, compliance, and account linking, while the platform focuses on UX, charts, speed, and tools. </li><br>
            AUM Securities acts as your stockbroker in India and equips you with a capable trading platform to make online share trading smooth and efficient.
        </div>
    </div>
</div>

<!-- More questions continue... -->
<!-- Q11 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingEleven">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
            What is an online brokerage and how does it work?
        </button>
    </h2>
    <div id="collapseEleven" class="accordion-collapse collapse" aria-labelledby="headingEleven" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            An online brokerage is a digital service allowing investors to trade securities (stocks, mutual funds, etc.) over the internet.<br><br>
            <li> • It connects your online share trading account to markets, enabling order placement, execution, and settlement. </li>
            <li> • You log in via trading apps or web platforms, browse instruments, and place buy/sell orders in real time. </li>
            <li> • The brokerage charges a fee (brokerage charges), and handles clearing, custodian services, and regulatory compliance. </li>
            <li> • Many online brokers also provide research, alerts, and portfolio tracking tools to help decisions. </li><br>
            AUM Securities functions as a full-fledged online brokerage, offering regulated access to stock trading platforms and account services in India.
        </div>
    </div>
</div>

<!-- Q12 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingTwelve">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwelve" aria-expanded="false" aria-controls="collapseTwelve">
            Are share trading platforms in India secure for real-time trading?
        </button>
    </h2>
    <div id="collapseTwelve" class="accordion-collapse collapse" aria-labelledby="headingTwelve" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Yes, many Indian share trading platforms are built with strong security measures for real-time trading.<br><br>
            <li> • They use SSL/TLS encryption for all data transits. </li>
            <li> • Two-factor authentication or OTPs are standard before you perform any trading activity. </li>
            <li> • Brokers often maintain separate servers for order execution and data storage, with strict firewalls. </li>
            <li> • Regulatory oversight via SEBI mandates audits, audits of IT security, and client fund segregation. </li><br>
          AUM Securities employs industry-grade encryption, 2FA, and regulatory safeguards on its online trading platform to provide a secure environment for real-time trading and online share trading.
        </div>
    </div>
</div>

<!-- Q13 -->
<!--<div class="accordion-item">-->
<!--    <h2 class="accordion-header" id="headingThirteen">-->
<!--        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThirteen" aria-expanded="false" aria-controls="collapseThirteen">-->
<!--            What is zero brokerage in stock trading?-->
<!--        </button>-->
<!--    </h2>-->
<!--    <div id="collapseThirteen" class="accordion-collapse collapse" aria-labelledby="headingThirteen" data-bs-parent="#riskFaqs">-->
<!--        <div class="accordion-body">-->
<!--            Zero brokerage refers to trading plans where you pay little or no charges on brokerage or transactions, subject to certain conditions.<br><br>-->
<!--            <li> • Some brokers offer zero brokerage models for equities or delivery trades (you pay only statutory charges). </li>-->
<!--            <li> •  catch is there may be limitations on the number of trades per day or features. </li>-->
<!--            <li> • You still pay taxes (e.g., STT, capital gains tax) and other charges (exchange, SEBI fees). </li>-->
<!--            <li> • This model is attractive for small or frequent traders using online trading platforms at low cost. </li><br>-->
<!--            AUM Securities offers zero brokerage charges to its customers for the first three months on its online share trading platform.-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!-- Q14 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingFourteen">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFourteen" aria-expanded="false" aria-controls="collapseFourteen">
            Are mobile trading apps reliable for stock market investing?
        </button>
    </h2>
    <div id="collapseFourteen" class="accordion-collapse collapse" aria-labelledby="headingFourteen" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Yes, mobile trading apps have become a reliable and convenient way to do share trading and real-time trading, if you choose well.<br><br>
            <li> • Good apps are built with robust security: encryption, 2FA, session timeout, and secure login. </li>
            <li> • They let you monitor portfolio performance, place orders, get alerts, and access research. </li>
            <li> • Performance depends on app stability, internet quality, and broker backend systems. </li>
            <li> • Leading brokers carefully test and update their trading platforms to fix bugs and maintain reliability. </li><br>
            AUM Securities offers a mobile trading app for beginners and advanced users alike, ensuring smooth online trading, secure access, and consistent performance.
        </div>
    </div>
</div>

<!-- Q15 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingFifteen">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFifteen" aria-expanded="false" aria-controls="collapseFifteen">
            What investment options are typically available through stockbrokers?
        </button>
    </h2>
    <div id="collapseFifteen" class="accordion-collapse collapse" aria-labelledby="headingFifteen" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Stockbrokers provide access to a wide range of investment products via their online share trading accounts and platforms.<br><br>
            <li> • Equity shares — direct ownership in companies listed on stock exchanges. </li>
            <li> • Mutual funds — equity, debt or hybrid funds handled via the broker’s fund modules. </li>
            <li> • ETFs (Exchange-Traded Funds) — a basket of securities traded like stocks. </li>
            <li> • Derivatives — futures and options for hedging or speculation (for experienced traders). </li>
            <li> • Some brokers also offer bonds, IPOs, and REITs/infrastructure funds. </li><br>
            AUM Securities enables you to invest across all these options – equities, mutual funds, ETFs, and derivatives – through its well-designed stock trading platform and advisory support.
        </div>
    </div>
</div>

<!-- Q16 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingSixteen">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSixteen" aria-expanded="false" aria-controls="collapseSixteen">
            What security features are important in online trading platforms?
        </button>
    </h2>
    <div id="collapseSixteen" class="accordion-collapse collapse" aria-labelledby="headingSixteen" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Robust security is vital in online trading platforms to protect your funds, data, and trades. Look for:<br><br>
            <li> •  Encryption (SSL/TLS) to secure data transfer between your device and servers. </li>
            <li> • Two-Factor Authentication (2FA) or OTPs during login or trade confirmation. </li>
            <li> • Session timeouts / auto logout to prevent misuse if a device is left unattended. </li>
            <li> • Role-based access and permissions (e.g., view-only mode) to restrict actions. </li>
            <li> • Audit trails & transaction logs, so you can see who did what and when. </li>
            <li> • Secure APIs/server architecture, firewall protection, and regular security audits. </li><br>
            AUM Securities adopts strong encryption, 2FA, logs, and regular checks on its trading platform to make your online share trading safe and trustworthy.
        </div>
    </div>
</div>

<!-- Q17 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingSeventeen">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeventeen" aria-expanded="false" aria-controls="collapseSeventeen">
            Are there any hidden costs in online share trading?
        </button>
    </h2>
    <div id="collapseSeventeen" class="accordion-collapse collapse" aria-labelledby="headingSeventeen" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Yes, beyond brokerage, some hidden or lesser-known costs can apply in online share trading.<br><br>
            <li> • Exchange transaction charges (on both buy and sell). </li>
            <li> • Clearing fees, SEBI turnover fees, and stamp duty. </li>
            <li> • GST on brokerage or service charges. </li>
            <li> • Margin funding or interest if you use leverage or trade on margin. </li>
            <li> • Inactivity fees, account maintenance, or Demat custody charges. </li><br>
            With AUM Securities, a transparent online stockbroker, all such costs are disclosed clearly, so you know what you’re paying when you trade on the trading platform.
        </div>
    </div>
</div>

<!-- Q18 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingEighteen">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEighteen" aria-expanded="false" aria-controls="collapseEighteen">
            How can investors track their portfolio performance on trading platforms?
        </button>
    </h2>
    <div id="collapseEighteen" class="accordion-collapse collapse" aria-labelledby="headingEighteen" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Effective share trading platforms let investors monitor and analyse their holdings easily.<br><br>
            <li> • Dashboards show current value, profit/loss, return %, and historical charts. </li>
            <li> • You can view asset allocation, sector exposure, and performance across segments. </li>
            <li> • Alerts or notifications can trigger when gains or losses cross thresholds. </li>
            <li> • Many platforms allow exporting reports, comparing with benchmarks, and generating statements. </li><br>
            AUM Securities’ online trading features include portfolio tracking tools and reports, helping you evaluate performance across equities, mutual funds, derivatives, and more.
        </div>
    </div>
</div>

<!-- Q19 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingNineteen">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNineteen" aria-expanded="false" aria-controls="collapseNineteen">
            What are ETFs and how are they traded?
        </button>
    </h2>
    <div id="collapseNineteen" class="accordion-collapse collapse" aria-labelledby="headingNineteen" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            ETFs (Exchange-Traded Funds) are funds that hold a basket of securities and trade like stocks on exchanges — combining features of mutual funds and stocks.<br><br>
            <li> • They offer diversification (via many stocks or bonds in one fund) but trade in real-time trading mode like shares. </li>
            <li> • You buy/sell ETFs via your online share trading account, just like any stock. </li>
            <li> • Their price fluctuates intraday based on supply and demand plus underlying asset value. </li><br>
            AUM Securities allows you to invest in ETFs via its platform, using your online trading account to enjoy real-time liquidity and diversification benefits.
        </div>
    </div>
</div>

<!-- Q20 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingTwenty">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwenty" aria-expanded="false" aria-controls="collapseTwenty">
            How can beginners open a Demat account?
        </button>
    </h2>
    <div id="collapseTwenty" class="accordion-collapse collapse" aria-labelledby="headingTwenty" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Opening a Demat account is one of the first steps to begin online trading or online share trading in India.<br><br>
            <li> • Choose a SEBI-registered broker (like AUM Securities) who acts as your Depository Participant (DP). </li>
            <li> • Fill out the account opening form with personal, bank, and identity proofs (PAN, Aadhaar, and address proof). </li>
            <li> • Complete KYC verification, in person or via e-KYC channels. </li>
            <li> • Once approved, your Demat account is mapped to your online share trading account and ready for transactions. </li><br>
            AUM Securities provides easy step-by-step assistance to open your Demat account along with your trading account, helping you access its robust stock trading platform.
        </div>
    </div>
</div>

        

    </div>
	    </div>
    </section>
	
@endsection