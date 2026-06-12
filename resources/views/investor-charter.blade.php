@extends('layouts.app')
@section('title', 'Investor Charter – Rights, Responsibilities & Grievance Redressal | AUM Securities')

@section('meta_description', 'Review the AUM Securities Investor Charter outlining investor rights, responsibilities, and grievance redressal mechanisms for transparent and ethical investment practices.')

@section('meta')
    <meta name="description" content="Review the AUM Securities Investor Charter outlining investor rights, responsibilities, and grievance redressal mechanisms for transparent and ethical investment practices.">
@endsection

@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					Investor Charter
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>Investor Charter</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    
    
    <h1 style="margin-top:30px; margin-left:80px;">SEBI-Registered Stock Brokers – Services, Charges & Compliance</h1>
    
    
    
    <section class="trading-section sec-pad invest-guru-sec">
        <h1 style="margin-top:10px; margin-left:80px; margin-bottom:20px;">Investor Charter – Rights & Responsibilities</h1>
        
    	<div class="container">
    		<div class="row clearfix investing-guru">
    		    <div class="sec-title light mb-3">
        			<h2><span><a href="{{ route('investor.charter') }}"> Investor Charter </span></h2>
        		</div>
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('depositories')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Tax Saving Funds.png')}}" alt="Tax-saving funds icon representing ELSS and tax-benefit mutual funds."></div>
    						<p>Depositories & DPs</p>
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
    				<a href="{{ route('research.analyst')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Wealth Builder.png')}}" alt="Wealth builder icon representing long-term wealth creation funds."></div>
    						<p>Research Analysts</p>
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
    				<a href="{{ route('stock.brokers')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Bond Funds.png')}}" alt=""></div>
    						<p>Stock Broker</p>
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
    				<a href="https://docs.google.com/spreadsheets/d/e/2PACX-1vSE7f6Cxh_KTfcQjLV_VOF5MmZoyAI4kJK8Wdbne1xrIxvKpIx0X6aaPIDuOfqEZ_EUjsFtrfUEOLmj/pub?gid=0&single=true&output=pdf" target="_blank" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box">
                                <img src="{{ asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Value Funds.png') }}" alt="">
                            </div>
                            <p>Investor Complaints Tracker</p>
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
    				<a href="{{ route('investor.grievance')}}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/mutual-funds/icons/Mutual Funds/Bond Funds.png')}}" alt="Bond funds icon representing debt-based fixed-income investments."></div>
    						<p>Investor Grievance Tracking Mechanism</p>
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
  
@endsection