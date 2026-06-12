@extends('layouts.app')
@section('title', 'Delivery Shockers – Unusual Stock Delivery Trends | AUM Securities')

@section('meta_description', 'Track stocks with unusual delivery volumes and market movement. Identify delivery shockers on NSE & BSE to make smarter equity trading decisions.')

@section('meta')
    <meta name="description" content="Track stocks with unusual delivery volumes and market movement. Identify delivery shockers on NSE & BSE to make smarter equity trading decisions.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Delivery Shockers
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Index Analysis</a></li>
                            <li><a>Delivery Shockers</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Delivery Shockers – High Delivery Percentage Stocks</h1>
    
    <section class="discription">
        <div class="container">
            <p>Identify stocks with unexpected changes in delivery percentages. This section focuses on delivery shockers, showing substantial shifts in the number of shares taken into or out of dematerialized accounts, reflecting investor confidence and market trends.</p>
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
                                        <th>Deliver Quantity (000's)</th>
                                        <th>Prev. Deliver Quantity (000's)</th>
                                        <th>Change (Actual)</th>
                                        <th>Change (%)</th>
                                        <th>Change (Actual <i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Change (%)</th>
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
            <!--<div class="link-box centred">
                <ul class="pagination clearfix">
                    <li><a href="javascript:void(0);" id="prev"><i class="flaticon-left-arrow"></i></a></li>
                    <li><a href="javascript:void(0);" class="current" id="current_page">1</a></li>
                    <li><a href="javascript:void(0);" id="next"><i class="flaticon-right-arrow"></i></a></li>
                </ul>
            </div>-->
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
				
				/*const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;*/
			
				function fetch_data() 
				{
				    const nse_bse = nse_selection.checked ? nse_selection.value : bse_selection.value;
				    
					let api_url;
					
					if(nse_bse === "NSE")
					{
					    api_url = `https://stock.accordwebservices.com/NSEStock/GetDeliveryShockersData?ExCode=NE83D51S&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					}
					else if(nse_bse === "BSE")
					{
					    api_url = `https://stock.accordwebservices.com/BSEStockXV/GetDeliveryShockersData?ExCode=BE49H6S&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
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
							    var delivery_quantity = parseFloat(stock.CurrentDELVVOLUME).toFixed(2);
							    var prev_delivery_quantity = parseFloat(stock.PrevDELVVOLUME).toFixed(2);
							    var change_actual = parseFloat(stock.DELVVOLUMEChange).toFixed(2);
							    var change_percent = parseFloat(stock.DELVVOLUME_PERCHANGE).toFixed(2);
							    var percent = parseFloat(stock.Change).toFixed(2);
							    
							    const generate_slug = (text) => {
                                    return text.toString().toLowerCase()
                                        .replace(/\s+/g, '-')           
                                        .replace(/[^\w\-]+/g, '')       
                                        .replace(/\-\-+/g, '-')         
                                        .replace(/^-+/, '')             
                                        .replace(/-+$/, '');            
                                };
                
                                const base_url = "{{ url('/') }}";
                                const slug = generate_slug(stock.S_Name);
                                const fin_code = stock.Fincode;
                                
                                const company_details_url = `${base_url}/company/${slug}/${fin_code}`;
                                
							    return `
    								<tr>
                                        <td><a href="${company_details_url}">${stock.S_Name}</a></td>
                                        <td>${delivery_quantity}</td>
                                        <td>${prev_delivery_quantity}</td>
                                        <td>${change_actual}</td>
                                        <td>${change_percent}</td>
                                        <td>${stock.CurrentLTP}</td>
                                        <td>${percent}</td>
                                    </tr>
                                `;
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							/*current_page_element.textContent = page;*/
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
				
				/*prev_button.addEventListener('click', function (event) {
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
                });*/
				
				fetch_data();
				
				nse_selection.addEventListener('change', function() {
    				fetch_data();
    			});
    			
				bse_selection.addEventListener('change', function() {
    				fetch_data();
    			});
		});
	</script>
@endsection