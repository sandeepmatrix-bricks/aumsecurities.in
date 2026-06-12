@extends('layouts.app')
@section('title', 'Top Buyers and Sellers – NSE & BSE Stock Activity | AUM Securities')

@section('meta_description', 'Track leading buyers and sellers across NSE and BSE. Use real-time stock trading data to gauge market sentiment and identify active participant trends.')

@section('meta')
    <meta name="description" content="Track leading buyers and sellers across NSE and BSE. Use real-time stock trading data to gauge market sentiment and identify active participant trends.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Buyers And Sellers In Stock Market
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Price Analysis</a></li>
                            <li><a>Only Buyers & Sellers</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">NSE & BSE Buyers–Sellers Data – Real-Time Market Depth & Trader Activity</h1>
    
    <section class="discription">
        <div class="container">
            <p>Explore the dynamics of stocks where only buying or selling activities dominate. Only buyers indicate stocks in high demand, potentially signalling future price movements. Conversely, only sellers highlight stocks facing substantial selling pressure. This section tracks these movements to keep you informed about market sentiment shifts.</p>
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
                        <li class="tab-btn active-btn" data-tab="#tab-1"><h5>BUYERS</h5></li>
                        <li class="tab-btn" data-tab="#tab-2"><h5>SELLERS</h5></li>
                    </ul>-->
                    <div class="search-inner">
                        <form class="row align-items-center">
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" value="B" id="buyers" checked>
                    				<label class="form-check-label" for="buyers">BUYERS</label>
                    			</div>
                    		</div>
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" value="S" id="sellers">
                    				<label class="form-check-label" for="sellers">SELLERS</label>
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
                                        <th>Bid Qty</th>
                                        <th>Last Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Prev Close(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Change(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Change(%)</th>
                                        <th>Volume(000's)</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="7">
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
		    //  Fetch Only Buyers/Sellers Stocks Based On Selection
				const buyers_selection = document.getElementById('buyers');
				const sellers_selection = document.getElementById('sellers');
				const nse_bse_selection = document.getElementById('nse_bse_selection');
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
					const buyers_sellers = buyers_selection.checked ? buyers_selection.value : sellers_selection.value;
					const nse_bse = nse_bse_selection.value;
					
					if(indices == "All")
					{
					    indices = "";
					}
					
					let api_url;
			
					if(nse_bse === 'NSE') 
					{
					    api_url = `https://stock.accordwebservices.com/NSEStock/GetOnlyBuyernSellers?ExCode=NE83D51S&Group=&SectorCode=&IndexCode=${indices}&Option=${buyers_sellers}&Top=&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					} 
					else if(nse_bse === 'BSE') 
					{
						api_url = `https://stock.accordwebservices.com/BSEStockXV/GetOnlyBuyernSellers?ExCode=BE49H6S&Group=&SectorCode=&IndexCode=${indices}&Option=${buyers_sellers}&Top=&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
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
                                        <td><a href="${company_details_url}">${stock.S_NAME}</a></td>
                                        <td>${stock.BidOfferQty}</td>
                                        <td>${stock.LastPrice}</td>
                                        <td>${stock.PrevClose}</td>
                                        <td>${stock.Chng}</td>
                                        <td>${stock.PerChng}</td>
                                        <td>${stock.Volume}</td>
                                    </tr>
                                `;
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							current_page_element.textContent = page;
		                }
		                else
		                {
		                    stock_data_container.innerHTML = '<tr><td colspan="7" style="color: red; text-align:center;">No Data Found</td></tr>';
		                }
		                
		                loader_row.style.display = 'none';
					})
					.catch(error => {
						console.error('Error fetching data:', error);
						
						loader_row.style.display = 'none';
                        stock_data_container.innerHTML = '<tr><td colspan="7" style="color: red; text-align:center;">Error fetching data</td></tr>';
					});
				}
			
				fetch_indices(nse_bse_selection.value);
			
				fetch_data('123', 1);
			
				buyers_selection.addEventListener('change', function() {
    				fetch_data(indices_selection.value, 1);
    			});
    			
				sellers_selection.addEventListener('change', function() {
    				fetch_data(indices_selection.value, 1);
    			});
    			
				nse_bse_selection.addEventListener('change', function() {
    				fetch_indices(this.value, 1);
				    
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