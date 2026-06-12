@extends('layouts.app')

@section('title', 'Large Cap Funds India & Blue Chip Stocks - AUM Securities')

@section('meta_description', 'Explore top large cap funds and invest in India’s leading blue chip stocks for stable, long-term growth. AUM Securities helps you build a dependable, high-quality investment portfolio.')

@section('meta')
    <meta name="description" content="Explore top large cap funds and invest in India’s leading blue chip stocks for stable, long-term growth. AUM Securities helps you build a dependable, high-quality investment portfolio.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Large-Cap Funds
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                    <ul>
                    <li><a href="{{ route('/') }}">Home</a></li>
                    <li><a href="{{ route('mutual_funds') }}">Mutual Funds </a></li>
                    <li><a>Large-Cap Funds</a></li>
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
                Large Cap Mutual Funds – NAV, Returns & Performance
            </h1><br>
                    
            <p>Looking to invest in India’s most trusted and stable companies? Large-cap mutual funds offer exposure to industry-leading businesses and top <b>blue-chip stocks</b> in India, making them a smart choice for long-term wealth creation. </p>
        </div>
    </section>
    
    
    <section>
        <div class="container mt-5">
            <div class="filter-bg-sec">
            <form id="autoSubmitForm" action="{{ route('large_cap_selection_data') }}" method="post">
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
            <h2 class="equity-title text-center mb-4">What are large-cap funds?</h2>
        
            <p class="equity-text">
              Large-cap mutual funds allocate at least 80% of their assets to <b>large-cap stocks,</b> which are shares of leading companies known for consistent performance and strong fundamentals. These are often referred to as <b>blue-chip stocks</b> in India and include industry giants across sectors like banking, IT, FMCG, and energy. 
            </p>
        
            
            <h2 class="equity-title text-center mt-4">Benefits of Large-cap mutual funds</h2><br>
        
            <p class="custom-bullet"><b>Stability:</b> Backed by established companies with a proven track record.</p>
            <p class="custom-bullet"><b>Lower Risk:</b> Less prone to market fluctuations than smaller-cap funds.</p>
            <p class="custom-bullet"><b>Consistent Returns:</b> Aimed at delivering steady long-term capital growth.</p>
            <p class="custom-bullet"><b>Liquidity:</b> Easier to buy and sell due to high trading volumes of underlying stocks.</p>
            <p class="custom-bullet"><b>Ideal for SIPs:</b> Great for <b>Systematic Investment Plan (SIP)</b> investors looking for long-term, risk-moderate options in <b>large-cap stocks.</b></p><br>
    
            <p class="equity-text">
              If you want to balance growth with stability, large-cap mutual funds are just the right choice for you. 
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
                            What are “large‑cap” mutual funds?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                                Large-cap mutual funds primarily invest in top-performing, financially stable companies known for their consistent track record in the Indian stock market.
                            </p> 
                                <p class="custom-bullet">These funds focus on companies ranked in the top 100 by market capitalisation, making them highly liquid and well-established.</p>
                                <p class="custom-bullet">They offer relatively lower volatility compared to mid and small-cap funds.</p>
                                <p class="custom-bullet">The underlying assets typically include <b>blue-chip stocks from India</b> that have been relied on for decades. </p>
                                <p class="custom-bullet">They are suitable for long-term wealth building with a moderate risk appetite. </p>
                        
                            <p class="equity-text">
                              At <b>AUM Securities</b>, we guide investors in choosing the right large-cap mutual funds that align with their financial goals and market outlook.  
                            </p>
                            
                        </div>
                    </div>
                </div>
    
                <!-- Q2 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsetwo" aria-expanded="false" aria-controls="collapseOne">
                            What qualifies a stock as a blue‑chip stock?
                        </button>
                    </h2>
                    <div id="collapsetwo" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              A <b>blue-chip stock in India</b> represents a well-established, financially sound company with a long history of dependable performance. 
                            </p> 
                                <p class="custom-bullet">These companies are industry leaders with a proven track record of profitability and stability. </p>
                                <p class="custom-bullet">They usually have large market capitalisation and are often listed in benchmark indices like the Nifty 50 or Sensex. </p>
                                <p class="custom-bullet"><b>Blue-chip stocks India</b> investors’ trust typically pays regular dividends and has strong corporate governance. </p>
                                <p class="custom-bullet">Their consistent performance makes them a cornerstone in conservative and diversified portfolios. </p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>, offers insights and access to mutual funds that invest in India’s most reputed blue-chip stocks. 
                            </p>
                            
                        </div>
                    </div>
                </div>
    
                <!-- Q3 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsethree" aria-expanded="false" aria-controls="collapseOne">
                            What kind of returns can I expect from large‑cap mutual funds, and over what time horizon? 
                        </button>
                    </h2>
                    <div id="collapsethree" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Large-cap mutual funds usually provide steady returns over the long term, driven by investments in top-tier companies  
                            </p> 
                                <p class="custom-bullet">Historically, these funds have delivered average annual returns between 10% and 14% over a 5–7-year period. </p>
                                <p class="custom-bullet">The performance may vary with market cycles but tends to be less volatile than smaller-cap categories. </p>
                                <p class="custom-bullet">The longer the holding period, the more you benefit from compounding and market stability. </p>
                                <p class="custom-bullet">They are ideal for long-term goals such as retirement, education, or wealth preservation. </p>
                        
                            <p class="equity-text">
                              With <b>AUM Securities</b>, investors receive expert support in tracking, analysing, and investing in large-cap mutual funds for optimal long-term returns. 
                            </p>
                            
                        </div>
                    </div>
                </div>
            
                <!-- Q4 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapseOne">
                            Why should I invest in large-cap funds instead of small or mid-cap funds?  
                        </button>
                    </h2>
                    <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Large-cap funds offer stability and predictability, making them a solid foundation for most investment portfolios.
                            </p> 
                                <p class="custom-bullet">These funds invest in established companies with strong fundamentals and predictable earnings. </p>
                                <p class="custom-bullet"><b>Large-cap stocks</b> are typically more resilient during market downturns than small or mid-cap counterparts. </p>
                                <p class="custom-bullet">They provide a balanced risk-return profile, making them suitable for moderate-risk investors.</p>
                                <p class="custom-bullet">Liquidity is higher in <b>large-cap stocks</b>, ensuring easier entry and exit in volatile markets.  </p>
                        
                            <p class="equity-text">
                              At <b>AUM Securities</b>we recommend large-cap mutual funds to clients seeking consistent growth with lower volatility.
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q5 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapseOne">
                            What are the risks involved in investing in large‑cap mutual funds?
                        </button>
                    </h2>
                    <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              While large-cap mutual funds are considered less risky than others, they are not entirely free from market-related risks.
                            </p> 
                                <p class="custom-bullet">Market volatility can still affect returns, especially in the short term. </p>
                                <p class="custom-bullet">Over-dependence on a few top-performing stocks may affect diversification.</p>
                                <p class="custom-bullet">Macroeconomic factors such as inflation, interest rates, or policy changes can influence fund performance. </p>
                                <p class="custom-bullet">During strong bull markets, large-cap funds may underperform more aggressive small or mid-cap funds. <p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>helps investors understand and manage these risks while creating a stable investment strategy in large-cap mutual funds.
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q6 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapseOne">
                            Are large‑cap funds suitable for conservative investors? 
                        </button>
                    </h2>
                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Yes, large-cap mutual funds are ideal for conservative investors seeking stable and reliable returns.
                            </p> 
                                <p class="custom-bullet">Risk is comparatively lower due to the financial strength and credibility of large-cap companies. </p>
                                <p class="custom-bullet">They help preserve capital while providing better returns than traditional savings instruments. </p>
                                <p class="custom-bullet">Regular dividends and lower volatility make them attractive for cautious investors. </p>
                          
                            <p class="equity-text">
                              At <b>AUM Securities</b> we specialise in curating large-cap mutual fund portfolios tailored to conservative investment preferences.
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