@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                    Mutual Fund Activity
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                    <ul>
                    <li><a href="{{ route('/') }}">Home</a></li>
                    <li><a>Mutual Funds </a></li>
                    <li><a>MF Updates </a></li>
                    <li><a>Mutual Fund Activity</a></li>
                    </ul>

                    </div>
                </div>
            </div>
        </div>
    </section>
    
      <section class="discription">
        <div class="container">
            <p>Track recent activities and updates in the mutual fund market. This section covers new fund launches, mergers, scheme changes, and other significant events, keeping you informed about market developments. </p>
        </div>
    </section>

    <section class="intervalmenus">
      <div class="container">
        <ul>
          <li><a  href="{{route('fund_industry_profile')}}">Fund Profile</a></li>
          <li><a  href="{{route('scheme_profile')}}">Scheme Profile</a></li>
          <li><a href="{{route('daily_nav')}}">Daily NAV</a></li>
          <li><a href="{{route('historical_nav_funds')}}"> Historical NAV</a></li>
          <li><a  href="{{route('category_returns')}}"> Category Returns</a></li>
          <li><a   href="{{route('dividend_details')}}"> Dividend Details</a></li>
          <li><a  href="{{route('mutual_fund_ranking')}}">  Fund Ranking</a></li>
          <li><a class="active" href="{{route('mutual_fund_activity')}}">  MF Activities</a></li>
          <li><a href="{{route('mutual_fund_holdings')}}">  All Holdings</a></li>
          <li><a href="{{route('whats_in_and_whats_out')}}">   What's In/What's Out</a></li>
          <li><a href="#">   Annual Return</a></li>

        </ul>
      </div>
    </section>
    <section class="filter-sec">
        <div class="container">
            <div class="filter-bg-sec">

           
            <form id="autoSubmitForm" action="{{ route('mutual_fund_activity_data') }}" method="post">
        @csrf
        <div class="row d-flex align-items-center">
            <div class="col-md-3">
                <label>Period From</label>
                <div class="form-group">
                    <input type="date" class="form-control" value="{{ old('start_date') }}" id="start_date" name="start_date">
                </div>
            </div>
            <div class="col-md-3">
                <label>Period To</label>
                <div class="form-group">
                    <input type="date" class="form-control" value="{{ old('end_date') }}" id="end_date" name="end_date">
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
                                Period
                            </th>
                            <th>
                            Equity  (<i class="fa-solid fa-indian-rupee-sign"></i> in Cr) Gross Purchase
                            </th>
                            <th>
                            Equity  (<i class="fa-solid fa-indian-rupee-sign"></i> in Cr) Gross Sale
                            </th>
                            <th>
                            Equity  (<i class="fa-solid fa-indian-rupee-sign"></i> in Cr) Net Investment
                            </th>
                            <th>
                            Debt  (<i class="fa-solid fa-indian-rupee-sign"></i> in Cr) Gross Purchase
                            </th>
                            <th>
                            Debt  (<i class="fa-solid fa-indian-rupee-sign"></i> in Cr) Gross Sale
                            </th>
                            <th>
                            Debt  (<i class="fa-solid fa-indian-rupee-sign"></i> in Cr) Net Investment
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
    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <!-- Include Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <script>
    $(document).ready(function() {
    var $form = $('#autoSubmitForm');

    // Check if the form fields are empty on page load
    var startDate = $form.find('#start_date').val().trim();
    var endDate = $form.find('#end_date').val().trim();
    var isFormEmpty = startDate.length === 0 && endDate.length === 0;

    if (isFormEmpty) {
    // If the form fields are empty, automatically submit the form
    fetchData($form.serialize());
    } else {
    // If the form fields are not empty, attach the submit event handler
    $form.submit(function(event) {
    event.preventDefault(); // Prevent the default form submission
    fetchData($(this).serialize());
    });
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

        schemeData.forEach(function (val) {
            const row = `<tr>
            <td>${val.TransDate}</td>
            <td>${val.GrossPurchase || 'N/A'}</td>
            <td>${val.GrossSale || 'N/A'}</td>
            <td>${val.GrossNetPurchase || 'N/A'}</td>
            <td>${val.DebtPurchase || 'N/A'}</td>
            <td>${val.DebtSale || 'N/A'}</td>
            <td>${val.DebtNetPurchase || 'N/A'}</td>
            </tr>`;
            tbody.append(row);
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
@endsection