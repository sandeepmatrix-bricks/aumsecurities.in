@extends('layouts.app')
@section('title', 'Multi-Asset Allocation Mutual Funds (Equity, Debt, Gold) - AUM Securities')

@section('meta_description', 'Balance risk and reward with AUM Securities’ multi-asset allocation funds — invest in equity, debt & commodities for strategic diversification and long-term growth.')

@section('meta')
    <meta name="description" content="Balance risk and reward with AUM Securities’ multi-asset allocation funds — invest in equity, debt & commodities for strategic diversification and long-term growth.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Multi Asset Allocation
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a href="{{ route('mutual_funds') }}">Mutual Funds </a></li>
                            <li><a href="{{ route('wealth_builder_fund') }}">Wealth Builder Funds</a></li>
                            <li><a href="{{ route('hybrid_funds') }}">Hybrid Funds</a></li>
                            <li><a>Multi Asset Allocation</a></li>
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
                Multi Asset Allocation Funds – NAV, Strategy & Diversification
            </h1><br>
                    
            <p>Mutual fund <b>Asset allocation</b> plays a key role in shaping a fund’s performance and risk profile. It refers to how a fund distributes investments across assets like equities, debt and cash. The correct <b>asset allocation</b> helps to balance growth and stability. Explore the funds below to see how various allocation strategies can fit your investment aims.</p>
        </div>
    </section>
    
    
    <section>
        <div class="container mt-5">
            <div class="filter-bg-sec">
            <form id="autoSubmitForm" action="{{ route('multi_asset_allocation_selection_data') }}" method="post">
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
            <h2 class="equity-title text-center mb-4">What is multi-asset allocation?</h2>
        
            <p class="equity-text">
                Multi-asset allocation is a way of investing that spreads your money across different types of assets like stocks (equity), bonds (debt), and sometimes even gold or other commodities. Instead of putting all your eggs in one basket, this approach helps balance potential returns with manageable risk. 
                <br><br>
                The idea is simple: different assets perform well at different times. So, by combining them in one mutual fund, you get a mix that can help you ride out market ups and downs while working steadily toward your financial goals. 
            </p>
        
            
            <h2 class="equity-title text-center mt-4"> How does it work?</h2><br>
            
            <p class="equity-text">
                Multi-asset allocation funds invest in a mix of asset classes — typically equity, debt, and gold. The fund manager actively decides how much to invest in each one, depending on how the markets are doing and what the outlook is. 
                <br><br>
                For example, if the stock market looks strong, the fund might hold more equity. If things seem uncertain, the focus might shift more toward bonds or gold. This smart shifting of assets is known as <b>asset allocation</b>, and it's one of the key reasons investors choose these funds. 
            </p>
        

            <h2 class="equity-title text-center mt-4">Here’s how they typically work:</h2><br>
            

            <p class="custom-bullet"><b>Diversification:</b> Your investment is spread across different types of assets to reduce risk.</p>
            <p class="custom-bullet"><b>Dynamic Adjustments:</b> Fund managers regularly review and adjust the mix based on market trends.</p>
            <p class="custom-bullet"><b>Goal-Orientated Strategy:</b>Whether it’s growth, stability, or income, the allocation is tuned to meet long-term objective.</p>
            <p class="custom-bullet"><b>Built-in Balance:</b> The fund maintains a balance between high-risk and stable assets, so you don’t have to do it yourself.</p><br>

   
            <h2 class="equity-title text-center mt-4"> Features of Multi-Asset Allocation Funds</h2><br>
            
            <p class="equity-text">
                These funds are designed to give you the best of all worlds — growth potential from equities, steady income from debt, and protection from inflation through assets like gold. Whether you're new to investing or looking to diversify your portfolio, they can be a practical choice.  
            </p>
        
        
        
            <h2 class="equity-title text-center mt-4">Key features include:</h2><br>
            

                <h3 class="equity-subtitle custom-bullet-heading mt-4">A Balanced Portfolio</h3>
                <p>
                  Combines equity, debt, and sometimes gold to manage risk while aiming for consistent returns.
                </p>
                
                <h3 class="equity-subtitle custom-bullet-heading mt-4">Lower Volatility</h3>
                <p>
                  Because the fund spreads investments across multiple asset classes, it helps cushion the impact of market swings.
                </p>
                
                <h3 class="equity-subtitle custom-bullet-heading mt-4">Actively Managed</h3>
                <p>
                  Expert fund managers handle the allocation and rebalancing, so you don’t need to track markets daily.
                </p>
                
                <h3 class="equity-subtitle custom-bullet-heading mt-4">Flexible and Accessible</h3>
                <p>
                  You can invest small amounts and redeem your money when needed, just like any mutual fund.
                </p>
                
                <h3 class="equity-subtitle custom-bullet-heading mt-4">Protection Against Inflation</h3>
                <p>
                  Gold and other non-equity assets can help safeguard your money’s value over time.
                </p>

   
            <p class="equity-text mt-5">
                If you're looking for a simple way to invest wisely without taking on too much risk, multi-asset allocation funds are worth considering. With the right mix of investments and expert management, they help you grow your money steadily, with peace of mind.   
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
                            What is multi‑asset allocation in mutual funds, and how is it different from a regular fund? 
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                                <b>Multi-asset allocation</b> mutual funds invest across various asset slots, offering a built-in diversification strategy that sets them apart from single-asset or traditional mutual funds. 
                            </p> 
                                <p class="custom-bullet">These funds mix equity, debt, and sometimes commodities like gold within a single portfolio. </p>
                                <p class="custom-bullet">The allocation between asset classes is actively managed to suit market conditions. </p>
                                <p class="custom-bullet">Regular funds typically focus on one asset class—like equity or debt—exposing investors to higher concentration risk. </p>
                                <p class="custom-bullet">Multi-asset funds aim to balance risk and return by spreading investments across sectors.</p>
                        
                            <p class="equity-text">
                              At <b>AUM Securities</b>, we guide you through investing in <b>multi-asset allocation</b> funds to help you diversify intelligently and manage risk effectively. 
                            </p>
                            
                        </div>
                    </div>
                </div>
    
                <!-- Q2 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsetwo" aria-expanded="false" aria-controls="collapseOne">
                           Why should I consider an asset allocation strategy instead of putting all my money into equities or debt?  
                        </button>
                    </h2>
                    <div id="collapsetwo" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              An asset allocation strategy helps to balance potential returns with manageable risk, unlike investing completely in one asset class like equity or debt.  
                            </p> 
                                <p class="custom-bullet">Equity markets can be volatile; allocation helps cushion downturns.  </p>
                                <p class="custom-bullet">Debt alone might offer stability but limits long-term growth in financial plans.  </p>
                                <p class="custom-bullet">Asset allocation provides a smoother investment experience through diversification.  </p>
                                <p class="custom-bullet">It aligns with your financial goals, time horizon, and risk appetite.  </p>
                        
                            <p class="equity-text">
                               With <b>AUM Securities</b>, we personalise an asset allocation approach to match your needs, offering professional guidance to make well-balanced investment decisions. 
                            </p>
                            
                        </div>
                    </div>
                </div>
    
                <!-- Q3 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsethree" aria-expanded="false" aria-controls="collapseOne">
                            What are the benefits and risks of investing through a multi‑asset allocation fund?
                        </button>
                    </h2>
                    <div id="collapsethree" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                             Multi-asset funds offer the advantage of diversification, but like any investment, they also carry certain risks.
                            </p> 
                                <h5 class="equity-subtitle mt-4">Benefits:</h5><br>
                            
                                <p class="custom-bullet">Smoother returns through diversified exposure to equity, debt, and commodities. </p>
                                <p class="custom-bullet">Reduced impact of volatility in any one asset class. </p>
                                <p class="custom-bullet">Professionally managed rebalancing as markets change. </p>
                                
                                
                                <h5 class="equity-subtitle mt-4">Risks:</h5><br>
                            
                                <p class="custom-bullet">Market risk remains present in all underlying asset classes. </p>
                                <p class="custom-bullet">Allocation may not always outperform pure equity during bull runs. </p>
                                <p class="custom-bullet">Costs may be slightly higher due to active management. </p>
                      
                        
                            <p class="equity-text">
                              At <b>AUM Securities</b>, we help you weigh the benefits and risks of multi-asset allocation funds to ensure they align with your financial strategies. 
                            </p>
                            
                        </div>
                    </div>
                </div>
            
                <!-- Q4 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapseOne">
                            Can I choose my own asset allocation profile (conservative, moderate, aggressive)?
                        </button>
                    </h2>
                    <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Yes, your investment strategy can be customised based on your personal risk tolerance and long-term objectives. 
                            </p> 
                                <p class="custom-bullet">Conservative profiles prioritise capital preservation with higher debt exposure. </p>
                                <p class="custom-bullet">Moderate profiles strike a balance between growth and stability. </p>
                                <p class="custom-bullet">Aggressive profiles focus more on equities for long-term wealth creation.  </p>
                                <p class="custom-bullet">Your profile can be adjusted over time as your financial goals evolve.  </p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>offers personalised advisory to help you select the asset allocation profile that best suits your investment journey.  
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q5 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapseOne">
                           How do I start with your multi‑asset allocation service?
                        </button>
                    </h2>
                    <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Getting started with our multi-asset allocation service is a simple and guided process designed around your needs.
                            </p> 
                                <p class="custom-bullet">Begin with a risk assessment and goal planning session with our advisors. </p>
                                <p class="custom-bullet">We help select a fund or portfolio mix based on your investment profile</p>
                                <p class="custom-bullet">Paperless onboarding makes starting quick and hassle-free. </p>
                                <p class="custom-bullet">Continuous monitoring and rebalancing ensure your portfolio stays on track.  <p>
                        
                            <p class="equity-text">
                             With <b>AUM Securities</b>you gain access to expert guidance and a range of asset allocation mutual funds designed to build a perfect portfolio. 
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q6 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapseOne">
                            Is a multi-asset allocation fund suitable for long-term wealth building? 
                        </button>
                    </h2>
                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Yes, multi-asset allocation funds are well-suited for investors seeking consistent, long-term capital appreciation with managed risk.  
                            </p> 
                                <p class="custom-bullet">They offer exposure to growth (via equity), stability (via debt), and protection (via gold or other assets). </p>
                                <p class="custom-bullet">Active rebalancing helps adjust to market shifts over time. </p>
                                <p class="custom-bullet">Suitable for goal-based investing such as retirement, education, or wealth creation. </p>
                                <p class="custom-bullet">Helps prevent overexposure to a single asset, which can derail long-term returns. </p>
                          
                            <p class="equity-text">
                              At <b>AUM Securities</b> we help you invest in multi-asset allocation funds that align with your long-term financial aspirations and market outlook.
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