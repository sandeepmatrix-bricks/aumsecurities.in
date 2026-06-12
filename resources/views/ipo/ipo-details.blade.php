@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					IPO SnapShot
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">home</a></li>
    						<li><a>Company</a></li>
    						<li><a>IPO SnapShot</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    <section class="strock-info-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-md-8">
    				<section class="platform-style-two four-boxes shanpshot-box">
    					<h2>{{ strtoupper($ipo_details_data['Table'][0]['COMPNAME']) }}</h2>
    					<div class="row">
    						<div class="col-md-4">
    							<div class="date-sec">
    								<p><span>IPO</span> DATE</p>
    								<h3>{{ date('M d, Y', strtotime($ipo_details_data['Table1'][0]['OPENDATE'])) }} TO {{ date('M d, Y', strtotime($ipo_details_data['Table1'][0]['CLOSEDATE'])) }}</h3>
    							</div>
    						</div>
    						<div class="col-md-4">
    							<div class="date-sec">
    								<p><span>LISTING</span> DATE</p>
    								<h3>
    								    @if($ipo_details_data['Table'][0]['ListDate'])
    								        {{ date('M d, Y', strtotime($ipo_details_data['Table'][0]['ListDate'])) }}
    								    @else
    								        -
    								    @endif
    								</h3>
    							</div>
    						</div>
    						<div class="col-md-4">
    							<div class="btn-box"><a href="#" class="theme-btn btn-one"><span>Apply Now</span></a>
    							</div>
    						</div>
    					</div>
    					<div class="lower-box">
    						<div class="row clearfix">
    							<div class="col-lg-3 col-md-6 col-sm-12 single-column">
    								<div class="single-item">
    									<div class="static-content">
    										<img src="{{asset('public/frontend/images/icons/rich.svg')}}" alt="">
    										<span>FACE</span>
    										<h4>VALUE</h4>
    										<h3>₹ {{ $ipo_details_data['Table'][0]['fv'] }} per share</h3>
    									</div>
    								</div>
    							</div>
    							<div class="col-lg-3 col-md-6 col-sm-12 single-column">
    								<div class="single-item">
    									<div class="static-content">
    										<img src="{{asset('public/frontend/images/icons/maximize.svg')}}" alt="">
    										<span>ISSUE</span>
    										<h4>SIZE</h4>
    										<h3>₹ {{ $ipo_details_data['Table'][0]['IssueSize'] }} Cr</h3>
    									</div>
    								</div>
    							</div>
    							<div class="col-lg-3 col-md-6 col-sm-12 single-column">
    								<div class="single-item">
    									<div class="static-content">
    										<img src="{{asset('public/frontend/images/icons/shop-labels.svg')}}" alt="">
    										<span>PRICE</span>
    										<h4>BAND</h4>
    										<h3>₹ {{ $ipo_details_data['Table1'][0]['Issueprice1'] }} per share</h3>
    									</div>
    								</div>
    							</div>
    							<div class="col-lg-3 col-md-6 col-sm-12 single-column">
    								<div class="single-item">
    									<div class="static-content">
    										<img src="{{asset('public/frontend/images/icons/market.svg')}}" alt="">
    										<span>MARKET</span>
    										<h4>LOT</h4>
    										<h3>{{ $ipo_details_data['Table1'][0]['Minapln'] }} shares</h3>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    				</section>
    				<div class="row mT50">
    					<div class="col-md-12">
    						<div class="company-info-wrap">
    							<h3 class="title-box">Objective</h3>
    							<div class="about-company">
    								<p>{{ $ipo_details_data['Table1'][0]['Objective'] }}</p>
    							</div>
    						</div>
    					</div>
    				</div>
    				<div class="row mT50">
    					<div class="col-md-12">
    						<div class="company-info-wrap">
    							<h3 class="title-box">Business Description
    							</h3>
    							<div class="about-company">
    								<p class="more">{{ $ipo_details_data['Table1'][0]['Description'] }}</p>
    							</div>
    						</div>
    					</div>
    				</div>
    				<div class="comp-stock-sum mT50">
    					<div class="row">
    						<div class="col-sm-6">
    							<table class="table company-table">
    								<tbody>
    									<tr>
    										<td>
    											Address
    										</td>
    										<td class="text-right">
    											{{ $ipo_details_data['Table'][0]['ADDRESS'] }}
    										</td>
    									</tr>
    									<tr>
    										<td>
    											City
    										</td>
    										<td class="text-right">
    											{{ $ipo_details_data['Table'][0]['CITY'] }}
    										</td>
    									</tr>
    									<tr>
    										<td>
    											State
    										</td>
    										<td class="text-right">
    											{{ $ipo_details_data['Table'][0]['STATE'] }}
    										</td>
    									</tr>
    									<tr>
    										<td>
    											Pincode
    										</td>
    										<td class="text-right">
    											{{ $ipo_details_data['Table'][0]['PINCODE'] }}
    										</td>
    									</tr>
    									<tr>
    										<td>
    											Phone
    										</td>
    										<td class="text-right">
    											{{ $ipo_details_data['Table'][0]['PHONE'] }}
    										</td>
    									</tr>
    									<tr>
    										<td>
    											Email
    										</td>
    										<td class="text-right">
    											{{ $ipo_details_data['Table'][0]['E_MAIL'] }}
    										</td>
    									</tr>
    									<tr>
    										<td>
    											Website
    										</td>
    										<td class="text-right">
    											{{ $ipo_details_data['Table'][0]['WEBSITE'] }}
    										</td>
    									</tr>
    								</tbody>
    							</table>
    						</div>
    						<div class="col-sm-6">
    							<table class="table company-table mktdatawhitebox">
    								<tbody>
    									<tr>
    										<td>
    											Listed At
    										</td>
    										<td class="text-right">
    											{{ $ipo_details_data['Table2'][0]['LISTING'] }}
    										</td>
    									</tr>
    									<tr>
    										<td>
    											Lead Manager
    										</td>
    										<td class="text-right">
    											{{ $ipo_details_data['Table1'][0]['LEADMANAGER'] }}
    										</td>
    									</tr>
    									<tr>
    										<td>
    											Promoters
    										</td>
    										<td class="text-right">
    										    {{ $ipo_details_data['Table1'][0]['PROMOTERS'] }}
    										</td>
    									</tr>
    								</tbody>
    							</table>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-md-4">
    				<div class="banner-form">
						<h3>Maximise Your Returns with <span>Zero Brokerage*</span></h3>
						<h5>Get started</h5>
						<form action="{{ route('send_account_enquiry') }}" method="post">
						    @csrf
							<div class="row clearfix">
								<div class="col-lg-12 col-md-12 col-sm-12 left-column">
									<div class="left-content">
										<div class="form-group">
											<input type="text" placeholder="Mobile Number*" name="mobile_no" oninput="validate_mobile_number(this);" required>
										</div>
										<!--<div class="form-group">
											<input type="text" name="code" placeholder="Referral Code (Optional)" required="" aria-required="true">
										</div>-->
									</div>
								</div>
							</div>
							<div class="check-box">
								<input class="check" type="checkbox" id="checkbox1" checked>
								<label for="checkbox1">By proceeding, you agree to all <a href="{{ route('pricing') }}" target="_blank">T&C*</a></label>
							</div>
							<div class="message-btn">
								<button type="submit" class="theme-btn btn-three" name="submit-form"><span>Open An Account</span></button>
							</div>
						</form>
					</div>
    				<div class="compin-form-wrap mT50">
    					<div class="compincorp">
    						<div class="compincorp-address">
    							<div class="single-compincorp-address snapshot">
    								<div class="companyhead">
    									Promoter's Holding
    								</div>
    								<p>Total Share Capital: <strong>{{ $ipo_details_data['Table1'][0]['pre_share_cap'] }}</strong></p>
    								<p>Offered to Public: <strong>{{ $ipo_details_data['Table1'][0]['Offer_to_public'] }}</strong></p>
    								<p>Promoter's Holding (Pre-Issue): <strong>{{ $ipo_details_data['Table1'][0]['pre_promoterholder'] }}</strong></p>
    								<p>Promoter's Holding (Post-Issue): <strong>{{ $ipo_details_data['Table1'][0]['post_promoterhold'] }}</strong></p>
    								<div class="companyhead mT50">
    									Registrar
    								</div>
    								<p>
    								    {{ $ipo_details_data['Table2'][0]['REGISTRAR'] }}<br/>
    								</p>
    								<p>
    								    Address: {{ $ipo_details_data['Table2'][0]['ADDRESS'] }}
    								</p>
    							</div>
    						</div>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
@endsection