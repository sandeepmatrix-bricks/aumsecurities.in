@extends('layouts.app')
@section('title', 'NSE & BSE Stock Outperformers and Underperformers 2025 | AUM Securities')

@section('meta_description', 'Daily performance comparison of NSE and BSE stocks highlighting market outperformers and underperformers. Accurate data-driven insights reflecting sector trends.')

@section('meta')
    <meta name="description" content="Daily performance comparison of NSE and BSE stocks highlighting market outperformers and underperformers. Accurate data-driven insights reflecting sector trends.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Out & Under Performers
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Price Analysis</a></li>
                            <li><a>Out & Under Performers</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    <h1 style="margin-top:30px; margin-left:80px;">Outperforming & Underperforming Stocks – NSE & BSE Performance</h1>
    
    <section class="discription">
        <div class="container">
            <p>Discover which stocks are standing out in the market with exceptional performance metrics. Outperformers are stocks that are exceeding market expectations, while Underperformers are those falling short. This section provides insights into the factors driving their performance, helping you make informed investment decisions.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'top_gainers_and_losers' ? 'active' : '' }}" href="{{ route('top_gainers_and_losers') }}">Gainers & Losers</a></li>
                <li><a class="{{ Route::currentRouteName() == 'outperformers_and_underperformers' ? 'active' : '' }}" href="{{ route('outperformers_and_underperformers') }}">Out & Under Performers</a></li>
                <li><a class="{{ Route::currentRouteName() == 'nse_bse_buyers_and_sellers' ? 'active' : '' }}" href="{{ route('nse_bse_buyers_and_sellers') }}">Only Buyers & Sellers</a></li>
                <li><a class="{{ Route::currentRouteName() == 'highest_lowest_stock_price' ? 'active' : '' }}" href="{{ route('highest_lowest_stock_price') }}">Highs & Lows</a></li>
                <li><a class="{{ Route::currentRouteName() == 'advances_and_declines' ? 'active' : '' }}" href="{{ route('advances_and_declines') }}">Advances & Declines</a></li>
                <li><a class="{{ Route::currentRouteName() == 'five_days_up_and_down' ? 'active' : '' }}" href="{{ route('five_days_up_and_down') }}">5 Days Up/Down</a></li>
                <li><a class="{{ Route::currentRouteName() == 'historical_returns_stock_price' ? 'active' : '' }}" href="{{ route('historical_returns_stock_price') }}">Historical Returns</a></li>
            </ul>
        </div>
    </section>
    <section class="pricing-section sec-pad">
        <!--<div class="pattern-layer" style="background-image: url({{asset('public/frontend/images/shape/shape-3.png')}});"></div>-->
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tab-btn-box">
                    <!--<ul class="tab-btns tab-buttons clearfix">
                        <li class="tab-btn active-btn" data-tab="#tab-1"><h5>OUT</h5></li>
                        <li class="tab-btn" data-tab="#tab-2"><h5>UNDER</h5></li>
                    </ul>-->
                    <div class="search-inner">
                        <form class="row align-items-center">
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="out" value="O" checked>
                    				<label class="form-check-label" for="out">OUT</label>
                    			</div>
                    		</div>
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="under" value="U">
                    				<label class="form-check-label" for="under">UNDER</label>
                    			</div>
                    		</div>
                    		<div class="col">
                    			<label for="autoSizingInput" class="visually-hidden">Exchange</label>
                    			<select class="form-control" name="nse_bse_selection" id="nse_bse_selection">
                    				<option value="NSE" selected="selected">NSE</option>
                    				<option value="BSE">BSE</option>
                    			</select>
                    		</div>
                    		<div class="col">
                    			<label for="autoSizingInput" class="visually-hidden">Options</label>
                    			<select class="form-control" name="period_selection" id="period_selection">
                    				<option value="1WEEK" selected="selected">1 Week</option>
                    				<option value="1MONTH">1 Month</option>
                    				<option value="3MONTH">3 Months</option>
                    				<option value="6MONTH">6 Months</option>
                    				<option value="1YEAR">1 Year</option>
                    			</select>
                    		</div>
                    		<div class="col">
                    			<label for="autoSizingInput" class="visually-hidden">Scrip Filter</label>
                    			<select class="form-control" id="scrip_filter">
                    				
                    				
                    			</select>
                    		</div>
                    		<!--<div class="col">
                    			<button type="submit" class="theme-btn btn-three submit-btn">GO</button>
                    		</div>-->
                    	</form>
                    </div>
                </div>
                <div class="tabs-content">
                    <div class="time-sec text-right">
                        @php
                            date_default_timezone_set('Asia/Kolkata');
                            $current_date_and_time = date('F d, Y | h:i A');
                        @endphp
                        
                        <p>{{ $current_date_and_time }}</p>
                    </div>
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Company Name</th>
                                        <th>Open Last Traded Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Close Last Traded Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Gain/Loss Diff(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Gain/Loss(%)</th>
                                        <th>Out Performed By(%)</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="6">
                                            <div id="loader" class="loader"></div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="link-box centred">
                <ul class="pagination clearfix">
                    <li><a href="javascript:void(0);" id="prev"><i class="flaticon-left-arrow"></i></a></li>
                    <li><a href="javascript:void(0);" class="current" id="current_page">1</a></li>
                    <li><a href="javascript:void(0);" id="next"><i class="flaticon-right-arrow"></i></a></li>
                </ul>
            </div>
        </div>
    </section>
    
    <style>
        .loader 
        {
            border: 16px solid #f3f3f3; /* Light grey */
            border-top: 16px solid #3498db; /* Blue */
            border-radius: 50%;
            width: 120px;
            height: 120px;
            animation: spin 2s linear infinite;
            margin: 20px auto; /* Center the loader */
        }
    
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    
    <script>
		document.addEventListener("DOMContentLoaded", function() {
		    //  Fetch Top Out/Under Stocks Based On Selection
				const out_selection = document.getElementById('out');
				const under_selection = document.getElementById('under');
				const nse_bse_selection = document.getElementById('nse_bse_selection');
				const period_selection = document.getElementById('period_selection');
				var indices_selection = document.getElementById('scrip_filter');
				
				const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;
				
				const stock_data_container = document.getElementById('stock_data_container');
				const loader_row = document.getElementById('loader_row');
				
				
				function fetch_indices(exchange_code) 
				{
                    let indices_url;
                    
                    if(exchange_code === 'NSE') 
                    {
                        indices_url = 'https://stock.accordwebservices.com/NSEStock/GetIndexList?ExCode=NE83D51S&IndexCode=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX';
                    } 
                    else if(exchange_code === 'BSE') 
                    {
                        indices_url = 'https://stock.accordwebservices.com/BSEStockXV/GetIndexList?ExCode=BE49H6S&IndexCode=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX';
                    }
            
                    fetch(indices_url)
                    .then(response => response.json())
                    .then(data => {
                        const indices = data.Table;
                        
                        indices_selection.innerHTML = '';
            
                        indices.forEach(index => {
                            const option = document.createElement('option');
                            option.value = index.Val;
                            option.textContent = index.INDICES;
                            
                            if(exchange_code === 'NSE' && index.INDICES === 'Nifty 50') 
                            {
                                option.selected = true;
                            }
                            
                            if(exchange_code === 'BSE' && index.INDICES === 'S&P Bse 100') 
                            {
                                option.selected = true;
                                indices_selection.value = '2';
                            }
            
                            if(index.INDICES === 'ALL') 
                            {
                                option.value = "All";
                            }
            
                            indices_selection.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error fetching indices:', error));
                }
                
			
				function fetch_data(indices, page) 
				{
					const out_under = out_selection.checked ? out_selection.value : under_selection.value;
					const nse_bse = nse_bse_selection.value;
					const period = period_selection.value;
					
					if(indices == "All")
					{
					    indices = "";
					}
					
					let api_url;
			
					if(nse_bse === 'NSE') 
					{
					    api_url = `https://stock.accordwebservices.com/NSEStock/GetOutnUnderPerformers?ExCode=NE83D51S&Indices=${indices}&Top=&Period=${period}&Option=${out_under}&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirect=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					} 
					else if(nse_bse === 'BSE') 
					{
						api_url = `https://stock.accordwebservices.com/BSEStockXV/GetOutnUnderPerformers?ExCode=BE49H6S&Indices=${indices}&Top=&Period=${period}&Option=${out_under}&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirect=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					}
					
					loader_row.style.display = 'table-row';
                    stock_data_container.innerHTML = '';
                    stock_data_container.appendChild(loader_row);
					
					fetch(api_url)
					.then(response => response.json())
					.then(data => {
						const stocks = data.Table;
		
		                if(stocks.length > 0)
		                {
							const stocksHTML = stocks.map(stock => {
							    let company_name = stock.COMPNAME;
                                
                                if(!company_name || company_name.trim() === "") 
                                {
                                    company_name = stock.S_NAME;
                                }
                                
                                const generate_slug = (text) => {
                                    return text.toString().toLowerCase()
                                        .replace(/\s+/g, '-')           
                                        .replace(/[^\w\-]+/g, '')       
                                        .replace(/\-\-+/g, '-')         
                                        .replace(/^-+/, '')             
                                        .replace(/-+$/, '');            
                                };
                
                                const base_url = "{{ url('/') }}";
                                const slug = generate_slug(stock.S_NAME);
                                const fin_code = stock.FINCODE;
                                
                                const company_details_url = `${base_url}/company/${slug}/${fin_code}`;
							    
							    return `
    								<tr>
                                        <td><a href="${company_details_url}">${company_name}</a></td>
                                        <td>${stock.LastOpen}</td>
                                        <td>${stock.LastClose}</td>
                                        <td>${stock.Chng}</td>
                                        <td>${stock.PERCHNG}</td>
                                        <td>${stock.DiffPerformance}</td>
                                    </tr>
                                `;
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							current_page_element.textContent = page;
		                }
		                else
		                {
		                    stock_data_container.innerHTML = '<tr><td colspan="6" style="color: red; text-align:center;">No Data Found</td></tr>';
		                }
		                
		                loader_row.style.display = 'none';
					})
					.catch(error => {
						console.error('Error fetching data:', error);
						
						loader_row.style.display = 'none';
                        stock_data_container.innerHTML = '<tr><td colspan="6" style="color: red; text-align:center;">Error fetching data</td></tr>';
					});
				}
			
				fetch_indices(nse_bse_selection.value);
			
				fetch_data('123', 1);
			
				out_selection.addEventListener('change', function() {
    				fetch_data(indices_selection.value, 1);
    			});
    			
				under_selection.addEventListener('change', function() {
    				fetch_data(indices_selection.value, 1);
    			});
    			
				nse_bse_selection.addEventListener('change', function() {
				    fetch_indices(this.value);
				    
                    if(this.value === 'BSE') 
                    {
                        indices_selection.value = '2';
                        
                        fetch_data('2', 1);
                    }
                    else if(this.value === 'NSE') 
                    {
                        indices_selection.value = '123';
                        
                        fetch_data('123', 1);
                    }
                    else 
                    {
                        fetch_data(indices_selection.value, 1);
                    }
    			});
    			
				period_selection.addEventListener('change', function() {
    				fetch_data(indices_selection.value, 1);
    			});
    			
				indices_selection.addEventListener('change', function() {
    				fetch_data(indices_selection.value, 1);
    			});
    			
    			
    			//  Pagination
    			prev_button.addEventListener('click', function (event) {
                    event.preventDefault();
                    if(current_page > 1) 
                    {
                        current_page--;
                        fetch_data(indices_selection.value, current_page);
                    }
                });
        
                next_button.addEventListener('click', function (event) {
                    event.preventDefault();
                    current_page++;
                    fetch_data(indices_selection.value, current_page);
                });
		});

	</script>
@endsection