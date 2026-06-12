@extends('layouts.app')
@section('title', 'Dividend Yield Calculator & Payout Tracker for Indian Stocks – AUM Securities')

@section('meta_description', 'Track dividend stocks in India and calculate dividend yield with AUM Securities. View payout history, ex-dates, yield %, and complete dividend details for listed companies.')

@section('meta')
    <meta name="description" content="Track dividend stocks in India and calculate dividend yield with AUM Securities. View payout history, ex-dates, yield %, and complete dividend details for listed companies.">
@endsection
@section('content')
<style>
.heading {
    position: relative;
    display: block;
    line-height: 1;
    font-size: 20px;
    font-weight: 700;
    margin: 4px 0px;
    color: #116a9a;
}

</style>

    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text heading">
                         Equity- Dividend Details 
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Corporate Action</a></li>
                            <li><a>Dividend Details</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Dividend Details – Company Dividend History & Announcements</h1>
    
    <section class="discription">
        <div class="container">
            <p>Looking to boost your investment returns? Use our dividend yield calculator to know the performance of dividend stocks in India. Track payouts, compare yields, and make proper expert choices, all in one place. </p>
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
                                        <th>Dividend Date</th>
                                        <th>Record Date</th>
                                        <th>Dividend(%)</th>
                                        <th>Interim/Final/Dividend</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="5">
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

 <section class="faq-section">   <div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
            <div class="accordion" id="riskFaqs">

     

<!-- Q2 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingTwo">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
            What is an equity dividend?
        </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            An equity dividend refers to the part of a company’s profits that is distributed to its shareholders in the form of additional shares or cash. It's one of the key benefits of investing in dividend-paying companies.
            <br><br>
            • Equity dividends are typically paid by financially stable companies with consistent earnings.  
            <br>
            • These dividends are declared by the company's board and distributed on a per-share basis.  
            <br>
            • They serve as a reward to shareholders and reflect the company's financial health and commitment to investor returns.  
            <br>
            • Equity dividends can be reinvested to buy more shares, increasing your long-term holdings.  
            <br><br>
            AUM Securities offers research and advisory services that help clients identify companies with consistent dividend payout histories.
        </div>
    </div>
</div>

<!-- Q3 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingThree">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
            How can I find high dividend-paying stocks in India?
        </button>
    </h2>
    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Identifying high dividend-paying stocks in India involves analysing a mix of financial indicators and market trends.  
            <br><br>
            • Look for companies with a strong track record of consistent dividend payments. <br>
            • Use tools like a dividend yield calculator to compare yields across companies. <br>
            • Focus on sectors like utilities, FMCG, and oil & gas, known for regular payouts. <br>
            • Check stock screener platforms for “dividend stocks India” filters that show top-yielding companies.  
            <br><br>
            AUM Securities provides curated stock recommendations, helping investors discover high-performing dividend stocks tailored to their goals.
        </div>
    </div>
</div>

<!-- Q4 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingFour">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
            How do I calculate dividend yield on my investments?
        </button>
    </h2>
    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Dividend yield is a financial ratio that tells how much a company pays in dividends relative to its stock price.  
            <br><br>
            • <strong>Use the formula:</strong> Dividend Yield = (Annual Dividend per Share / Current Share Price) × 100.  
            <br>
            • <strong>for example:</strong> If a company pays ₹10 per share annually and its current stock price is ₹200, the dividend yield is 5%.  
            <br>
            • A higher yield indicates better returns, but it’s important to check the company’s stability too.  
            <br>
            • Online tools like a dividend yield calculator simplify this process for multiple stocks.  
            <br><br>
            At AUM Securities, investors can access tools and support to evaluate dividend yield as part of a broader investment strategy.
        </div>
    </div>
</div>

<!-- Q5 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingFive">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
            How can I track my dividend income?
        </button>
    </h2>
    <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Tracking dividend income helps investors understand their cash flow and reinvestment opportunities.  
            <br><br>
            • Maintain a dividend tracking spreadsheet with company names, payout dates, and amounts. <br>
            • Use brokerage account features or financial apps that log dividend payments. <br>
            • Set calendar reminders for dividend record and payment dates. <br>
            • Some platforms offer downloadable dividend reports for annual tax filing.  
            <br><br>
            AUM Securities provides portfolio tracking services that include dividend monitoring and timely alerts for payouts.
        </div>
    </div>
</div>

<!-- Q6 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingSix">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
            Does AUM Securities provide alerts for upcoming dividends?
        </button>
    </h2>
    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Yes, AUM Securities offers timely dividend alerts and notifications as part of its client service offerings.  
            <br><br>
            • Clients receive updates on record dates, ex-dividend dates, and payout amounts.  
            <br>
            • Personalised alerts help investors plan reinvestments or evaluate stock performance.  
            <br>
            • These alerts also include insights into dividend consistency and company financials.<br>
            • You can opt in for email or SMS notifications for convenience.  
            <br><br>
            Such services from AUM Securities make dividend investing more transparent and efficient for long-term investors.
        </div>
    </div>
</div>

<!-- Q7 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingSeven">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
            Do I need to pay tax on dividends received?
        </button>
    </h2>
    <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Yes, dividends received from Indian companies are taxable in the hands of the investor as per current tax laws.  
            <br><br>
            • As of now, dividends are taxed as <strong>‘Income from Other Sources’</strong> at the applicable income tax slab rate.  
            <br>
            • Tracking your dividend income helps you stay compliant and avoid under-reporting.  
            <br><br>
            AUM Securities supports clients with tax insights and reporting tools to help manage dividend-related obligations smoothly.
        </div>
    </div>
</div>


      

    </div>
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
					
					api_url = `https://corpaction.accordwebservices.com/Bulletin/Show_CorpAction?FinCode=&CorpActID=77&FromDate=&ToDate=&PageNo=${page}&PageSize=${items_per_page}&SortExp=&SortDirect=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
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
							    
							    return `
    								<tr>
                                        <td>${stock['Company Name']}</td>
                                        <td>${stock['Dividend Date']}</td>
                                        <td>${stock['Record Date']}</td>
                                        <td>${stock['Dividend %']}</td>
                                        <td>${stock['Interim / Final / Dividend']}</td>
                                    </tr>
                                `;
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							current_page_element.textContent = page;
		                }
		                else
		                {
		                    stock_data_container.innerHTML = '<tr><td colspan="5" style="color: red; text-align:center;">No Data Found</td></tr>';
		                }
		                
		                loader_row.style.display = 'none';
					})
					.catch(error => {
						console.error('Error fetching data:', error);
						
						loader_row.style.display = 'none';
                        stock_data_container.innerHTML = '<tr><td colspan="5" style="color: red; text-align:center;">Error fetching data</td></tr>';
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
				
				fetch_data(current_page);
		});
	</script>
@endsection