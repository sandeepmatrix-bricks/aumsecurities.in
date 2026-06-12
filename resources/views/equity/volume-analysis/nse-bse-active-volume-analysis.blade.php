@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Stock Volume Analysis
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Volume Analysis</a></li>
                            <li><a>Most Active Volume & Value</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Active Volume Analysis – Most Traded Stocks on NSE/BSE</h1>
    
    <section class="discription">
        <div class="container">
            <p>Identify the stocks experiencing the highest trading volumes in the market. Most active stocks reflect high investor interest and liquidity, making them crucial indicators of market sentiment. This section lists stocks with significant trading activities, helping you stay informed about market dynamics and popular trading choices.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'nse_bse_active_volume_analysis' ? 'active' : '' }}" href="{{ route('nse_bse_active_volume_analysis') }}">Most Active</a></li>
                <li><a class="{{ Route::currentRouteName() == 'nse_bse_block_deals' ? 'active' : '' }}" href="{{ route('nse_bse_block_deals') }}">Block Deals</a></li>
                <li><a class="{{ Route::currentRouteName() == 'nse_bse_bulk_deals' ? 'active' : '' }}" href="{{ route('nse_bse_bulk_deals') }}">Bulk Deals</a></li>
                <li><a class="{{ Route::currentRouteName() == 'highest_lowest_delivery' ? 'active' : '' }}" href="{{ route('highest_lowest_delivery') }}">Highest/Lowest Delivery</a></li>
            </ul>
        </div>
    </section>
    
    <section class="pricing-section sec-pad">
        <!--<div class="pattern-layer" style="background-image: url({{asset('public/frontend/images/shape/shape-3.png')}});"></div>-->
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tab-btn-box">
                    <!--<ul class="tab-btns tab-buttons clearfix">
                        <li class="tab-btn active-btn" data-tab="#tab-1"><h5>GAINERS</h5></li>
                        <li class="tab-btn" data-tab="#tab-2"><h5>LOSERS</h5></li>
                    </ul>-->
                    <div class="search-inner">
                    	<form class="row align-items-center">
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="most_active_value" value="Value" checked>
                    				<label class="form-check-label" for="most_active_value">VALUE</label>
                    			</div>
                    		</div>
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" value="Volume" id="most_active_volume">
                    				<label class="form-check-label" for="most_active_volume">VOLUME</label>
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
                            <table class="pricing-table datatable">
                                <thead class="table-header">
                                    <tr>
                                        <th>Company Name</th>
                                        <th>Last Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Prev Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Change(%)</th>
                                        <th>No. Of Shares('000s)</th>
                                        <th>Value(<i class="fa-solid fa-indian-rupee-sign"></i>in Lakh)</th>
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
		    //  Fetch Most Active Value/Volume Stocks Based On Selection
				const most_active_value_selection = document.getElementById('most_active_value');
				const most_active_volume_selection = document.getElementById('most_active_volume');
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
                            
                            /*if(exchange_code === 'NSE' && index.INDICES === 'Nifty 50') 
                            {
                                option.selected = true;
                            }
                            
                            if(exchange_code === 'BSE' && index.INDICES === 'S&P Bse 100') 
                            {
                                option.selected = true;
                                indices_selection.value = '2';
                            }*/
            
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
					const value_volume = most_active_value_selection.checked ? most_active_value_selection.value : most_active_volume_selection.value;
					const nse_bse = nse_bse_selection.value;
					
					let api_url;
					
					if(indices == "All")
					{
					    indices = "";
					}
			
					if(nse_bse === 'NSE') 
					{
					    if(value_volume == "Value")
					    {
					        api_url = `https://stock.accordwebservices.com/NSEStock/GetValueToppers?ExCode=NE83D51S&Group=&IndexCode=${indices}&Top=&Option=&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					    }
					    else if(value_volume == "Volume")
					    {
					        api_url = `https://stock.accordwebservices.com/NSEStock/GetVolumeToppers?ExCode=NE83D51S&Group=&IndexCode=${indices}&Top=&Option=&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					    }
					    
					} 
					else if(nse_bse === 'BSE') 
					{
					    if(value_volume == "Value")
					    {
					        api_url = `https://stock.accordwebservices.com/BSEStockXV/GetValueToppers?ExCode=BE49H6S&Group=&IndexCode=${indices}&Top=&Option=&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					    }
					    else if(value_volume == "Volume")
					    {
					        api_url = `https://stock.accordwebservices.com/BSEStockXV/GetVolumeToppers?ExCode=BE49H6S&Group=&IndexCode=${indices}&Top=&Option=&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					    }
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
                                        <td>${stock.Price}</td>
                                        <td>${stock.PrevPrice}</td>
                                        <td>${stock.PerChange}</td>
                                        <td>${stock.Volume}</td>
                                        <td>${stock.VALUE}</td>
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
			
				fetch_data('', 1);
			
				most_active_value_selection.addEventListener('change', function() {
    				fetch_data(indices_selection.value, 1);
    			});
    			
				most_active_volume_selection.addEventListener('change', function() {
    				fetch_data(indices_selection.value, 1);
    			});
    			
				nse_bse_selection.addEventListener('change', function() {
                    fetch_indices(this.value);
				    
                    if(this.value === 'BSE') 
                    {
                        indices_selection.value = '';
                        
                        fetch_data('', 1);
                    }
                    else if(this.value === 'NSE') 
                    {
                        indices_selection.value = '';
                        
                        fetch_data('', 1);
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