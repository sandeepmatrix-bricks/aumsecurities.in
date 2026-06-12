@extends('layouts.app')
@section('title', 'Invest in India’s Top-Performing Small Cap Funds for Long-Term Returns | AUM Securities')

@section('meta_description', 'Compare leading small cap mutual funds for 2025. Analyse returns, volatility, SIP performance, and start building your investment portfolio today.')

@section('meta')
    <meta name="description" content="Compare leading small cap mutual funds for 2025. Analyse returns, volatility, SIP performance, and start building your investment portfolio today.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                    Small-Cap Funds
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                    <ul>
                    <li><a href="{{ route('/') }}">Home</a></li>
                    <li><a href="{{ route('mutual_funds') }}">Mutual Funds </a></li>
                    <li><a>Small-Cap Funds</a></li>
                    </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--<section class="discription">
        <div class="container">
            <p>Discover the top-ranked mutual funds based on performance metrics. This section highlights the best-performing funds, providing a quick reference to help you identify potential investment opportunities. </p>
        </div>
    </section>-->
    <!--<section class="intervalmenus">-->
    <!--  <div class="container">-->
        <!--<ul>-->
        <!--  <li><a href="{{route('fund_industry_profile')}}">Fund Profile</a></li>-->
        <!--  <li><a href="{{route('scheme_profile')}}">Scheme Profile</a></li>-->
        <!--  <li><a href="{{route('daily_nav')}}">Daily NAV</a></li>-->
        <!--  <li><a href="{{route('historical_nav_funds')}}">Historical NAV</a></li>-->
        <!--  <li><a href="{{route('category_returns')}}">Category Returns</a></li>-->
        <!--  <li><a href="{{route('dividend_details')}}">Dividend Details</a></li>-->
        <!--  <li><a class="active" href="{{route('mutual_fund_ranking')}}">Fund Ranking</a></li>-->
        <!--  <li><a href="{{route('mutual_fund_activity')}}">MF Activities</a></li>-->
        <!--  <li><a href="{{route('mutual_fund_holdings')}}">All Holdings</a></li>-->
        <!--  <li><a href="{{route('whats_in_and_whats_out')}}">What's In/What's Out</a></li>-->
        <!--  <li><a href="#">Annual Return</a></li>-->

        <!--</ul>-->
    <!--  </div>-->
    <!--</section>-->
    
    
    <section class="discription">
        <div class="container">
            
            <h1>
                Small Cap Mutual Funds – NAV, Returns & High-Growth Opportunities
            </h1><br>
                    
            <p>Looking to invest in the high growth potential of emerging companies? Small-cap mutual funds offer a way to invest in promising <b>small-cap stocks in India</b>, known for their agility and long-term growth opportunities. These funds focus on businesses that may be small today but have the potential to become tomorrow’s market leaders. Explore <b>small-cap mutual funds</b> and discover smart ways to grow your portfolio with exposure to <b>small-cap stocks</b>.</p>
        </div>
    </section>
    
    <section>
        <div class="container mt-5">
            <div class="filter-bg-sec">
            <form id="autoSubmitForm" action="{{ route('small_cap_selection_data') }}" method="post">
        @csrf
        <div class="row d-flex align-items-center">
            <div class="col-md-3">
                <label>Scheme Option</label>
                <div class="form-group">
                    <select class="form-control" id="scheme_option" name="scheme_option">
                        <option value="" >Select Scheme Option</option>
                        <option value="Growth" {{ session('scheme_option') == 'Growth' ? 'selected' : '' }}>Growth</option>
                        <option value="IDCW" {{ session('scheme_option') == 'IDCW' ? 'selected' : '' }}>IDCW</option>
                    </select>
                </div>
            </div>
        

            <div class="col-md-3">
                <label>Plan Type</label>
                <div class="form-group">
                    <select class="form-control" id="plan_type" name="plan_type">
                        <option value="">Select Plan Type</option>
                        <option value="Regular">Regular</option>
                        <option value="Direct">Direct</option>
                    </select>
                </div>
            </div>

            <div class="col-md-3">
                <div class="message-btn">
                    <button type="submit" class="theme-btn btn-three submit-btn" name="submit-form"><span>Submit</span></button>
                </div>
            </div>
        </div>
    </form>

            </div>
        </div>
    </section>

    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="table-outer">
                <table class="pricing-table">
                    <thead class="table-header">
                        <tr>
                            <th>Scheme Name</th>
                            <th>AMC Name</th>
                            <th>Category Name</th>
                            <th>NAV</th>
                            <th>1 Month Return %</th>
                            <th>3 Month Return %</th>
                            <th>6 Month Return %</th>
                            <th>1 Year Return %</th>
                            <th>3 Year Return %</th>
                            <th>5 Year Return %</th>
                        </tr>
                    </thead>
                    <tbody id="schemeData">
                        <tr id="loadingRow" style="display: none;">
                            <td colspan="10">
                                <div id="loader" class="loader"></div>
                            </td>
                        </tr>
                        <!--<tr>
                            <td colspan="10" class="text-center text-danger">No Data Available</td>
                        </tr>-->
                    </tbody>
                </table>
            </div>
            <div class="link-box centred">
                <ul class="pagination clearfix">
                    <li><button id="btn_prev"><i class="flaticon-left-arrow"></i></button></li>
                    <li><span id="page"><b>1</b></span></li>
                    <li><button id="btn_next"><i class="flaticon-right-arrow"></i></button></li>
                </ul>
            </div>
        </div>
    </section>


    <section class="equity-section py-4">
        <div class="container">
            <h2 class="equity-title text-center mb-4">What are small-cap funds? </h2>
        
            <p class="equity-text">
                Small-cap funds are mutual funds that invest mainly in shares of small-sized companies. These companies usually have lower market value and are ranked after the top 250 listed companies in India. They are still growing and have the potential to become much bigger in the future
                <br><br>
                Since these companies are still in their early stages, they can give higher returns if they grow well. But they also come with higher risks. These funds pick <b>small-cap stocks</b> India offers, aiming to benefit from their future growth. 
            </p>
        
            
            <h2 class="equity-title text-center mt-4">What are the advantages of small-cap funds?</h2><br>
            
            <p class="equity-text">
              Small-cap mutual funds can be a good option if you're looking to invest for the long term and can handle some ups and downs in the market. Here are some reasons why people choose them: 
            </p>
            
            <h3 class="equity-subtitle custom-bullet-heading mt-4">Big Growth Possibility</h3>
            <p>Small companies can grow fast. If you invest early, you might get high returns over time.</p>
    
            <h3 class="equity-subtitle custom-bullet-heading mt-4">Hidden Opportunities</h3>
            <p>Many small companies are not closely followed by market experts. This gives fund managers a chance to find good investment options that others may miss.</p>
    
            <h3 class="equity-subtitle custom-bullet-heading mt-4">Better Portfolio Mix</h3>
            <p>Adding small-cap funds can help balance your investments, especially if you already own large company stocks.</p>
    
            <h3 class="equity-subtitle custom-bullet-heading mt-4">Invest Early in Future Leaders</h3>
            <p>Some of today’s top companies were once small caps. Investing now could mean being part of their success story.</p>



            <h2 class="equity-title text-center mt-4">Things to be considered before investing in small-cap funds </h2><br>
            
            <p class="equity-text">
              Before putting your money into small-cap funds, it's important to understand the risks and decide if it fits your goals:
            </p>
        
            <p class="custom-bullet"><b>Higher Risk:</b> Prices of <b>small-cap stocks</b> can go up and down quickly. This makes them more risky than bigger companies.</p>
            <p class="custom-bullet"><b>Harder to Buy or Sell Quickly:</b> Some <b>small-cap stocks</b> have low trading activity. This means it might be tough to sell them during market drops.</p>
            <p class="custom-bullet"><b>Patience is Key:</b>These funds work best if you can stay invested for 5 to 10 years. Short-term results can be unpredictable.</p>
            <p class="custom-bullet"><b>Manager’s Skill Matters:</b> Since small caps are not well known, a smart and experienced fund manager can make a big difference in your returns.</p>
            <p class="custom-bullet"><b>Affected by Economy:</b> Small companies can feel the impact of economic slowdowns more than large companies.</p><br>

   
            <p class="equity-text">
              Small-cap mutual funds can be a great way to grow your money over time, especially if you're ready to stay invested for the long haul. By choosing the right fund and being aware of the risks, you can take advantage of the exciting potential that <b>small-cap stocks in India</b> offer. 
            </p>
        
   
            
          </div>
    </section>
    

    <section class="platform-style-two four-boxes">
        <div class="container">
            <div class="lower-box">
                <div class="row clearfix">
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/money.png')}}" alt="Money and Finance Icon">
                                <h4>DOWNLOAD MF FORMS</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/mutual-fund.png')}}" alt="Mutual Fund Investment Icon">
                                <h4>MF KRA FORM Individual </h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/funds.png')}}" alt="Mutual Funds Icon">
                                <h4>MF KRA FORM Non Individuals</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/donation.png')}}" alt="Donation and Charity Icon">
                                <h4>MF Tax Reckoner 2019-2020</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    <section class="faq-section">
	    <div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
            <div class="accordion" id="riskFaqs">

                <!-- Q1 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                            What are small-cap mutual funds?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                                Small-cap funds usually invest in companies with smaller market capitalisation that are in early stages of their growth. 
                            </p> 
                                <p class="custom-bullet">These funds usually target the companies that are below 250 listed companies on the Indian stock market</p>
                                <p class="custom-bullet"><b>Small-cap stocks</b> in India can offer high growth potential due to their ability to scale quickly. </p>
                                <p class="custom-bullet">Volatility is high, and so is the possibility of long-term wealth creation if chosen smartly.</p>
                                <p class="custom-bullet">Fund managers manage these funds to capture early opportunities in this growing business.</p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>, helps you to identify and invest in the right small-cap funds that align with your growth plans.  
                            </p>
                            
                        </div>
                    </div>
                </div>
    
                <!-- Q2 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsetwo" aria-expanded="false" aria-controls="collapseOne">
                           Are small-cap stocks in India a good investment for long-term wealth creation?
                        </button>
                    </h2>
                    <div id="collapsetwo" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Yes, <b>small-cap stocks in India</b> can be a strong option for long-term investors willing to face some risks for high rewards. 
                            </p> 
                                <p class="custom-bullet">These stocks often represent innovative, fast-growing companies with untapped market potential. </p>
                                <p class="custom-bullet">Over time, successful small-cap companies can become mid or large-caps, creating substantial returns. </p>
                                <p class="custom-bullet">Patience is key, as small caps may underperform in the short term but outperform over long periods. </p>
                                <p class="custom-bullet">Market cycles play a big role—small caps typically do well during bullish phases. </p>
                        
                            <p class="equity-text">
                               At <b>AUM Securities</b>, we guide clients in building long-term portfolios with quality small-cap mutual funds tailored to their risk profile. 
                            </p>
                            
                        </div>
                    </div>
                </div>
    
                <!-- Q3 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsethree" aria-expanded="false" aria-controls="collapseOne">
                            What are the key risks involved in investing in small-cap mutual funds in India?
                        </button>
                    </h2>
                    <div id="collapsethree" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                             While small-cap mutual funds can be rewarding, they also come with various risks that investors must understand
                            </p> 
                                <p class="custom-bullet">Higher volatility compared to large-cap or mid-cap funds. </p>
                                <p class="custom-bullet">Liquidity can be an issue—selling small-cap stocks may take longer during market downturns.</p>
                                <p class="custom-bullet">Company-specific risks are greater, as these businesses may lack strong financials or long-term track records. </p>
                                <p class="custom-bullet">Returns may fluctuate significantly over shorter periods, testing investor patience. </p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>, helps you manage these risks through professional advisory and regular monitoring of your small-cap investments. 
                            </p>
                            
                        </div>
                    </div>
                </div>
            
                <!-- Q4 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapseOne">
                            Who should consider investing in small-cap mutual funds?
                        </button>
                    </h2>
                    <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Small-cap mutual funds are ideal for investors looking to diversify their portfolio and seek aggressive long-term growth. 
                            </p> 
                                <p class="custom-bullet">Best suited for investors with a high-risk tolerance and a long investment horizon (5+ years).</p>
                                <p class="custom-bullet">Ideal for those already invested in large-cap and mid-cap funds and want to add a growth element.</p>
                                <p class="custom-bullet">Young investors or those with time on their side can particularly benefit. </p>
                                <p class="custom-bullet">It’s also suitable for SIP investors aiming to ride out market volatility over time. </p>
                        
                            <p class="equity-text">
                              With <b>AUM Securities</b> you can assess if small-cap funds fit your profile and get help in building a balanced investment strategy. 
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q5 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapseOne">
                           Are small-cap mutual funds suitable for SIP (Systematic Investment Plan)?
                        </button>
                    </h2>
                    <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Absolutely! SIPs are one of the most effective ways to invest in small-cap mutual funds over the long term. 
                            </p> 
                                <p class="custom-bullet">SIPs help average out the cost of investment by spreading purchases across market cycles. </p>
                                <p class="custom-bullet">They instil investment discipline, which is crucial given the volatility of small-cap stocks in India.</p>
                                <p class="custom-bullet">Investors benefit from rupee-cost averaging and compounding over time.</p>
                                <p class="custom-bullet">SIPs reduce the impact of short-term market fluctuations. <p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>offers personalised SIP setups in small-cap mutual funds, making long-term investing easier and more rewarding.
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q6 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapseOne">
                            Can I invest in small-cap stocks directly instead of through mutual funds?
                        </button>
                    </h2>
                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Yes, direct investment is possible, but it requires time, research, and a strong understanding of the stock market. 
                            </p> 
                                <p class="custom-bullet">Picking the right small-cap stocks in India can be challenging due to limited public data and higher risk. </p>
                                <p class="custom-bullet">Direct investing demands active monitoring and knowledge of company fundamentals.  </p>
                                <p class="custom-bullet">Mutual funds provide professional fund management and diversification to reduce risk. </p>
                                <p class="custom-bullet">New investors often benefit more from mutual funds than direct stock picking. </p>
                          
                            <p class="equity-text">
                              At <b>AUM Securities</b> we offer both options—direct equity trading and expert-guided mutual fund investments in small-cap segments.
                            </p>
                            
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

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    
    <script>
        $(document).ready(function () {
            var currentPage = 1;
        
            $('form').on('submit', function (e) {
                e.preventDefault();
                submitForm(1);
            });
        
            function submitForm(page) 
            {
                $('#loadingRow').show();
        
                $.ajax({
                    url: $('#autoSubmitForm').attr('action'),
                    type: 'POST',
                    data: $('#autoSubmitForm').serialize() + '&PageNo=' + page,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        $('#loadingRow').hide();
        
                        if(response && response.scheme && response.scheme.length > 0) 
                        {
                            displayData(response.scheme, page);
                        } 
                        else 
                        {
                            displayNoData();
                        }
                    },
                    error: function (xhr, status, error) {
                        // Hide the loader row in case of an error
                        $('#loadingRow').hide();
                        console.error('AJAX Request Failed:', error);
                    }
                });
            }
        
            function displayData(schemeData, page) 
            {
                const tbody = $('#schemeData');
                tbody.empty();
        
                schemeData.forEach(function (val) {
                    
                    const navValue = val.NAV ? parseFloat(val.NAV).toFixed(2) : 'N/A';
                    const oneMonthRet = val['1MONTHRET'] ? parseFloat(val['1MONTHRET']).toFixed(2) : 'N/A';
                    const threeMonthRet = val['3MONTHRET'] ? parseFloat(val['3MONTHRET']).toFixed(2) : 'N/A';
                    const sixMonthRet = val['6MONTHRET'] ? parseFloat(val['6MONTHRET']).toFixed(2) : 'N/A';
                    const oneYrRet = val['1YRRET'] ? parseFloat(val['1YRRET']).toFixed(2) : 'N/A';
                    const threeYearRet = val['3YEARRET'] ? parseFloat(val['3YEARRET']).toFixed(2) : 'N/A';
                    const fiveYearRet = val['5YEARRET'] ? parseFloat(val['5YEARRET']).toFixed(2) : 'N/A';
                    
                    const row = `<tr>
                        <td>
                            <a href="javascript:void(0);" onclick="submitSchemeForm('${val.SCHEMECODE}')">
                                ${val.SCHEME_NAME || 'N/A'}
                            </a>
                        </td>
                        <td>${val.AMC || 'N/A'}</td>
                        <td>${val.CATEGORY_NAME || 'N/A'}</td>
                        <td>${navValue}</td>
                        <td>${oneMonthRet}</td>
                        <td>${threeMonthRet}</td>
                        <td>${sixMonthRet}</td>
                        <td>${oneYrRet}</td>
                        <td>${threeYearRet}</td>
                        <td>${fiveYearRet}</td>
                    </tr>`;
                    tbody.append(row);
                });
        
                $('#btn_next').prop('disabled', false);
                $('#page').text(page);
            }
        
            function displayNoData() 
            {
                const tbody = $('#schemeData');
                tbody.empty();
                tbody.append('<tr><td colspan="10" class="text-center text-danger">No Data Available</td></tr>');
                $('#btn_next').prop('disabled', true);
            }
        
            $('#btn_prev').on('click', function () {
                if (currentPage > 1) {
                    currentPage--;
                    submitForm(currentPage);
                }
            });
        
            $('#btn_next').on('click', function () {
                currentPage++;
                submitForm(currentPage);
            });
        
            submitForm(1);
        });

    </script>
<script>
    function submitSchemeForm(schemeCode) {
        // Create a form element
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('scheme_profile_data') }}';

        // Add CSRF token input field
        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        // Add scheme code input field
        var schemeCodeInput = document.createElement('input');
        schemeCodeInput.type = 'hidden';
        schemeCodeInput.name = 'scheme';
        schemeCodeInput.value = schemeCode;
        form.appendChild(schemeCodeInput);

        // Append the form to the body and submit it
        document.body.appendChild(form);
        form.submit();
    }
</script>
@endsection