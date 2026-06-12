@extends('layouts.app')
@section('title', 'New Mutual Fund Offers (NFOs) – Latest Mutual Fund Launches | AUM Securities')

@section('meta_description', 'Get the latest updates on New Mutual Fund Offers (NFOs) from top AMCs in India. Compare fund objectives, categories, and performance potential before investing.')

@section('meta')
    <meta name="description" content="Get the latest updates on New Mutual Fund Offers (NFOs) from top AMCs in India. Compare fund objectives, categories, and performance potential before investing.">
@endsection
@section('content')
<style>
    .period {
    display: block !important;
}

</style>
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        NFO
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a href="{{ route('mutual_funds') }}">Mutual Funds</a></li>
                            <li><a>NFO</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
        <h1 style="margin-top:30px; margin-left:80px;">New Mutual Fund Offers (NFO) – Latest Launches & Key Details</h1>
        
<section class="discription">
        <div class="container">
        <p>Get the latest information on New Fund Offers (NFOs). This section highlights upcoming and ongoing NFOs, detailing their objectives, investment strategies, and subscription periods, helping you explore new investment opportunities.</p>
        </div>
        </section>

    <section class="filter-sec">
        <div class="container">
            <div class="filter-bg-sec">
                <form id="autoSubmitForm" class="row align-items-center" action="{{route('new_mutual_fund_offer_data')}}" method="post"> 
                    @csrf
                <div class="col">
                <div class="form-check">
                <input class="form-check-input" type="radio" name="Selectnfo" id="existing_nfo" value="existing_nfo" checked>
                <label class="form-check-label" for="existing_nfo">Existing NFO</label>
                </div>
                </div>

                <div class="col">
                <div class="form-check">
                <input class="form-check-input" type="radio" name="Selectnfo" id="forthcoming_nfo" value="forthcoming_nfo">
                <label class="form-check-label" for="forthcoming_nfo">Forthcoming NFO</label>
                </div>
                </div>

                <div class="col">
                <div class="form-check">
                <input class="form-check-input" type="radio" name="Selectnfo" id="latest_fmp_series" value="latest_fmp_series">
                <label class="form-check-label" for="forthcoming_nfo">Latest FMP Series </label>
                </div>
                </div>

            
            
               
                <div class="col option">
                <div class="form-check">
                <label class="form-check-label" for="scheme_wise">Option</label>
                <select class="form-control" id="category" name="category">
                        <option value="" selected>All</option>
                        <option value="1" >Equity</option>
                        <option value="50" >Debt</option>
                        <option value="2" >Hybrid</option>
                        <option value="6" >Others</option>
                    </select>
                </div>
                </div>

                <div class="col period">
                <div class="form-check">
                <label class="form-check-label" for="scheme_wise">Period</label>
                 <select class="form-control" id="period" name="period">
                        <option value="All" selected>All</option>
                        <option value="gtreq1year" >>= 1 Y</option>
                        <option value="less1yr" >< 1 Y </option>
                    </select>
                </div>
                </div>
                <div class="col">
                <button type="submit" class="theme-btn btn-three submit-btn">GO</button>
                </div>
                </form>


            </div>
        </div>
    </section>

    <section class="pricing-section sec-pad" id="exist_upcoming">
        <div class="container">
            <div class="table-outer">
                <table class="pricing-table">
                    <thead class="table-header">
                        <tr>
                            <th>Scheme Name</th>
                            <th>Type (<i class="fa-solid fa-indian-rupee-sign"></i> in Cr)</th>
                            <th>Open Date (<i class="fa-solid fa-indian-rupee-sign"></i> in Cr)</th>
                            <th>Close Date (<i class="fa-solid fa-indian-rupee-sign"></i> in Cr)</th>
                            <th>Min.Amount (<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                            <th>Category</th>
                        </tr>
                    </thead>
                    <tbody id="schemeData1">
                        <tr id="loadingRow" style="display: none;">
                            <td colspan="6">
                                <div id="loader" class="loader"></div>
                            </td>
                        </tr>
                        <!--<tr>
                            <td colspan="6" class="text-center text-danger">No Data Available</td>
                        </tr>-->
                    </tbody>
                </table>
            </div>
        </div>
    </section>


    <section class="pricing-section sec-pad" id="latest_fmp_series_tbl">
        <div class="container">
            <div class="table-outer">
                <table class="pricing-table">
                    <thead class="table-header">
                        <tr>
                            <th>Scheme Name</th>
                            <th>Plan</th>
                            <th>Open Date</th>
                            <th>Close Date</th>
                            <th>Tenure</th>
                            <th>Min.Amount (<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                            <th>Category</th>
                            <th>Type</th>
                            <th>Net Indicative Yield</th>
                            <th>Post Tax Yield Individual</th>
                            <th>Post Tax Yield  Non Individual</th>
                            <th>Exit Load</th>
                        </tr>
                    </thead>
                    <tbody id="schemeData2">
                        <tr>
                            <td colspan="12" class="text-center text-danger">No Data Available</td>
                        </tr>
                    </tbody>
                </table>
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
$(document).ready(function(){
    $('.option').show();
    $('.period').hide();

    $('#exist_upcoming').show();
    $('#latest_fmp_series_tbl').hide();

    $('input[type="radio"]').click(function(){

        var inputValue = $(this).attr("value");


        if(inputValue == "existing_nfo" || inputValue ==  "forthcoming_nfo")
        {
            $('.option').show();
            $('.period').hide();

            $('#exist_upcoming').show();
            $('#latest_fmp_series_tbl').hide();
        }
        else
        {
            $('.option').hide();
            $('.period').show();

            $('#exist_upcoming').hide();
            $('#latest_fmp_series_tbl').show();
        }
    
    });
});



$(document).ready(function() {
    var $form = $('#autoSubmitForm');

    // Check if the form fields are empty on page load
    var fund = $form.find('#fund').val();
    var category = $form.find('#category').val();
    var scheme = $form.find('#scheme').val().trim();

    console.log('Fund:', fund);
    console.log('Category:', category);
    console.log('Scheme:', scheme);

    var isFormEmpty = fund.length === 0 && category.length === 0 && scheme.length === 0;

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
            submitForm1(1); // Submit form and load page 1 data

        });

        function submitForm1(page) {
            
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
                if (response && response.data1 && response.data1.length > 0) {
                    displayData1(response.data1, page);
                } else {
                    displayNoData1();
                }
                if (response && response.data2 && response.data2.length > 0) {
                    displayData2(response.data2, page);
                } else {
                    displayNoData2();
                }
            },
            error: function (xhr, status, error) {
                $('#loadingRow').hide();
                console.error('AJAX Request Failed:', error);
            }
        });
    }

    function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { day: '2-digit', month: 'long', year: 'numeric' };
    return date.toLocaleDateString('en-GB', options).replace(' ', '-');
}

// Function to display data
function displayData1(schemeData1, page) {
    const tbody = $('#schemeData1');
    tbody.empty(); // Clear existing table data
    let rowCount = 0; // Initialize row count

    schemeData1.forEach(function (val) {
        const formattedDate1 = val.OpenDate ? formatDate(val.OpenDate) : 'N/A';
        const formattedDate2 = val.OpenDate ? formatDate(val.CloseDate) : 'N/A';
        const url = `{{ url('mutual-funds/nfo-details/View') }}/${val.SchemeCode}`;

        const row = `<tr>
            <td><a href="${url}">${val.SchemeName || 'N/A'}</a></td>
           <td>${val.TypeName || 'N/A'}</td>
           <td>${formattedDate1}</td>
           <td>${formattedDate2}</td>
           <td>${val.MinInvt || 'N/A'}</td>
           <td>${val.Category || 'N/A'}</td>
        
        </tr>`;
        tbody.append(row);
        rowCount++; // Increment row count
    });
 

    
    }

    // Function to display data
function displayData2(schemeData2, page) {
    const tbody = $('#schemeData2');
    tbody.empty(); // Clear existing table data
    let rowCount = 0; // Initialize row count

    schemeData2.forEach(function (val) {
        const formattedDate1 = val.OpenDate ? formatDate(val.OpenDate) : 'N/A';
        const formattedDate2 = val.CloseDate ? formatDate(val.CloseDate) : 'N/A';


        const row = `<tr>
            <td>${val.SchemeName || 'N/A'}</td>
            <td>${val.Plan}</td>
            <td>${formattedDate1}</td>
            <td>${formattedDate2}</td>
            <td>${val.Tenure}</td>
            <td>${val.MinInvt}</td>
            <td>${val.Category}</td>
            <td>${val.Asset_Type}</td>
            <td>${val.NET_INTICATIVE_YIELD}</td>
            <td>${val.POST_TAXYIELD_IND}</td>
            <td>${val.POST_TAXYIELD_NONIND}</td>
            <td>${val.EXIT_LOAD}</td>
        </tr>`;
        tbody.append(row);
        rowCount++; // Increment row count
    });

    }

    function displayNoData1() {
        const tbody = $('#schemeData1');
        tbody.empty(); // Clear existing table data
        tbody.append('<tr><td colspan="6" class="text-center text-danger">No Data Available</td></tr>');
        $('#btn_next1').prop('disabled', true);
    }

    function displayNoData2() {
        const tbody = $('#schemeData2');
        tbody.empty(); // Clear existing table data
        tbody.append('<tr><td colspan="12" class="text-center text-danger">No Data Available</td></tr>');
        $('#btn_next1').prop('disabled', true);
    }


    // Initially submit the form to load data for the first page
    submitForm1(1);
});


    </script>


@endsection