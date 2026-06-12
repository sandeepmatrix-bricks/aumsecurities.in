@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                    Mutual Fund Industry Profile
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>MUTUAL FUNDS</a></li>
                            <li><a>Mutual Funds Updates</a></li>
                            <li><a>Mutual Fund Industry Profile</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="discription">
        <div class="container">
            <p>Get detailed information about various mutual funds with our Fund Profile section. It provides insights into the fund's objectives, portfolio composition, management team, and performance, helping you make informed investment decisions.  </p>
        </div>
    </section>
    <section class="intervalmenus">
      <div class="container">
        <ul>
          <li><a class="active" href="{{route('fund_industry_profile')}}">Fund Profile</a></li>
          <li><a href="{{route('scheme_profile')}}">Scheme Profile</a></li>
          <li><a href="{{route('daily_nav')}}">Daily NAV</a></li>
          <li><a href="{{route('historical_nav_funds')}}">Historical NAV</a></li>
          <li><a href="{{route('category_returns')}}">Category Returns</a></li>
          <li><a href="{{route('dividend_details')}}">Dividend Details</a></li>
          <li><a href="{{route('mutual_fund_ranking')}}">Fund Ranking</a></li>
          <li><a href="{{route('mutual_fund_activity')}}">MF Activities</a></li>
          <li><a href="{{route('mutual_fund_holdings')}}">All Holdings</a></li>
          <li><a href="{{route('whats_in_and_whats_out')}}">What's In/What's Out</a></li>
          <li><a href="#">Annual Return</a></li>
        </ul>
      </div>
    </section>
    
    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="time-sec text-right">
                        @php
                            date_default_timezone_set('Asia/Kolkata');
                            $current_date_and_time = date('F d, Y | h:i A');
                        @endphp
                        <p>{{ $current_date_and_time }}</p>
                    </div>
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table datatable">
                                <thead class="table-header">
                                    <tr>
                                        <th>Fund House</th>
                                        <th>Incep. Date</th>
                                        <th>Fund Type</th>
                                        <th>No.Sch Open</th>
                                        <th>No.Sch Close</th>
                                        <th>Date</th>
                                        <th>Total Assets (in Cr)</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="knowledge-list-wrap stock-market-news">
        <div class="container">
            <div class="row">
                <div class="knowledge-text">
                    <ul id="accordionBox" class="accordion-box">
                    </ul>
                </div>
                <div class="link-box centred">
                    <ul class="pagination clearfix" id="pagination">
                        <li><button id="btn_prev"><i class="flaticon-left-arrow"></i></button></li>
                        <li><span id="page"><b>{{ $page }}</b></span></li>
                        <li><button id="btn_next"><i class="flaticon-right-arrow"></i></button></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    
    <script>
   $(document).ready(function() {
    function formatDate(dateString) {
        const date = new Date(dateString);
        const day = date.getDate();
        const month = date.toLocaleString('default', { month: 'short' });
        const year = date.getFullYear();
        return `${day}-${month}-${year}`;
    }

function fetch_news(page) {
    $.ajax({
        url: 'https://aumsecurities.in/mutual-funds/fund-industry-profile',
        type: 'GET',
        data: {
            page: page
        },
        success: function(response) {
            $('#stock_data_container').empty(); // Clear existing data
            $.each(response.data, function(index, item) {
                const formattedDate = item.AMC_INC_DATE ? formatDate(item.AMC_INC_DATE) : 'N/A';
                const AUMDATE1 = item.AUMDATE ? formatDate(item.AUMDATE) : 'N/A';
                const row = `<tr>
                    <td>
                    <a href="#" onclick="submitSchemeForm('${item.AMC_CODE}')">
                    ${item.AMC || 'N/A'}
                    </a>
                    </td>
                    <td>${formattedDate}</td>
                    <td>${item.MF_TYPE || 'N/A'}</td>
                    <td>${item.OPENSCHEME || 'N/A'}</td>
                    <td>${item.CLOSESCHEME || 'N/A'}</td>
                    <td>${AUMDATE1 || 'N/A'}</td>
                    <td>${item.TOTALAUM || 'N/A'}</td>
                </tr>`;
                $('#stock_data_container').append(row);
            });

            // Update pagination
            $('#page b').text(page);

            // Disable/enable prev/next buttons based on page number
            $('#btn_prev').prop('disabled', page <= 1);
            $('#btn_next').prop('disabled', response.data.length === 0);
        },
        error: function() {
            alert('Error fetching data.');
        }
    });
}

// Initial fetch
fetch_news(1);

// Pagination button click handlers
$('#btn_prev').on('click', function() {
    var currentPage = parseInt($('#page b').text());
    if (currentPage > 1) {
        fetch_news(currentPage - 1);
    }
});

$('#btn_next').on('click', function() {
    var currentPage = parseInt($('#page b').text());
    fetch_news(currentPage + 1);
});
       
   });

function submitSchemeForm(schemeCode) {
    var url = '{{ url("mutual-funds/amc-scheme-profile-detail") }}/' + schemeCode;
    window.location.href = url;
}

</script>
@endsection
