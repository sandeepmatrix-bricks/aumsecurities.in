@extends('layouts.app')
@section('title', 'Latest Mutual Fund News 2025 – NAV Updates & Market Insights | AUM Securities')

@section('meta_description', 'Get daily mutual fund updates, NAV movements, and performance insights. Track fund ratings, top-performing schemes, and expert analysis on India’s mutual fund market at AUM Securities.')

@section('meta')
    <meta name="description" content="Get daily mutual fund updates, NAV movements, and performance insights. Track fund ratings, top-performing schemes, and expert analysis on India’s mutual fund market at AUM Securities.">
@endsection
@section('content')
<section class="breadcrumb-wrap">
        <div class="container">
          <div class="row">
            <div class="col-sm-6">
              <h2 class="breadcrumb-text">
                Mutual Fund News
              </h2>
            </div>
            <div class="col-sm-6">
              <div class="breadcrumb-list">
                <ul>
                  <li><a href="{{ url('/')}}">Home</a></li>
                  <li><a href="{{ route('mutual_funds')}}">Mutual Funds</a></li>
                  <li><a href="{{ route('mutual_fund_news')}}">Mutual Fund News</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <h1 style="margin-top:30px; margin-left:80px;">Mutual Fund News Today – Market Updates & Fund Insights</h1>
        <section class="discription">
        <div class="container">
        <p>Stay informed with the latest updates and developments in the mutual fund industry. This section provides news on regulatory changes, market trends, fund performances, and expert opinions, keeping you well-informed about the mutual fund landscape.</p>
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
        var options = { year: 'numeric', month: 'short', day: 'numeric' };
        var date = new Date(dateString);
        return date.toLocaleDateString('en-US', options);
    }

    function fetch_news(page) {
        $.ajax({
            url: '{{ route("mutual_fund_news") }}',
            type: 'GET',
            data: {
                page: page
            },
            success: function(response) {
                $('#accordionBox').empty(); // Clear existing data
                $.each(response.data, function(index, item) {
                    var formattedDate = formatDate(item.Newsdate);
                    var html = '<li class="accordion block">' +
                               '<div class="acc-btn">' +
                               '<div class="icon-box"><i class="flaticon-plus"></i></div>' +
                               '<span>' + formattedDate + '</span>' +
                               '<h4>' + item.Heading + '</h4>' +
                               '</div>' +
                               '<div class="acc-content">' +
                               '<div class="text">' + item.Details + '</div>' +
                               '</div>' +
                               '</li>';
                    $('#accordionBox').append(html);
                });

                // Update pagination
                $('#page b').text(page);

                // Disable/enable prev/next buttons based on page number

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
        fetch_news(currentPage - 1);
    });

    $('#btn_next').on('click', function() {
        var currentPage = parseInt($('#page b').text());
        fetch_news(currentPage + 1);
    });
});

</script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

    <!-- <script src="assets/js/jquery.nice-select.min.js"></script> -->
    <script type="text/javascript">
      Fancybox.bind("[data-fancybox]", {
        // Your custom options
      });
    </script>
 @endsection