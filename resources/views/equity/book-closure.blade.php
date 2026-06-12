@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					Book Closure
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>Company</a></li>
    						<li><a>Book Closure</a></li>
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
                                                        <th style="width:25%;">From Date</th>
                                                        <th style="width:25%;">To Date</th>
                                                        <th style="width:50%;">Purpose</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="book_closure_data_container">
                                                    
                                                    
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--<div class="link-box centred">
                                <ul class="pagination clearfix">
                                    <li><a href="javascript:void(0);" id="prev"><i class="flaticon-left-arrow"></i></a></li>
                                    <li><a href="javascript:void(0);" class="current" id="current_page">1</a></li>
                                    <li><a href="javascript:void(0);" id="next"><i class="flaticon-right-arrow"></i></a></li>
                                </ul>
                            </div>-->
                    	</div>
                    </section>
    			</div>
    		</div>
    	</div>
    </section>
    
    <script>
		document.addEventListener("DOMContentLoaded", function() {
		    
		    /*const prev_button = document.getElementById('prev');
            const next_button = document.getElementById('next');
            const current_page_element = document.getElementById('current_page');
    
            let current_page = 1;
            const items_per_page = 10;*/
		    
		    const book_closure_data_container = document.getElementById('book_closure_data_container');
	        
			function fetch_book_closure(fin_code) 
			{
				let api_url;
		
				api_url = `https://corpaction.accordwebservices.com/Bulletin/GetBookClosure?fincode=${fin_code}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				fetch(api_url)
				.then(response => response.json())
				.then(data => {
					const book_closure = data.Table;
					
					if(book_closure.length > 0)
	                {
						const book_closure_html = book_closure.map(book_closure_ind => {
						    
						    const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                            ];
						    
						    //  From Date
                            const from_date_string = book_closure_ind.EF_FROMDATE;
                            const from_date = new Date(from_date_string);
                            
                            const from_day = from_date.getDate();
                            const from_month_index = from_date.getMonth();
                            const from_year = from_date.getFullYear();
                            const formatted_from_date = `${from_day}-${month_names[from_month_index]}-${from_year}`;
                            
                            
                            //  To Date
                            const to_date_string = book_closure_ind.EF_TODATE;
                            const to_date = new Date(to_date_string);
                            
                            const to_day = to_date.getDate();
                            const to_month_index = to_date.getMonth();
                            const to_year = to_date.getFullYear();
                            const formatted_to_date = `${to_day}-${month_names[to_month_index]}-${to_year}`;
                                    
						    return `
								<tr>
                                    <td>${formatted_from_date}</td>
                                    <td>${formatted_to_date}</td>
                                    <td>${book_closure_ind.Details}</td>
                                </tr>
                            `;
                        }).join('');
		
						book_closure_data_container.innerHTML = book_closure_html;
						/*current_page_element.textContent = page;*/
	                }
	                else
	                {
	                    book_closure_data_container.innerHTML = '<tr><td colspan="3" style="color: red; text-align:center;">No Data Found</td></tr>';
	                }
				})
				.catch(error => {
					console.error('Error fetching data:', error);
				});
			}
			
		
			fetch_book_closure('{{ $fin_code }}');
			
			/*prev_button.addEventListener('click', function (event) {
                event.preventDefault();
                if(current_page > 1) 
                {
                    current_page--;
                    fetch_book_closure('{{ $fin_code }}', current_page);
                }
            });
    
            next_button.addEventListener('click', function (event) {
                event.preventDefault();
                current_page++;
                fetch_book_closure('{{ $fin_code }}', current_page);
            });*/
		});
	</script>
@endsection