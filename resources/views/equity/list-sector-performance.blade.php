@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        {{ $matched_sector['INDICES'] }}
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a href="{{ route('equity') }}">Equity</a></li>
                            <li><a href="{{ route('sector_performance') }}">Sector Performance</a></li>
                            <li><a>{{ $matched_sector['INDICES'] }}</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--<section class="discription">
        <div class="container">
            <p>Discover stocks with the biggest price movements. Top Gainers show the highest price increases, while Top Losers highlight the largest declines. Stay updated on market trends with detailed percentage changes and company information.</p>
        </div>
    </section>-->
    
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
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="top_gainers" value="Gain" checked>
                    				<label class="form-check-label" for="top_gainers">GAINERS</label>
                    			</div>
                    		</div>
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" value="Lose" id="top_losers">
                    				<label class="form-check-label" for="top_losers">LOSERS</label>
                    			</div>
                    		</div>
                    		<div class="col">
                    			<label for="autoSizingInput" class="visually-hidden">Options</label>
                    			<select class="form-control" name="period_selection" id="period_selection">
                    				<option value="DAILY" selected="selected">Daily</option>
                    				<option value="WEEKLY">Weekly</option>
                    				<option value="MONTHLY">Monthly</option>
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
                                        <th>Change(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Volume in('000s)</th>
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
		    const gainers_selection = document.getElementById('top_gainers');
			const losers_selection = document.getElementById('top_losers');
			const period_selection = document.getElementById('period_selection');
			const nse_bse = '{{ $nse_bse }}';
			const indices = '{{ $matched_sector["Val"] }}';
			
			const prev_button = document.getElementById('prev');
            const next_button = document.getElementById('next');
            const current_page_element = document.getElementById('current_page');
    
            let current_page = 1;
            const items_per_page = 10;
			
			const stock_data_container = document.getElementById('stock_data_container');
			const loader_row = document.getElementById('loader_row');
			
			
			function fetch_data(page) 
			{
				const gainers_losers = gainers_selection.checked ? gainers_selection.value : losers_selection.value;
				const period = period_selection.value;
				
				let api_url;
		
				if(nse_bse === 'NSE') 
				{
					api_url = `https://stock.accordwebservices.com/NSEStock/GetGainersnLosers?ExCode=NE83D51S&Group=&Type=${gainers_losers}&Indices=${indices}&Option=&Period=${period}&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirect=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				} 
				else if(nse_bse === 'BSE') 
				{
					api_url = `https://stock.accordwebservices.com/BSEStockXV/GetGainersnLosers?ExCode=BE49H6S&Group=&Type=${gainers_losers}&Indices=${indices}&Option=&Period=${period}&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirect=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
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
                            
                            if (!company_name || company_name.trim() === "") 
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
                                    <td>${stock.CLOSE_PRICE}</td>
                                    <td>${stock.PREVCLOSE}</td>
                                    <td>${stock.PERCHG}</td>
                                    <td>${stock.NETCHG}</td>
                                    <td>${stock.VOLUME}</td>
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
			
		
			fetch_data(1);
		
			gainers_selection.addEventListener('change', function() {
				fetch_data(1);
			});
			
			losers_selection.addEventListener('change', function() {
				fetch_data(1);
			});
			
			period_selection.addEventListener('change', function() {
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