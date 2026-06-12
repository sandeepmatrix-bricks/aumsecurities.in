@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                    Mutual Fund Category Returns
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                    <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Mutual Funds </a></li>
                            <li><a>MF Updates </a></li>
                            <li><a>Mutual Fund Category Returns</a></li>
                        </ul>
                       
                    </div>
                </div>
            </div>
        </div>
    </section>
    
      <section class="discription">
        <div class="container">
            <p>Compare returns across different mutual fund categories. This section provides performance data for various fund categories, helping you identify top-performing funds and diversify your investment portfolio effectively. </p>
        </div>
    </section>
    
    <section class="intervalmenus">
      <div class="container">
        <ul>
          <li><a  href="{{route('fund_industry_profile')}}">Fund Profile</a></li>
          <li><a  href="{{route('scheme_profile')}}">Scheme Profile</a></li>
          <li><a href="{{route('daily_nav')}}">Daily NAV</a></li>
          <li><a href="{{route('historical_nav_funds')}}"> Historical NAV</a></li>
          <li><a class="active"  href="{{route('category_returns')}}"> Category Returns</a></li>
          <li><a href="{{route('dividend_details')}}"> Dividend Details</a></li>
          <li><a href="{{route('mutual_fund_ranking')}}">  Fund Ranking</a></li>
          <li><a href="{{route('mutual_fund_activity')}}">  MF Activities</a></li>
          <li><a href="{{route('mutual_fund_holdings')}}">  All Holdings</a></li>
          <li><a href="{{route('whats_in_and_whats_out')}}">   What's In/What's Out</a></li>
          <li><a href="#">   Annual Return</a></li>

        </ul>
      </div>
    </section>

    <section class="filter-sec">
        <div class="container">
            <div class="filter-bg-sec">
                <form id="autoSubmitForm" action="{{route('category_returns_data')}}" method="post">
                    @csrf
                    <div class="row d-flex align-items-center">
                        
                        <div class="col-md-3">
                            <label>Asset Type</label>
                            <div class="form-group">
                            <select class="form-control" id="asset_type" name="asset_type">
                            <option value="Commodity" {{ session('asset_type', 'Equity') == 'Commodity' ? 'selected' : '' }}>Commodity</option>
                        <option value="Debt" {{ session('asset_type', 'Equity') == 'Debt' ? 'selected' : '' }}>Debt</option>
                        <option value="Equity" {{ session('asset_type', 'Equity') == 'Equity' ? 'selected' : '' }}>Equity</option>
                        <option value="Hybrid" {{ session('asset_type', 'Equity') == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                            </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label>Options</label>
                            <div class="form-group">
                            <select class="form-control" id="option" name="option">
                            <option value="1" {{ session('options') == '1' ? 'selected' : '' }}>Growth</option>
                            <option value="2" {{ session('options') == '2' ? 'selected' : '' }}>Dividend</option>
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
                            <th>
                            Category
                            </th>
                            <th>
                            Last Week(%)
                            </th>
                            <th>
                            Last 1 Month(%)
                            </th>
                            <th>
                            Last 3 Months(%)
                            </th>
                            <th>
                            1 Year(%)
                            </th>
                            <th>
                            3 Year(%)
                            </th>
                        </tr>
                    </thead>
                    <tbody id="schemeData">
            <tr>
                <td colspan="7">No data available</td>
            </tr>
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

    <section class="platform-style-two four-boxes">
        <div class="container">
            <div class="lower-box">
                <div class="row clearfix">
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/money.png')}}" alt="">
                                <h4>DOWNLOAD MF FORMS</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/mutual-fund.png')}}" alt="">
                                <h4>MF KRA FORM Individual </h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/funds.png')}}" alt="">
                                <h4>MF KRA FORM Non Individuals</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/donation.png')}}" alt="">
                                <h4>MF Tax Reckoner 2019-2020</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>

$(document).ready(function() {
    var $form = $('#autoSubmitForm');

    // Check if the form fields are empty on page load
    var asset_type = $form.find('#asset_type').val('Equity');
    var fund = $form.find('#option').val('1');
    var isFormNorEmpty = startDate.length === "Equity" && endDate.length === "1";

    if (isFormNorEmpty) {
    // If the form fields are empty, automatically submit the form
    fetchData($form.serialize());
    } 
    });



    $(document).ready(function () {
        var currentPage = 1; // Variable to keep track of the current page

        // Function to handle form submission
        $('form').on('submit', function (e) {
            e.preventDefault();
            submitForm(1); // Submit form and load page 1 data

        });

        function submitForm(page) {
        $.ajax({
            url: $('#autoSubmitForm').attr('action'),
            type: 'POST',
            data: $('#autoSubmitForm').serialize() + '&PageNo=' + page,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if (response && response.scheme && response.scheme.length > 0) {
                    displayData(response.scheme, page);
                } else {
                    displayNoData();
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Request Failed:', error);
            }
        });
    }

    function displayData(schemeData, page) {
        const tbody = $('#schemeData');
        tbody.empty(); // Clear existing table data
        let rowCount = 0; // Initialize row count

        schemeData.forEach(function (val) {
            const row = `<tr>

        <td><a href="#" onclick="submitSchemeForm('${val.CLASSCODE}')">${val.TypeName || 'N/A'}</a></td>
        <td>${val['1WEEKRET'] || 'N/A'}</td>
        <td>${val['1MONTHRET'] || 'N/A'}</td>
        <td>${val['3MONTHRET'] || 'N/A'}</td>
        <td>${val['1YEARRET'] || 'N/A'}</td>
        <td>${val['3YEARRET'] || 'N/A'}</td>
            </tr>`;
            tbody.append(row);
            rowCount++; // Increment row count

        });

    
        $('#btn_next').prop('disabled', false);
        $('#page').text(page); // Update page number without total page count
    }

    function displayNoData() {
        const tbody = $('#schemeData');
        tbody.empty(); // Clear existing table data
        tbody.append('<tr><td colspan="3">No data available</td></tr>');
        $('#btn_next').prop('disabled', true);
    }

    function displayError(errorMessage) {
        const tbody = $('#schemeData');
        tbody.empty(); // Clear existing table data
        tbody.append(`<tr><td colspan="3">${errorMessage}</td></tr>`);
        $('#btn_next').prop('disabled', true);
    }

    // Event handlers for pagination
    $('#btn_prev').on('click', function () {
        var currentPage = parseInt($('#page').text());
        if (currentPage > 1) {
            submitForm(currentPage - 1);
        }
    });

    $('#btn_next').on('click', function () {
        var currentPage = parseInt($('#page').text());
        submitForm(currentPage + 1);
    });

    // Initially submit the form to load data for the first page
    submitForm(1);
});

    </script>

<script>
function submitSchemeForm(schemeCode) {
    var form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("category_data", ["category_code" => ""]) }}/' + schemeCode;
    form.style.display = 'none';

    var csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    form.appendChild(csrfToken);

    document.body.appendChild(form);
    form.submit();
}
</script>

@endsection