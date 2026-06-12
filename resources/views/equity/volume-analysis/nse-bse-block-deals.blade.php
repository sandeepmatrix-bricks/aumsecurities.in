@extends('layouts.app')
@section('title', 'NSE & BSE Block Deals – Institutional Trading Data | AUM Securities')

@section('meta_description', 'Comprehensive list of recent NSE and BSE block deals with trade volumes, prices, and participants. Institutional transaction insights supporting data-driven equity analysis.')

@section('meta')
    <meta name="description" content="Comprehensive list of recent NSE and BSE block deals with trade volumes, prices, and participants. Institutional transaction insights supporting data-driven equity analysis.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        NSE/BSE Block Deals
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Volume Analysis</a></li>
                            <li><a>Block Deals</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">NSE/BSE Block Deals – Bulk Transactions & Market Activity Updates</h1>
    
    <section class="discription">
        <div class="container">
            <p>Explore transactions involving large quantities of stocks, known as Block Deals. These deals, typically executed off-market between institutional investors or high-net-worth individuals, can impact stock prices significantly. This section provides insights into Block Deals, offering visibility into substantial transactions influencing market movements.</p>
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
                    			<label for="autoSizingInput" class="visually-hidden">Exchange</label>
                    			<select class="form-control" name="nse_bse_selection" id="nse_bse_selection">
                    				<!--<option value="NSE" selected="selected">NSE</option>-->
                    				<option value="BSE" selected="selected">BSE</option>
                    			</select>
                    		</div>
                    		<div class="col">
                    			<label for="autoSizingInput" class="visually-hidden">From Date</label>
                    			<input type="text" class="form-control datepicker" name="from_date" id="from_date" placeholder="Select From Date" readonly>
                    		</div>
                    		<div class="col">
                    			<label for="autoSizingInput" class="visually-hidden">To Date</label>
                    			<input type="text" class="form-control datepicker" name="to_date" id="to_date" placeholder="Select To Date" readonly>
                    		</div>
                    		<div class="col">
                    			<button type="button" id="go_button" class="theme-btn btn-three submit-btn">GO</button>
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
                            <table class="pricing-table datatable">
                                <thead class="table-header">
                                    <tr>
                                        <th>Company Name</th>
                                        <th>Date</th>
                                        <th>Client Name</th>
                                        <th>Deal Type</th>
                                        <th>Qty.(000's)</th>
                                        <th>Last Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Trade Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Value(<i class="fa-solid fa-indian-rupee-sign"></i>in Lakh)</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="8">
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
		    //  Fetch Block Deals Based On Selection
				const nse_bse_selection = document.getElementById('nse_bse_selection');
				const from_date_selection = document.getElementById('from_date');
				const to_date_selection = document.getElementById('to_date');
				
				const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;
				
				const stock_data_container = document.getElementById('stock_data_container');
				const loader_row = document.getElementById('loader_row');
			
				function fetch_data(page) 
				{
					const nse_bse = nse_bse_selection.value;
					const from_date = from_date_selection.value;
					const to_date = to_date_selection.value;
					
					let api_url;
					
					if(nse_bse === 'NSE') 
					{
					    api_url = `https://stock.accordwebservices.com/NSEStockXV/GetBlockDeals?ExCode=NE49H6S&Group=&IndexCode=&Top=&ForPeriod=${from_date}&ToDate=${to_date}&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					} 
					else if(nse_bse === 'BSE') 
					{
						api_url = `https://stock.accordwebservices.com/BSEStockXV/GetBlockDeals?ExCode=BE49H6S&Group=&IndexCode=&Top=&ForPeriod=${from_date}&ToDate=${to_date}&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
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
                                        <td>${stock.UPD_TIME}</td>
                                        <td>${stock.CLIENTNAME}</td>
                                        <td>${stock.DEALTYPE}</td>
                                        <td>${stock.VOLUME}</td>
                                        <td>${stock.LASTPRICE}</td>
                                        <td>${stock.TRADEPRICE}</td>
                                        <td>${stock.VALUE}</td>
                                    </tr>
                                `;
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							current_page_element.textContent = page;
		                }
		                else
		                {
		                    stock_data_container.innerHTML = '<tr><td colspan="8" style="color: red; text-align:center;">No Data Found</td></tr>';
		                }
		                
		                loader_row.style.display = 'none';
					})
					.catch(error => {
						console.error('Error fetching data:', error);
						
						loader_row.style.display = 'none';
                        stock_data_container.innerHTML = '<tr><td colspan="8" style="color: red; text-align:center;">Error fetching data</td></tr>';
					});
				}
				
				fetch_data(1);
			
				nse_bse_selection.addEventListener('change', function() {
                    fetch_data(1);
                });
                
				/*from_date_selection.addEventListener('change', function() {
    				fetch_data();
    			});
				
				to_date_selection.addEventListener('change', function() {
    				fetch_data();
    			});*/
    			
    			const go_button = document.getElementById('go_button');
                
                go_button.addEventListener('click', function(event) {
                    event.preventDefault();
                    fetch_data(1);
                });
                
                //  Pagination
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
		});
	</script>
@endsection