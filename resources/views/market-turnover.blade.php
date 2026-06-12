@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Turnover
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Marketstats </a></li>
                            <li><a>Turnover</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="pricing-section sec-pad">
        <div class="pattern-layer" style="background-image: url({{asset('public/frontend/images/shape/shape-3.png')}});"></div>
        <div class="container">
            <div class="tabs-box">
                <div class="tab-btn-box">
                    <ul class="tab-btns tab-buttons clearfix">
                        <li class="tab-btn" data-tab="#tab-1">
                            <h5>BSE </h5>
                        </li>
                        <li class="tab-btn active-btn" data-tab="#tab-2">
                            <h5>NSE </h5>
                        </li>
                    </ul>
                    <div class="search-inner">
                        <form action="index.html" method="post">
                            <div class="form-group">
                                <input type="search" name="search-field" placeholder="Search the Company Name..." required="">
                                <button type="submit"><i class="flaticon-loupe"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="tabs-content">
                    <div class="tab makeover" id="tab-1" style="display: none;">
                        <p>An end of day check of the total number of shares traded along with its value. You can also get a breakup on the group of shares.</p>
                        <p><b>Any clue why there is so much of action in these stocks? Share it with millions of investors.</b></p>
                        <div class="search-inner">
                            <form action="index.html" method="post">
                                <div class="form-group">
                                    <input type="search" name="search-field" placeholder="Post your messages / announcements here" required="">
                                    <button type="submit">Post</button>
                                </div>
                            </form>
                        </div>
                        <div class="select">
                            <select name="format" id="format">
                                <option value="21-5-2024">May-21-2024</option>
                                <option value="18-5-2024" selected="">May-18-2024</option>
                                <option value="17-5-2024">May-17-2024</option>
                                <option value="16-5-2024">May-16-2024</option>
                                <option value="15-5-2024">May-15-2024</option>
                            </select>
                        </div>
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>
                                            Date
                                        </th>
                                        <th>
                                            Shares Traded
                                        </th>
                                        <th>
                                            Val (Rs cr)
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            No Data available
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab makeover active-tab" id="tab-2" style="display: block;">
                        <p>An end of day check of the total number of shares traded along with its value. You can also get a breakup on the group of shares.</p>
                        <p><b>Any clue why there is so much of action in these stocks? Share it with millions of investors.</b></p>
                        <div class="search-inner">
                            <form action="index.html" method="post">
                                <div class="form-group">
                                    <input type="search" name="search-field" placeholder="Post your messages / announcements here" required="">
                                    <button type="submit">Post</button>
                                </div>
                            </form>
                        </div>
                        <div class="select">
                            <select name="format" id="format">
                                <option value="21-5-2024">May-21-2024</option>
                                <option value="18-5-2024" selected="">May-18-2024</option>
                                <option value="17-5-2024">May-17-2024</option>
                                <option value="16-5-2024">May-16-2024</option>
                                <option value="15-5-2024">May-15-2024</option>
                            </select>
                        </div>
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>
                                            Date
                                        </th>
                                        <th>
                                            Shares Traded
                                        </th>
                                        <th>
                                            Val (Rs cr)
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            No Data available
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="link-box centred">
                <ul class="pagination clearfix">
                    <li><a href="#"><i class="flaticon-left-arrow"></i></a></li>
                    <li><a href="#" class="current"><span>1</span></a></li>
                    <li><a href="#"><span>2</span></a></li>
                    <li><a href="#"><span>3</span></a></li>
                    <li><a href="#"><i class="flaticon-right-arrow"></i></a></li>
                </ul>
            </div>
        </div>
    </section>
    <!-- faq-section -->
    <section class="faq-section market-stat-sec">
        <div class="container">
            <div class="heading">
                <h2>All Stats </h2>
            </div>
            <div class="inner-box">
                <ul class="accordion-box">
                <li class="accordion block active-block">
                    <div class="acc-btn active">
                        <div class="icon-box"><i class="flaticon-plus"></i></div>
                        <span>01</span>
                        <h4>Markets</h4>
                    </div>
                    <div class="acc-content market-stat current">
                        <div class="row">
                            <div class="col-md-3">
                                <ul>
                                    <li><a href="">Top Gainers</a></li>
                                    <li><a href="">Top Losers</a></li>
                                    <li><a href="">Only Buyers</a></li>
                                    <li><a href="">Only Seller</a></li>
                                    <li><a href="">Bulk Deals</a></li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                                    <li><a href="">Most Active Stocks</a></li>
                                    <li><a href="">Intraday Large Deals</a></li>
                                    <li><a href="">Volume Shockers</a></li>
                                    <li><a href="">Price Shockers</a></li>
                                    <li><a href="">Recovery from Intraday Low</a></li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                                    <li><a href="">52-week high</a></li>
                                    <li><a href="">52-week low</a></li>
                                    <li><a href="">Hourly Gainers</a></li>
                                    <li><a href="">Hourly Losers</a></li>
                                    <li><a href="">Fall from intraday high</a></li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                <li><a href="">MF Activity</a></li>
                <li><a href="">FII Activity</a></li>
                <li><a href="">DII Activity</a></li>
                <li><a href="">Indian Indices</a></li>
                <li><a href="">Global Indices</a></li>
                </div>
                </div>
                </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-box"><i class="flaticon-plus"></i></div>
                        <span>02</span>
                        <h4>Technicals</h4>
                    </div>
                    <div class="acc-content market-stat">
                        <div class="row">
                            <div class="col-md-3">
                                <ul>
                                    <li><a href="">Top Gainers</a></li>
                                    <li><a href="">Top Losers</a></li>
                                    <li><a href="">Only Buyers</a></li>
                                    <li><a href="">Only Seller</a></li>
                                    <li><a href="">Bulk Deals</a></li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                                    <li><a href="">Most Active Stocks</a></li>
                                    <li><a href="">Intraday Large Deals</a></li>
                                    <li><a href="">Volume Shockers</a></li>
                                    <li><a href="">Price Shockers</a></li>
                                    <li><a href="">Recovery from Intraday Low</a></li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                                    <li><a href="">52-week high</a></li>
                                    <li><a href="">52-week low</a></li>
                                    <li><a href="">Hourly Gainers</a></li>
                                    <li><a href="">Hourly Losers</a></li>
                                    <li><a href="">Fall from intraday high</a></li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                <li><a href="">MF Activity</a></li>
                <li><a href="">FII Activity</a></li>
                <li><a href="">DII Activity</a></li>
                <li><a href="">Indian Indices</a></li>
                <li><a href="">Global Indices</a></li>
                </div>
                </div>
                </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-box"><i class="flaticon-plus"></i></div>
                        <span>03</span>
                        <h4>F&O</h4>
                    </div>
                    <div class="acc-content market-stat">
                        <div class="row">
                            <div class="col-md-3">
                                <ul>
                                    <li><a href="">Top Gainers</a></li>
                                    <li><a href="">Top Losers</a></li>
                                    <li><a href="">Only Buyers</a></li>
                                    <li><a href="">Only Seller</a></li>
                                    <li><a href="">Bulk Deals</a></li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                                    <li><a href="">Most Active Stocks</a></li>
                                    <li><a href="">Intraday Large Deals</a></li>
                                    <li><a href="">Volume Shockers</a></li>
                                    <li><a href="">Price Shockers</a></li>
                                    <li><a href="">Recovery from Intraday Low</a></li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                                    <li><a href="">52-week high</a></li>
                                    <li><a href="">52-week low</a></li>
                                    <li><a href="">Hourly Gainers</a></li>
                                    <li><a href="">Hourly Losers</a></li>
                                    <li><a href="">Fall from intraday high</a></li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                <li><a href="">MF Activity</a></li>
                <li><a href="">FII Activity</a></li>
                <li><a href="">DII Activity</a></li>
                <li><a href="">Indian Indices</a></li>
                <li><a href="">Global Indices</a></li>
                </div>
                </div>
                </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-box"><i class="flaticon-plus"></i></div>
                        <span>04</span>
                        <h4>Corporates</h4>
                    </div>
                    <div class="acc-content market-stat">
                        <div class="row">
                            <div class="col-md-3">
                                <ul>
                                    <li><a href="">Top Gainers</a></li>
                                    <li><a href="">Top Losers</a></li>
                                    <li><a href="">Only Buyers</a></li>
                                    <li><a href="">Only Seller</a></li>
                                    <li><a href="">Bulk Deals</a></li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                                    <li><a href="">Most Active Stocks</a></li>
                                    <li><a href="">Intraday Large Deals</a></li>
                                    <li><a href="">Volume Shockers</a></li>
                                    <li><a href="">Price Shockers</a></li>
                                    <li><a href="">Recovery from Intraday Low</a></li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                                    <li><a href="">52-week high</a></li>
                                    <li><a href="">52-week low</a></li>
                                    <li><a href="">Hourly Gainers</a></li>
                                    <li><a href="">Hourly Losers</a></li>
                                    <li><a href="">Fall from intraday high</a></li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                                    <li><a href="">MF Activity</a></li>
                                    <li><a href="">FII Activity</a></li>
                                    <li><a href="">DII Activity</a></li>
                                    <li><a href="">Indian Indices</a></li>
                                    <li><a href="">Global Indices</a></li>
                            </div>
                        </div>
                    </div>
                    </li>
                    </ul>
            </div>
        </div>
    </section>
@endsection