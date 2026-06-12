@extends('layouts.app')
@section('title', 'IPO Performance Tracker – NSE & BSE Listed IPO Returns | AUM Securities')

@section('meta_description', 'Analyze the post-listing performance of IPOs on NSE and BSE. Compare listing gains, returns, and subscription data for better investment insights.')

@section('meta')
    <meta name="description" content="Analyze the post-listing performance of IPOs on NSE and BSE. Compare listing gains, returns, and subscription data for better investment insights.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        IPO Performance
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>IPO</a></li>
                            <li><a>Performance</a></li>
                            <li><a>IPO Performance</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">IPO Performance – Returns & Listing Gains on NSE/BSE</h1>
    
    <section class="discription">
        <div class="container">
            <p>Track the overall performance of recent IPOs. This section provides a comprehensive overview of how newly listed companies are performing in the market, including price movements and trading volumes, helping you assess the success and market reception of these public offerings.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'best_performers_ipo_nse_bse' ? 'active' : '' }}" href="{{ route('best_performers_ipo_nse_bse') }}">Best Performance</a></li>
                <li><a class="{{ Route::currentRouteName() == 'ipo_performance_nse_bse' ? 'active' : '' }}" href="{{ route('ipo_performance_nse_bse') }}">IPO Performance</a></li>
            </ul>
        </div>
    </section>
    
    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Company Name</th>
                                        <th>Offer Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Lsting Date</th>
                                        <th>List Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Last Traded Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Volume</th>
                                        <th>Change(%)</th>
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
		        const stock_data_container = document.getElementById('stock_data_container');
		        const loader_row = document.getElementById('loader_row');
		        
				const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;
			
				function fetch_data(page) 
				{
				    let api_url;
					
					api_url = `https://ipo.accordwebservices.com/IPO/GetBestPerformers?EXCHG=&Opt=ALL&Period_Type=YY&Period=1&PageNo=${page}&PageSize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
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
							    
							    const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                  "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                                ];
                                
							    //  Open Date
							    const open_date_string = stock.ListDate;
                                const open_date = new Date(open_date_string);
                                
                                const open_date_day = open_date.getDate();
                                const open_date_month_index = open_date.getMonth();
                                const open_date_year = open_date.getFullYear();
                                const formatted_listing_date = `${open_date_day}-${month_names[open_date_month_index]}-${open_date_year}`;
                                
                                var change_percent = parseFloat(stock.Change).toFixed(2);
                                
                                const generate_slug = (text) => {
                                    return text.toString().toLowerCase()
                                        .replace(/\s+/g, '-')           
                                        .replace(/[^\w\-]+/g, '')       
                                        .replace(/\-\-+/g, '-')         
                                        .replace(/^-+/, '')             
                                        .replace(/-+$/, '');            
                                };
                
                                const base_url = "{{ url('/') }}";
                                const slug = generate_slug(stock.Company);
                                const fin_code = stock.FinCode;
                                
                                const ipo_details_url = `${base_url}/ipo/${slug}/${fin_code}`;
                                
                                return `
    								<tr>
                                        <td><a href="${ipo_details_url}">${stock.Company}</a></td>
                                        <td>${stock.OfferPrice}</td>
                                        <td>${formatted_listing_date}</td>
                                        <td>${stock.ListPrice}</td>
                                        <td>${stock.LastPrice}</td>
                                        <td>${stock.Volume}</td>
                                        <td>${change_percent}</td>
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
		});
	</script>
@endsection