@extends('layouts.app')

@section('content')
<section class="breadcrumb-wrap">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <h2 class="breadcrumb-text">Mutual Fund Industry Profile</h2>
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

    <section class="intervalmenus">
      <div class="container">
        <ul>
          <li><a  href="{{route('fund_industry_profile')}}" class="active" >Fund Profile</a></li>
          <li><a  href="{{route('scheme_profile')}}">Scheme Profile</a></li>
          <li><a href="{{route('daily_nav')}}">Daily NAV</a></li>
          <li><a href="{{route('historical_nav_funds')}}"> Historical NAV</a></li>
          <li><a href="{{route('category_returns')}}"> Category Returns</a></li>
          <li><a href="{{route('dividend_details')}}"> Dividend Details</a></li>
          <li><a href="{{route('mutual_fund_ranking')}}">  Fund Ranking</a></li>
          <li><a href="{{route('mutual_fund_activity')}}">  MF Activities</a></li>
          <li><a href="{{route('mutual_fund_holdings')}}">  All Holdings</a></li>
          <li><a href="{{route('whats_in_and_whats_out')}}">   What's In/What's Out</a></li>
          <li><a href="#">   Annual Return</a></li>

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
                                    <th>Scheme Name</th>
                                    <th>Category</th>
                                    <th>Asset Size (<i class="fa-solid fa-indian-rupee-sign"></i>in Cr.)</th>
                                    <th>Asset Date</th>
                                    <th>NAV (<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                    <th>NAV Date</th>
                                    <th>Fund Manager</th>
                                </tr>
                            </thead>
                            <tbody id="stock_data_container">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="link-box centred">
                <ul class="pagination clearfix" id="pagination">
                    <li><button id="btn_prev"><i class="flaticon-left-arrow"></i></button></li>
                    <li><span id="page"><b>{{ $page }}</b></span></li>
                    <li><button id="btn_next"><i class="flaticon-right-arrow"></i></button></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container">
    <div class="row">
        <div class="col-md-6">
        <div class="tabs-box stock-volume-analysis">
            <div class="tabs-content">
                <div class="tab active-tab" id="tab-1">
                    <div class="table-outer">
                        <table class="pricing-table datatable">
                            <thead class="table-header">
                                <tr>
                                    <th>SCHEME DETAILS</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody >
                                @if(!empty($data2))
                                @foreach($data2 as $val)
                            <tr>
                                    <td>{{$val['CLASSNAME']}}</td>
                                    <td>{{$val['CountClassWiseSCheme']}}</td>
                                </tr>
                                @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <div class="col-md-6">
        <div class="tabs-box stock-volume-analysis">
            <div class="tabs-content">

                <div class="tab active-tab" id="tab-1">
                    <div class="table-outer">
                        <table class="pricing-table datatable">
                            <thead class="table-header">
                                <tr>
                                    <th>KEY PERSONNEL</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody >
                            @if(!empty($data3))
                                @foreach($data3 as $val)
                            <tr>
                                    <td>{{$val['DESIG']}}</td>
                                    <td>{{$val['NAME']}}</td>
                                </tr>
                                @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>
    </div>
    
    <br><br>
    
    <div class="container">
    <div class="row">
        <div class="col-md-6">
        <div class="tabs-box stock-volume-analysis">
            <div class="tabs-content">
                <div class="tab active-tab" id="tab-1">
                    <div class="table-outer">
                        <table class="pricing-table datatable">
                           
                            <tbody>
                               
                            <tr>
                                    <td>Incorporation On</td>
                                    <td>{{ date('M d,Y', strtotime($data4[0]['AMC_INC_DATE']))}}</td>
                                </tr>
                            <tr>
                                    <td>Total Assets Under Management	</td>
                                    @if(!empty($data4[0]['TOTALAUM']))
                                    <td>{{$data4[0]['TOTALAUM']}}</td>
                                    @else
                                    <td></td>
                                    @endif
                                </tr>
                            <tr>
                                    <td>Type</td>
                                    @if(!empty($data4[0]['MF_TYPE']))
                                    <td>{{$data4[0]['MF_TYPE']}}</td>
                                    @else
                                    <td></td>
                                    @endif
                                </tr>
                            <tr>
                                    <td>Address</td>
                                    @if(!empty($data4[0]['ADD1']) && ($data4[0]['ADD2']) && ($data4[0]['ADD3']))
                                    <td>{{$data4[0]['ADD1']}}{{$data4[0]['ADD2']}}{{$data4[0]['ADD3']}}</td>
                                    @else
                                    <td></td>
                                    @endif
                                </tr>
                            <tr>
                                    <td>Tel.No.	</td>
                                    @if(!empty($data4[0]['PHONE']))
                                    <td>{{$data4[0]['PHONE']}}</td>
                                    @else
                                    <td></td>
                                    @endif
                                </tr>
                            <tr>
                                    <td>Fax</td>
                                    @if(!empty($data4[0]['FAX']))
                                    <td>{{$data4[0]['FAX']}}</td>
                                    @else
                                    <td></td>
                                    @endif
                                </tr>
                            <tr>
                                    <td>E-mail</td>
                                    @if(!empty($data4[0]['EMAIL']))
                                    <td>{{$data4[0]['EMAIL']}}</td>
                                    @else
                                    <td></td>
                                    @endif
                                </tr>
                            <tr>
                                    <td>Website</td>
                                    @if(!empty($data4[0]['WEBISTE']))
                                    <td>{{$data4[0]['WEBISTE']}}</td>
                                    @else
                                    <td></td>
                                    @endif
                                </tr>
                            <tr>
                                    <td>Registar</td>
                                    @if(!empty($data4[0]['Registar']))
                                    <td>{{$data4[0]['Registar']}}</td>
                                    @else
                                    <td></td>
                                    @endif
                                </tr>
                               
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>
        </div>
        
    </section>

<section class="pricing-section sec-pad">
    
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
    
    var amcCode = '{{ request("amc_code") }}'; // Get amc_code from Laravel request
    var baseUrl = 'https://aumsecurities.in/mutual-funds/amc-scheme-profile-detail/';
    var fetchUrl = `${baseUrl}${amcCode}`;

    function fetch_news(page) {
        $.ajax({
            url: fetchUrl,
            type: 'GET',
            data: {
                page: page,
                amc_code: '{{ request('amc_code') }}'
            },
            success: function(response) {
                $('#stock_data_container').empty(); // Clear existing data
                $.each(response.data, function(index, item) {
                    const formattedDate = item.AUMDATE ? formatDate(item.AUMDATE) : 'N/A';
                    const NAVDATE = item.NAVDATE ? formatDate(item.NAVDATE) : 'N/A';
                    const row = `<tr>
                        <td><a href="#" onclick="submitSchemeForm('${item.SCHEMECODE}')">
                        ${item.S_NAME || 'N/A'}
                        </a></td>
                            <td>${item.CLASSNAME || 'N/A'}</td>
                            <td>${item.TOTALAUM || 'N/A'}</td>
                            <td>${formattedDate}</td>
                            <td>${item.NAVRS || 'N/A'}</td>
                            <td>${NAVDATE || 'N/A'}</td>
                            <td>${item.FUND_MGR1 || 'N/A'}</td>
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
