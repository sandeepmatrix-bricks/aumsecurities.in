@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					Share Holdings
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>Company</a></li>
    						<li><a>Share Holdings</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    <section class="strock-info-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-12">
    				<div class="strock-info-text">
    					<h1>{{ strtoupper($bse_data['Table'][0]['COMPNAME']) }}</h1>
    					<ul class="strock-info-list">
    						<li>
    						    @if($nse_data['Table'])
    						        <b>NSE :</b> {{ $nse_data['Table'][0]['SYMBOL'] }}
    						    @else
    						        <b>NSE :</b> NA
    						    @endif
    						</li>
    						<li><b>BSE :</b> {{ $bse_data['Table'][0]['SCRIPCODE'] }}</li>
    						<li><b>ISIN CODE : </b> {{ $bse_data['Table'][0]['ISIN'] }}</li>
    						<li><b>Industry : </b> {{ $bse_data['Table'][0]['INDUSTRY'] }}</li>
    						<li><b>House : </b> {{ $bse_data['Table'][0]['HOUSE'] }}</li>
    					</ul>
    				</div>
    			</div>
    		</div>
    		<div class="row mT50">
    			<div class="col-md-6">
    				<div class="bse-wrap">
    					<div class="bse-first">
    						<p>BSE</p>
    						<b>{{ $bse_data['Table'][0]['CLOSE'] }}</b>
    						<i class="compup ">{{ $bse_data['Table'][0]['CHANGE'] }} ({{ $bse_data['Table'][0]['PER_CHANGE'] }} %) </i>
    					</div>
    					<div class="bse-two">
    						<div class="row">
    							<div class="col-md-3 col-sm-6 col-xs-6">
    								<p><span>Prev Close</span> (<em class="fa fa-inr"></em> ) <br/><b>{{ $bse_data['Table'][0]['PREV_CLOSE'] }}</b></p>
    							</div>
    							<div class="col-md-3 col-sm-6 col-xs-6">
    								<p><span>Open Price</span> (<em class="fa fa-inr"></em> ) <b>{{ $bse_data['Table'][0]['OPEN'] }}</b></p>
    							</div>
    							<div class="col-md-3 col-sm-6 col-xs-6">
    								<p><span>BID Price (QTY)</span> <b>{{ $bse_data['Table'][0]['BUYPRICE'] }} ({{ round($bse_data['Table'][0]['BUYQTY']) }})</b></p>
    							</div>
    							<div class="col-md-3 col-sm-6 col-xs-6 nobdrright">
    								<p><span>Offer Price (QTY)</span> <b>{{ $bse_data['Table'][0]['SELLPRICE'] }} ({{ round($bse_data['Table'][0]['SELLQTY']) }})</b></p>
    							</div>
    						</div>
    					</div>
    					<div class="bse-three">
    						<div class="row">
    							<div class="col-sm-6 col-md-2">
    								<p><span>Volume</span> <b>{{ $bse_data['Table'][0]['VOLUME'] }}</b></p>
    							</div>
    							<div class="col-md-5 col-sm-6 col-xs-6">
    								<p><span>Today's Low / High (<em class="fa fa-inr"></em> )</span></p>
    								<span class="bse-two-bottom-text">
    									{{ $bse_data['Table'][0]['OPEN'] }}
    									<b>
    										<div class="process-line"><span style="width: 80%;"></span></div>
    									</b>
    									{{ $bse_data['Table'][0]['HIGH'] }}
    								</span>
    							</div>
    							<div class="col-md-5 col-sm-12 col-xs-6 nobdrright">
    								<p><span>52 WK Low / High (<em class="fa fa-inr"></em> )</span></p>
    								<span class="bse-two-bottom-text">
    									{{ $bse_data['Table'][0]['52WEEKLOW'] }}
    									<b>
    										<div class="process-line"><span style="width: 65%;"></span></div>
    									</b>
    									{{ $bse_data['Table'][0]['52WEEKHIGH'] }}
    								</span>
    							</div>
    						</div>
    					</div>
    				</div>
    			</div>
    			
    			@if($nse_data['Table'])
        			<div class="col-md-6">
        				<div class="bse-wrap">
        					<div class="bse-first">
        						<p>NSE</p>
        						<b>{{ $nse_data['Table'][0]['CLOSE'] }}</b>
        						<i class="compup ">{{ $nse_data['Table'][0]['CHANGE'] }} ({{ $nse_data['Table'][0]['PER_CHANGE'] }} %) </i>
        					</div>
        					<div class="bse-two">
        						<div class="row">
        							<div class="col-md-3 col-sm-6 col-xs-6">
        								<p><span>Prev Close</span> (<em class="fa fa-inr"></em> ) <br/><b>{{ $nse_data['Table'][0]['PREV_CLOSE'] }}</b></p>
        							</div>
        							<div class="col-md-3 col-sm-6 col-xs-6">
        								<p><span>Open Price</span> (<em class="fa fa-inr"></em> ) <b>{{ $nse_data['Table'][0]['OPEN'] }}</b></p>
        							</div>
        							<div class="col-md-3 col-sm-6 col-xs-6">
        								<p><span>BID Price (QTY)</span> <b>{{ $nse_data['Table'][0]['BUYPRICE'] }} ({{ round($nse_data['Table'][0]['BUYQTY']) }})</b></p>
        							</div>
        							<div class="col-md-3 col-sm-6 col-xs-6 nobdrright">
        								<p><span>Offer Price (QTY)</span> <b>{{ $nse_data['Table'][0]['SELLPRICE'] }} ({{ round($nse_data['Table'][0]['SELLQTY']) }})</b></p>
        							</div>
        						</div>
        					</div>
        					<div class="bse-three">
        						<div class="row">
        							<div class="col-sm-6 col-md-2">
        								<p><span>Volume</span> <b>{{ $nse_data['Table'][0]['VOLUME'] }}</b></p>
        							</div>
        							<div class="col-md-5 col-sm-6 col-xs-6">
        								<p><span>Today's Low / High (<em class="fa fa-inr"></em> )</span></p>
        								<span class="bse-two-bottom-text">
        									{{ $nse_data['Table'][0]['OPEN'] }}
        									<b>
        										<div class="process-line"><span style="width: 80%;"></span></div>
        									</b>
        									{{ $nse_data['Table'][0]['HIGH'] }}
        								</span>
        							</div>
        							<div class="col-md-5 col-sm-12 col-xs-6 nobdrright">
        								<p><span>52 WK Low / High (<em class="fa fa-inr"></em> )</span></p>
        								<span class="bse-two-bottom-text">
        									{{ $nse_data['Table'][0]['52WEEKLOW'] }}
        									<b>
        										<div class="process-line"><span style="width: 65%;"></span></div>
        									</b>
        									{{ $nse_data['Table'][0]['52WEEKHIGH'] }}
        								</span>
        							</div>
        						</div>
        					</div>
        				</div>
        			</div>
        		@else
        			<div class="col-md-6">
        				<div class="nse-wrap">
        					<div class="nse-first">
        						<p>NSE</p>
        					</div>
        					<div class="nse-second">
        						<p>This Company is not listed in NSE</p>
        					</div>
        				</div>
        			</div>
        		@endif
    		</div>
    		<div class="row mT50">
    			<!-- <div class="col-md-2">
    				<ul class="side-list">
    				  <li><a href="#">Stock Price Quote</a></li>
    				  <li><a href="#">Company Information</a></li>
    				  <li><a href="#">News</a></li>
    				  <li><a href="#">Balance Sheet</a></li>
    				  <li><a href="#">Profit & Loss</a></li>
    				  <li><a href="#">Quarterly Results</a></li>
    				  <li><a href="#">Financial Ratios</a></li>
    				  <li><a href="#">Price Charts</a></li>
    				  <li><a href="#">Cash Flow</a></li>
    				  <li><a href="#">Share Holdings</a></li>
    				  <li><a href="#">FII Holdings</a></li>
    				  <li><a href="#">Board Meeting</a></li>
    				  <li><a href="#">Digital Reports</a></li>
    				  <li><a href="#">Book Closure</a></li>
    				  <li><a href="#">Bonus Issues</a></li>
    				  <li><a href="#">Dividend Details</a></li>
    				  <li><a href="#">Share Price</a></li>
    				  <li><a href="#">Historical Volume</a></li>
    				  <li><a href="#">Deliverable Volume</a></li>
    				  <li><a href="#">Bulk Deals</a></li>
    				  <li><a href="#">Block Deals</a></li>
    				  <li><a href="#">Comparison</a></li>
    				</ul>
    				</div> -->
    			<div class="col-md-12">
    			    <section class="pricing-section sec-pad">
                    	<div class="container">
                    	    <div class="tabs-box stock-volume-analysis">
                                <div class="tabs-content">
                                    <div class="tab active-tab" id="tab-1">
                                        <div class="table-outer">
                                            <table class="pricing-table datatable">
                                                <thead class="table-header">
                                                    <tr>
                                                        <th>Particulars</th>
                                                        <th>Mar2024</th>
                                                        <th>Dec2023</th>
                                                        <th>Var(%)</th>
                                                        <th>Sep2023</th>
                                                        <th>June2023</th>
                                                        <th>Var(%)</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="share_holding_data_container">
                                                    
                                                    
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    	</div>
                    </section>
    			</div>
    		</div>
    	</div>
    </section>
    
    <script>
		document.addEventListener("DOMContentLoaded", function() {
		    
		    const share_holding_data_container = document.getElementById('share_holding_data_container');
	        
			function fetch_peer_group(fin_code) 
			{
				let api_url;
		
				api_url = `https://company.accordwebservices.com/company/Getshareholding_New?mode=&fincode=${fin_code}&YearCount=&sOpt1=&sOpt2=&sOpt3=&sOpt4=&sOpt5=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				fetch(api_url)
				.then(response => response.json())
				.then(data => {
					const share_holding = data.Table1;
					
					if(share_holding.length > 0)
	                {
	                    let share_holding_html = '';

                        for (let i = 0; i < share_holding.length; i++) 
                        {
                            const share_holding_ind = share_holding[i];
            
                            if(share_holding_ind.Particulars === "Year End") 
                            {
                                continue;
                            }
            
                            let var_percent_one = "";
                            if(share_holding_ind.Mar2024.trim() !== "" && share_holding_ind.Dec2023.trim() !== "") 
                            {
                                let mar2024 = parseFloat(share_holding_ind.Mar2024);
                                let dec2023 = parseFloat(share_holding_ind.Dec2023);
                                var_percent_one = ((mar2024 - dec2023) / ((mar2024 + dec2023) / 2)) * 100;
                                var_percent_one = var_percent_one.toFixed(2);
                            }
            
                            let var_percent_two = "";
                            if(share_holding_ind.Mar2024.trim() !== "" && share_holding_ind.Dec2023.trim() !== "") 
                            {
                                let sep2023 = parseFloat(share_holding_ind.Sep2023);
                                let jun2023 = parseFloat(share_holding_ind.Jun2023);
                                var_percent_two = ((sep2023 - jun2023) / ((sep2023 + jun2023) / 2)) * 100;
                                var_percent_two = var_percent_two.toFixed(2);
                            }
            
                            let row_html = '<tr>';
            
                            if(share_holding_ind.Particulars === "Grand Total" || share_holding_ind.Particulars === "Total of Promoter and Public Shareholding" || share_holding_ind.Particulars === "Total Public Shareholding" || share_holding_ind.Particulars === "Public Shareholding" || share_holding_ind.Particulars === "Total of Promoter and Promoter Group") 
                            {
                                row_html += `<td><b>${share_holding_ind.Particulars}</b></td>`;
                            } 
                            else 
                            {
                                row_html += `<td>${share_holding_ind.Particulars}</td>`;
                            }
            
                            row_html += `
                                <td>${share_holding_ind.Mar2024}</td>
                                <td>${share_holding_ind.Dec2023}</td>
                                <td>${var_percent_one}</td>
                                <td>${share_holding_ind.Sep2023}</td>
                                <td>${share_holding_ind.Jun2023}</td>
                                <td>${var_percent_two}</td>
                            </tr>`;
            
                            share_holding_html += row_html;
                        }
            
                        share_holding_data_container.innerHTML = share_holding_html;
	                }
	                else
	                {
	                    share_holding_data_container.innerHTML = '<tr><td colspan="7" style="color: red; text-align:center;">No Data Found</td></tr>';
	                }
				})
				.catch(error => {
					console.error('Error fetching data:', error);
				});
			}
			
		
			fetch_peer_group('{{ $fin_code }}');
		});
	</script>
@endsection