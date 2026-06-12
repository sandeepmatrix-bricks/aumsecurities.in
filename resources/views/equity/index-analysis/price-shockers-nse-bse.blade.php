@extends('layouts.app')
@section('title', 'NSE & BSE Price Shockers 2025 – Top Gainers & Losers Today | AUM Securities')

@section('meta_description', 'Discover the day’s top price shockers on NSE and BSE with real-time gainers, losers, and market analysis. Stay ahead with stock performance trends and expert reviews from AUM Securities.')

@section('meta')
    <meta name="description" content="Discover the day’s top price shockers on NSE and BSE with real-time gainers, losers, and market analysis. Stay ahead with stock performance trends and expert reviews from AUM Securities.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Price Shockers
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Index Analysis</a></li>
                            <li><a>Price Shockers</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">NSE & BSE Price Shockers – Biggest Intraday Gainers & Losers</h1>
    <section class="discription">
        <div class="container">
            <p>Discover stocks experiencing unexpected and significant price movements. This section lists stocks with sudden and substantial price changes, providing insights into market reactions and potential trading opportunities.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'nse_bse_live_indices' ? 'active' : '' }}" href="{{ route('nse_bse_live_indices') }}">Live Indices</a></li>
                <li><a class="{{ Route::currentRouteName() == 'rising_vdp' ? 'active' : '' }}" href="{{ route('rising_vdp') }}">Rising VDP</a></li>
                <li><a class="{{ Route::currentRouteName() == 'rise_volume_delivery_and_fall_in_price' ? 'active' : '' }}" href="{{ route('rise_volume_delivery_and_fall_in_price') }}">Rising VD Price in Price</a></li>
                <li><a class="{{ Route::currentRouteName() == 'price_shockers_nse_bse' ? 'active' : '' }}" href="{{ route('price_shockers_nse_bse') }}">Price Shockers</a></li>
                <li><a class="{{ Route::currentRouteName() == 'volume_shockers_nse_bse' ? 'active' : '' }}" href="{{ route('volume_shockers_nse_bse') }}">Volume Shockers</a></li>
                <li><a class="{{ Route::currentRouteName() == 'delivery_shockers' ? 'active' : '' }}" href="{{ route('delivery_shockers') }}">Delivery Shockers</a></li>
            </ul>
        </div>
    </section>
    
    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tab-btn-box">
                    <div class="search-inner">
                    	<form class="row align-items-center">
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="nse" value="NSE" checked>
                    				<label class="form-check-label" for="nse">NSE</label>
                    			</div>
                    		</div>
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="bse" value="BSE">
                    				<label class="form-check-label" for="bse">BSE</label>
                    			</div>
                    		</div>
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
                                        <th>Last Price (<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Volume (000's)</th>
                                        <th>Value (<i class="fa-solid fa-indian-rupee-sign"></i>in Lakhs)</th>
                                        <th>5 Days (<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Change (%)</th>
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
		    //  Fetch News
		        const nse_selection = document.getElementById('nse');
				const bse_selection = document.getElementById('bse');
				
				const stock_data_container = document.getElementById('stock_data_container');
				const loader_row = document.getElementById('loader_row');
				
				const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;
			
				function fetch_data(page) 
				{
				    const nse_bse = nse_selection.checked ? nse_selection.value : bse_selection.value;
				    
					let api_url;
					
					if(nse_bse === "NSE")
					{
					    api_url = `https://stock.accordwebservices.com/NSEStock/GetPriceShockers?ExCode=NE83D51S&Group=&SectorCode=&AvgValueDay=3&PerChngValue=&Price=&IndexCode=&Top=&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					}
					else if(nse_bse === "BSE")
					{
					    api_url = `https://stock.accordwebservices.com/BSEStockXV/GetPriceShockers?ExCode=BE49H6S&Group=&SectorCode=&AvgValueDay=3&PerChngValue=&Price=&IndexCode=&Top=&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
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
							    var formatted_change = parseFloat(stock.AvgPerChng5DayBeforeValue).toFixed(2);
							    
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
                                        <td>${stock.LastPrice}</td>
                                        <td>${stock.Volume}</td>
                                        <td>${stock.LastValue}</td>
                                        <td>${stock.Avg5DayBeforeValue}</td>
                                        <td>${formatted_change}</td>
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
				
				prev_button.addEventListener('click', function (event) {
                    event.preventDefault();
                    if(current_page > 1) 
                    {
                        current_page--;
                        fetch_data(current_page);
                    }
                });
        
                next_button.addEventListener('click', function (event) {
                    event.preventDefault();
                    current_page++;
                    fetch_data(current_page);
                });
				
				fetch_data(1);
				
				nse_selection.addEventListener('change', function() {
    				fetch_data(1);
    			});
    			
				bse_selection.addEventListener('change', function() {
    				fetch_data(1);
    			});
		});
	</script>
@endsection