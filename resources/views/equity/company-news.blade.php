@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					News
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>Company</a></li>
    						<li><a>News</a></li>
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
    			    <section class="knowledge-list-wrap stock-market-news">
                    	<div class="container">
                    	    <div class="tabs-box stock-volume-analysis">
                                <div class="tab-btn-box">
                                    <div class="search-inner">
                                    	<form class="row align-items-center">
                                    		<div class="col">
                                    			<!--<div class="form-check">
                                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="options" value="OPT" checked>
                                    				<label class="form-check-label" for="options">OPTIONS</label>
                                    			</div>-->
                                    		</div>
                                    		<div class="col">
                                    			<!--<div class="form-check">
                                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="futures" value="FUT">
                                    				<label class="form-check-label" for="futures">FUTURES</label>
                                    			</div>-->
                                    		</div>
                                    		<div class="col" id="option_section">
                                    			<label for="autoSizingInput" class="visually-hidden">Period</label>
                                    			<select class="form-control" name="period_selection" id="period_selection">
                                    				<option value="1Week">1 Week</option>
                                    				<option value="1month">1 Month</option>
                                    				<option value="3months">3 Months</option>
                                    				<option value="6months">6 Months</option>
                                    				<option value="1year" selected="selected">1 Year</option>
                                    			</select>
                                    		</div>
                                    	</form>
                                    </div>
                                </div>
                            </div>
                    		<div class="row">
                    			<div class="knowledge-text">
                    				<ul class="accordion-box" id="news_data_container">
                    					
                    					
                    				</ul>
                    			</div>
                    			<div class="link-box centred mt-4">
                    				<ul class="pagination clearfix" id="pagination">
                    					<li><a href="javascript:void(0);" id="prev"><i class="flaticon-left-arrow"></i></a></li>
                                        <li><a href="javascript:void(0);" class="current" id="current_page">1</a></li>
                                        <li><a href="javascript:void(0);" id="next"><i class="flaticon-right-arrow"></i></a></li>
                    				</ul>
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
		    const period_selection = document.getElementById('period_selection');
	        const news_data_container = document.getElementById('news_data_container');
	        
	        const prev_button = document.getElementById('prev');
            const next_button = document.getElementById('next');
            const current_page_element = document.getElementById('current_page');
    
            let current_page = 1;
            const items_per_page = 12;
	        
			function fetch_news(fin_code, page) 
			{
			    const period = period_selection.value;
			    
				let api_url;
		
				api_url = `https://news.accordwebservices.com/News/GetNewCompanyNews?FINCODE=${fin_code}&PageNo=${page}&Pagesize=${items_per_page}&Period=${period}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				fetch(api_url)
				.then(response => response.json())
				.then(data => {
					const news = data.Table;
					
					if(news.length > 0) 
					{
                        let news_html = news.map(news_ind => {
                            const reporting_date_string = news_ind.News_date;
                            const reporting_date = new Date(reporting_date_string);
                            const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                            ];
                            const day = reporting_date.getDate();
                            const month_index = reporting_date.getMonth();
                            const year = reporting_date.getFullYear();
                            const formatted_date = `${month_names[month_index]}-${day}-${year}`;
        
                            const description = news_ind.News_Body.replace(/<[^>]*>/g, '');
        
                            const limited_headline = news_ind.News_Head.length > 50 ? news_ind.News_Head.substring(0, 50) + '...' : news_ind.News_Head;
                            const limited_description = description.length > 100 ? description.substring(0, 100) + '...' : description;
        
                            return `
                                <li class="accordion block">
            						<div class="acc-btn">
            							<div class="icon-box"><i class="flaticon-plus"></i></div>
            							<span>${formatted_date}</span>
            							<h4>${news_ind.News_Head}</h4>
            						</div>
            						<div class="acc-content">
            							<div class="text">
            								${news_ind.News_Body}
            							</div>
            						</div>
            					</li>
                            `;
                        }).join('');
                        
                        news_data_container.innerHTML = news_html;
                        current_page_element.textContent = page;
                    }
	                else
	                {
	                    news_data_container.innerHTML = '<li class="accordion block"><h4 style="color: red; text-align:center;">No Data Found</h4></li>';
	                }
				})
				.catch(error => {
					console.error('Error fetching data:', error);
				});
			}
			
			prev_button.addEventListener('click', function (event) {
                event.preventDefault();
                if(current_page > 1) 
                {
                    current_page--;
                    fetch_news('{{ $fin_code }}', current_page);
                }
            });
    
            next_button.addEventListener('click', function (event) {
                event.preventDefault();
                current_page++;
                fetch_news('{{ $fin_code }}', current_page);
            });
		
			fetch_news('{{ $fin_code }}', 1);
			
			period_selection.addEventListener('change', function() {
				fetch_news('{{ $fin_code }}', 1);
			});
		});
	</script>
@endsection