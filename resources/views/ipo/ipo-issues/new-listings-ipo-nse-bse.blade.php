@extends('layouts.app')
@section('title', 'Latest IPO Listings 2025  – NSE & BSE Performance Review | AUM Securities')

@section('meta_description', 'Explore newly listed IPOs on NSE and BSE with live updates, listing gains, and expert performance analysis. Stay informed about the best performing IPOs of 2025 with AUM Securities.')

@section('meta')
    <meta name="description" content="Explore newly listed IPOs on NSE and BSE with live updates, listing gains, and expert performance analysis. Stay informed about the best performing IPOs of 2025 with AUM Securities.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        New Listings
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>IPO</a></li>
                            <li><a>IPO Issues</a></li>
                            <li><a>New Listings</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">New IPO Listings on NSE & BSE – Latest Market Debuts</h1>
    <section class="discription">
        <div class="container">
            <p>Explore companies that have recently listed on the stock exchanges. This section highlights new listings, offering insights into their initial trading performance and market reception, helping you stay informed about the latest entrants in the market.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'current_issues_ipo_bse_nse' ? 'active' : '' }}" href="{{ route('current_issues_ipo_bse_nse') }}">Current Issues</a></li>
                <li><a class="{{ Route::currentRouteName() == 'forthcoming_ipo_issues' ? 'active' : '' }}" href="{{ route('forthcoming_ipo_issues') }}">Forthcoming Issues</a></li>
                <li><a class="{{ Route::currentRouteName() == 'closed_ipo_issues' ? 'active' : '' }}" href="{{ route('closed_ipo_issues') }}">Closed Issues</a></li>
                <li><a class="{{ Route::currentRouteName() == 'new_listings_ipo_nse_bse' ? 'active' : '' }}" href="{{ route('new_listings_ipo_nse_bse') }}">New Listings</a></li>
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
                                        <th>Listing(Date)</th>
                                        <th>High Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Low Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>LTP(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Volume(Nos.)</th>
                                        <th>List Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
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
					
					api_url = `https://ipo.accordwebservices.com/IPO/GetNewListing?EXCHG=&Top=&PageNo=${page}&PageSize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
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
                                
                                //  Close Date
							    const close_date_string = stock.CLOSEDATE;
                                const close_date = new Date(close_date_string);
                                
                                const close_date_day = close_date.getDate();
                                const close_date_month_index = close_date.getMonth();
                                const close_date_year = close_date.getFullYear();
                                const formatted_close_date = `${close_date_day}-${month_names[close_date_month_index]}-${close_date_year}`;
                                
                                //  Issue Price
                                let issue_price = stock.ISSUEPRICE;
                                
                                if (!issue_price || issue_price.trim() === "") 
                                {
                                    issue_price = "NA";
                                }
                                
                                
                                //  List Price
                                let list_price = stock.LISTPRICE;
                                
                                if (!list_price || list_price.trim() === "") 
                                {
                                    list_price = "NA";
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
                                const slug = generate_slug(stock.Company);
                                const fin_code = stock.FinCode;
                                
                                const ipo_details_url = `${base_url}/ipo/${slug}/${fin_code}`;
                                
							    return `
    								<tr>
                                        <td><a href="${ipo_details_url}">${stock.Company}</a></td>
                                        <td>${formatted_listing_date}</td>
                                        <td>${stock.High}</td>
                                        <td>${stock.Low}</td>
                                        <td>${stock.LastPrice}</td>
                                        <td>${stock.Volume}</td>
                                        <td>${stock.ListPrice}</td>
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