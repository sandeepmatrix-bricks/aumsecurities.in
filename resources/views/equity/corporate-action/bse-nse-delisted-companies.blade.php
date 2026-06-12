@extends('layouts.app')
@section('title', 'Delisted Companies – NSE & BSE Delisting Updates | AUM Securities')

@section('meta_description', 'Check the latest list of delisted companies from NSE and BSE. Stay informed on corporate delistings, investor notices, and compliance-related updates.')

@section('meta')
    <meta name="description" content="Check the latest list of delisted companies from NSE and BSE. Stay informed on corporate delistings, investor notices, and compliance-related updates.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Delisted Companies
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Corporate Action</a></li>
                            <li><a>Delisted Companies</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">List of Delisted Companies – NSE & BSE</h1>
    
    <section class="discription">
        <div class="container">
            <p>Stay informed about companies that have been delisted from stock exchanges. This section provides details on delisting reasons, procedures, and the implications for shareholders, helping you manage your investment portfolio effectively.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'bse_corporate_announcements' ? 'active' : '' }}" href="{{ route('bse_corporate_announcements') }}">BSE Announcements</a></li>
                <li><a class="{{ Route::currentRouteName() == 'book_closures' ? 'active' : '' }}" href="{{ route('book_closures') }}">Book Closure</a></li>
                <li><a class="{{ Route::currentRouteName() == 'forthcoming_board_meetings' ? 'active' : '' }}" href="{{ route('forthcoming_board_meetings') }}">Board Meetings</a></li>
                <li><a class="{{ Route::currentRouteName() == 'forthcoming_bonus_issues' ? 'active' : '' }}" href="{{ route('forthcoming_bonus_issues') }}">Bonus Issues</a></li>
                <li><a class="{{ Route::currentRouteName() == 'rights_issues' ? 'active' : '' }}" href="{{ route('rights_issues') }}">Right Issues</a></li>
                <li><a class="{{ Route::currentRouteName() == 'split_of_face_value' ? 'active' : '' }}" href="{{ route('split_of_face_value') }}">Split Of Face Value</a></li>
                <li><a class="{{ Route::currentRouteName() == 'dividends_details' ? 'active' : '' }}" href="{{ route('dividends_details') }}">Dividend Details</a></li>
                <li><a class="{{ Route::currentRouteName() == 'bse_nse_delisted_companies' ? 'active' : '' }}" href="{{ route('bse_nse_delisted_companies') }}">Delisted Companies</a></li>
                <li><a class="{{ Route::currentRouteName() == 'company_name_change_list' ? 'active' : '' }}" href="{{ route('company_name_change_list') }}">Change Of Names</a></li>
            </ul>
        </div>
    </section>
    
    <section class="alphabet intervalmenus">
        <div class="container">
            <ul>
                <li><a href="javascript:void(0);">A</a></li>
                <li><a href="javascript:void(0);">B</a></li>
                <li><a href="javascript:void(0);">C</a></li>
                <li><a href="javascript:void(0);">D</a></li>
                <li><a href="javascript:void(0);">E</a></li>
                <li><a href="javascript:void(0);">F</a></li>
                <li><a href="javascript:void(0);">G</a></li>
                <li><a href="javascript:void(0);">H</a></li>
                <li><a href="javascript:void(0);">I</a></li>
                <li><a href="javascript:void(0);">J</a></li>
                <li><a href="javascript:void(0);">K</a></li>
                <li><a href="javascript:void(0);">L</a></li>
                <li><a href="javascript:void(0);">M</a></li>
                <li><a href="javascript:void(0);">N</a></li>
                <li><a href="javascript:void(0);">O</a></li>
                <li><a href="javascript:void(0);">P</a></li>
                <li><a href="javascript:void(0);">Q</a></li>
                <li><a href="javascript:void(0);">R</a></li>
                <li><a href="javascript:void(0);">S</a></li>
                <li><a href="javascript:void(0);">T</a></li>
                <li><a href="javascript:void(0);">U</a></li>
                <li><a href="javascript:void(0);">V</a></li>
                <li><a href="javascript:void(0);">W</a></li>
                <li><a href="javascript:void(0);">X</a></li>
                <li><a href="javascript:void(0);">Y</a></li>
                <li><a href="javascript:void(0);">Z</a></li>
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
                                        <th>BSE Code</th>
                                        <th>NSE Code</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="3">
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
				const stock_data_container = document.getElementById('stock_data_container');
				const loader_row = document.getElementById('loader_row');
				
				/*const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;*/
                
                let selected_alphabet = 'A';
			
				function fetch_data(alphabet = selected_alphabet) 
				{
					let api_url;
					
					api_url = `https://stock.accordwebservices.com/NSEStock/GetDelistedCompanies?Alpha=${alphabet}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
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
							    
							    let symbol = stock.SYMBOL;
                                
                                if (!symbol || symbol.trim() === "") 
                                {
                                    symbol = "NA";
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
                                const slug = generate_slug(stock.CompName);
                                const fin_code = stock.Fincode;
                                
                                const company_details_url = `${base_url}/company/${slug}/${fin_code}`;
                                
							    return `
    								<tr>
                                        <td><a href="${company_details_url}">${stock.CompName}</a></td>
                                        <td>${stock.ScripCode}</td>
                                        <td>${symbol}</td>
                                    </tr>
                                `;
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							/*current_page_element.textContent = page;*/
		                }
		                else
		                {
		                    stock_data_container.innerHTML = '<tr><td colspan="3" style="color: red; text-align:center;">No Data Found</td></tr>';
		                }
		                
		                loader_row.style.display = 'none';
					})
					.catch(error => {
						console.error('Error fetching data:', error);
						
						loader_row.style.display = 'none';
                        stock_data_container.innerHTML = '<tr><td colspan="3" style="color: red; text-align:center;">Error fetching data</td></tr>';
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
                
                const alphabet_links = document.querySelectorAll('.alphabet.intervalmenus a');
                alphabet_links.forEach(link => {
                    link.addEventListener('click', function(event) {
                        event.preventDefault();
                        
                        alphabet_links.forEach(alphabetLink => {
                            alphabetLink.classList.remove('active');
                        });
                        
                        this.classList.add('active');
                        selected_alphabet = this.textContent;
                        fetch_data(selected_alphabet);
                    });
                    
                    if (link.textContent === selected_alphabet) 
                    {
                        link.classList.add('active');
                    }
                });
				
				fetch_data(selected_alphabet);
		});
	</script>
@endsection