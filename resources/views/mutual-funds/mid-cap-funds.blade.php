@extends('layouts.app')
@section('title', 'Mid Cap Funds India | Invest in Top Mid Cap Stocks – AUM Securities')

@section('meta_description', 'Find the best mid cap stocks and mid cap mutual funds in India. Compare performance, analyze trends, and build a growth-focused portfolio with AUM Securities.')

@section('meta')
    <meta name="description" content="Find the best mid cap stocks and mid cap mutual funds in India. Compare performance, analyze trends, and build a growth-focused portfolio with AUM Securities.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Mid-Cap Funds
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a href="{{ route('mutual_funds') }}">Mutual Funds </a></li>
                            <li><a>Mid-Cap Funds</a></li>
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
                Mid Cap Mutual Funds – NAV, Returns & Growth Insights
            </h1><br>
                    
            <p>Mid-cap mutual funds focus on investing in <b>mid-cap stocks in India,</b> offering a balanced mix of growth and risk. These funds tap into the potential of mid-sized companies that often deliver higher returns than large caps. Explore the top mid-cap mutual funds below to find the best options for your portfolio.</p>
        </div>
    </section>
    
    
    <section>
        <div class="container  mt-5">
            <div class="filter-bg-sec">
            <form id="autoSubmitForm" action="{{ route('mid_cap_selection_data') }}" method="post">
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
            <h2 class="equity-title text-center mb-4">What is mid-cap mutual funds?</h2>
        
            <p class="equity-text">
              Mid-cap mutual funds invest in companies that are not too big and not too small — they fall in the middle. These companies are called <b>mid-cap stocks.</b> In India, these are businesses ranked between 101st and 250th by their size in the stock market. 
                <br><br>
                These companies are usually in their growth phase. They are more stable than small companies but can grow faster than large ones. Mid-cap funds pick a mix of these stocks and build a portfolio for investors. 
            </p>
        
            
            <h2 class="equity-title text-center mt-4">What are the advantages of mid-cap funds?</h2><br>
            
            <p class="equity-text">
              Mid-cap funds offer a good mix of growth and risk. Here’s why many people consider them:
            </p>
        
            <p class="custom-bullet"><b>Growth Potential:</b> These companies are growing fast and can give good returns in the long run.</p>
            <p class="custom-bullet"><b>Balanced Risk:</b> They are less risky than small-cap stocks and offer more growth than large-cap stocks.</p>
            <p class="custom-bullet"><b>Diversification:</b>The fund spreads your money across different sectors and companies.</p>
            <p class="custom-bullet"><b>Managed by Experts:</b> Professional fund managers choose and manage the stocks for you.</p>
            <p class="custom-bullet"><b>Chance to Invest in Future Leaders:</b> Many of today’s big companies started as mid-caps. </p><br>



            <h2 class="equity-title text-center mt-4">Who can invest in mid-cap funds?</h2><br>
            
            <p class="equity-text">
              They work best for people who:
            </p>
        
            <p class="custom-bullet">Can stay invested for at least <b>5 years.</b></p>
            <p class="custom-bullet">Are okay with short-term ups and downs. </p>
            <p class="custom-bullet">Want to grow their money faster than what large-cap funds usually offer.</p>
            <p class="custom-bullet">Want to grow their money faster than what large-cap funds usually offer.</p>
            <p class="custom-bullet">Are interested in the rising potential of <b>mid-cap stocks India</b> has to offer. </p><br>
   
   
            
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
                            What exactly is a “mid cap” stock, and how is it different from large cap or small cap?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                                At AUM Securities, we help investors understand and navigate <b>mid-cap stocks</b> in India, which offer a unique balance of growth and stability. 
                            </p> 
                                <p class="custom-bullet"><b>Mid-cap stocks</b> are typically companies ranked 101–250 by market capitalisation on the stock exchange</p>
                                <p class="custom-bullet">They fall between <b>large caps</b> (top 100 companies) and <b>small caps</b> (ranked 251 onwards). </p>
                                <p class="custom-bullet">Mid-caps tend to offer higher growth potential than large caps, though with slightly more risk.</p>
                                <p class="custom-bullet">They are often companies in the expansion stage, scaling operations and increasing market share.</p>
                        
                            <p class="equity-text">
                              With <b>AUM Securities</b>, you can invest in carefully selected mid-cap opportunities suited to your financial goals.  
                            </p>
                            
                        </div>
                    </div>
                </div>
    
                <!-- Q2 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsetwo" aria-expanded="false" aria-controls="collapseOne">
                           Why should an investor consider mid‑cap mutual funds in India? 
                        </button>
                    </h2>
                    <div id="collapsetwo" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Mid-cap mutual funds offer a smart entry point for investors seeking growth with moderate risk, and AUM Securities simplifies this journey for you. 
                            </p> 
                                <p class="custom-bullet">These funds invest primarily in mid-cap stocks that have strong fundamentals and growth momentum. </p>
                                <p class="custom-bullet">They provide diversification while tapping into India’s expanding midsize companies. </p>
                                <p class="custom-bullet">Mid-caps often outperform large caps in bullish markets and economic recovery phases. </p>
                                <p class="custom-bullet">Suitable for long-term investors with a moderate risk appetite. </p>
                        
                            <p class="equity-text">
                                With expert advisory from AUM Securities, you gain access to top-performing mid-cap mutual funds tailored to your portfolio.
                            </p>
                            
                        </div>
                    </div>
                </div>
    
                <!-- Q3 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsethree" aria-expanded="false" aria-controls="collapseOne">
                            Are mid‑cap mutual funds taxed differently than other equity funds in India? 
                        </button>
                    </h2>
                    <div id="collapsethree" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                             At AUM Securities, we ensure our clients understand the tax implications of all mutual fund investments, including those in <b>mid-cap stocks in India.</b> 
                            </p> 
                                <p class="custom-bullet">Mid-cap mutual funds are taxed under equity mutual fund rules. </p>
                                <p class="custom-bullet">Short-Term Capital Gains (STCG) are taxed at 15% if redeemed within one year. </p>
                                <p class="custom-bullet">Long-Term Capital Gains (LTCG) are taxed at 10% for gains exceeding ₹1 lakh per year. </p>
                                <p class="custom-bullet">There are no indexation benefits applicable for equity fund taxation. </p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>, provides end-to-end support to help you manage your tax-efficient investment strategy. 
                            </p>
                            
                        </div>
                    </div>
                </div>
            
                <!-- Q4 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapseOne">
                            How frequently should I review or rebalance my mid‑cap portfolio?
                        </button>
                    </h2>
                    <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              At AUM Securities, we recommend a disciplined approach to managing your mid-cap investments for consistent long-term performance. 
                            </p> 
                                <p class="custom-bullet">Review your portfolio at least once every 6–12 months or after major market events.</p>
                                <p class="custom-bullet">Rebalancing helps maintain your desired asset allocation and risk level. </p>
                                <p class="custom-bullet">Mid-cap stocks can be more volatile, so periodic checks help avoid overexposure. </p>
                                <p class="custom-bullet">Professional guidance ensures decisions are made based on strategy, not emotions. </p>
                        
                            <p class="equity-text">
                              With <b>AUM Securities</b>advisory services, you stay on track with timely portfolio reviews and rebalancing insights. 
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q5 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapseOne">
                           What is the role of expense ratio in mid‑cap mutual fund returns? 
                        </button>
                    </h2>
                    <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Understanding the expense ratio is essential to maximising your mid-cap mutual fund returns — and AUM Securities helps you choose funds wisely. 
                            </p> 
                                <p class="custom-bullet">The expense ratio is the annual fee charged by the fund house, expressed as a percentage of assets. </p>
                                <p class="custom-bullet">Over-dependence on a few top-performing stocks may affect diversification.A lower expense ratio means more of your investment stays invested and working for you. </p>
                                <p class="custom-bullet">High costs can eat into your long-term returns, especially for actively managed mid-cap funds.</p>
                                <p class="custom-bullet">Always compare expense ratios while evaluating fund performance. <p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>helps you identify mid-cap funds with a strong track record and cost efficiency.
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q6 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapseOne">
                            What is the minimum amount or SIP required to invest in mid‑cap funds? 
                        </button>
                    </h2>
                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              At AUM Securities, we make investing in mid-cap mutual funds accessible and flexible for all kinds of investors. 
                            </p> 
                                <p class="custom-bullet">Most mid-cap funds in India allow Systematic Investment Plans (SIPs) starting at just ₹500 per month. </p>
                                <p class="custom-bullet">Lump sum investments usually start from ₹1,000 to ₹5,000, depending on the fund house.  </p>
                                <p class="custom-bullet">SIPs help in rupee cost averaging and instil investment discipline. </p>
                                <p class="custom-bullet">You can start small and gradually increase your contribution over time. </p>
                          
                            <p class="equity-text">
                              With <b>AUM Securities</b> you can begin your mid-cap investment journey with affordable SIPs and expert guidance every step of the way.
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