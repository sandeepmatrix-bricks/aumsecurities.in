@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Mutual Fund Scheme Details
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a href="{{ route('mutual_funds') }}">Mutual Funds</a></li>
                            <li><a>Mutual Fund Scheme Details</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="discription">
        <div class="container">
            <p>Explore comprehensive profiles of different mutual fund schemes. This section offers details on scheme objectives, strategies, risk factors, and historical performance, enabling you to choose the right scheme for your investment goals. </p>
        </div>
    </section>

    <!--<section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a  href="{{route('fund_industry_profile')}}">Fund Profile</a></li>
                <li><a class="active" href="{{route('scheme_profile')}}">Scheme Profile</a></li>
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
    </section>-->
    
    <section class="pricing-section sec-pad mutual-fund-scheme1">
        <!-- <div class="pattern-layer" style="background-image: url(assets/images/shape/shape-3.png);"></div> -->
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tab-btn-box">
                    <div class="search-inner">
                        <form class="row align-items-center" action="{{ route('scheme_profile_data') }}" method="post">
                            @csrf
                            <div class="col">
                                <label for="autoSizingInput" class="visually-hidden">AMC</label>
                                <select class="form-control" id="fund" name="fund">
                                    <option value="">Select AMC</option>
                                    @foreach($funds as $fund)
                                        <option value="{{ $fund['AMC_CODE'] }}" {{ ($fundddd == $fund['AMC_CODE']) ? 'selected' : '' }}>{{ $fund['FUND'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col">
                                <label for="autoSizingInput" class="visually-hidden">Category</label>
                                <select class="form-control" id="category" name="category">
                                    <option value="">Select Category</option>
                                    @if(!empty($SnapShot50))
                                        @foreach($SnapShot50 as $cat)
                                            <option value="{{$cat['classcode']}}" {{ ($category == $cat['classcode']) ? 'selected' : '' }}>{{$cat['className']}}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col">
                                <label for="autoSizingInput" class="visually-hidden">Scheme</label>
                                <select class="form-control" id="scheme" name="scheme">
                                    <option value="">Select Scheme</option>
                                        @if(!empty($SnapShot51))
                                            @foreach($SnapShot51 as $sch)
                                                <option value="{{$sch['SCHEMECODE']}}" {{ ($scheme == $sch['SCHEMECODE']) ? 'selected' : '' }}>{{$sch['S_NAME']}}</option>
                                            @endforeach
                                        @endif
                                </select>
                            </div>
                            <div class="col">
                                <select class="form-control" id="per_plane" name="per_plane">
                                    <option value="1" {{ (old('per_plane', $per_plane ?? '') == 1) ? 'selected' : '' }}>SnapShot</option>
                                    <option value="2" {{ (old('per_plane', $per_plane ?? '') == 2) ? 'selected' : '' }}>Performance</option>
                                    <option value="3" {{ (old('per_plane', $per_plane ?? '') == 3) ? 'selected' : '' }}>Portfolio</option>
                                    <option value="4" {{ (old('per_plane', $per_plane ?? '') == 4) ? 'selected' : '' }}>Fund Details</option>
                                </select>
                            </div>
                            <div class="col">
                                <button type="submit" class="theme-btn btn-three submit-btn">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="strock-info-wrap mutual-fund-scheme">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    @foreach($SnapShot1 as $snap)
                        <div class="strock-info-text">
                            <h1>{{ $snap['SchemeName'] }}</h1>
                            <div class="hmgrntxt mb-3">
                                @if(($SnapShot2) && isset($SnapShot2[0]['NAVRS']))
                                    <span>{{$SnapShot2[0]['NAVRS']}}&nbsp;&nbsp;<img class="me-2" src="https://www.nirmalbang.com/app_themes/images/Up.gif" alt="up"></span>
                                    <span>{{ round($SnapShot2[0]['NETCHANGE'], 2) }}&nbsp;({{ round($SnapShot2[0]['CHANGE'], 2)}} %)</span>
                                @endif 
                            </div>
                            <ul class="strock-info-list">
                                @if(!empty($SnapShot2) && isset($SnapShot2[0]['NAVDATE']))
                                    <li><b>NAV as on : </b> {{ date('d-M-y',strtotime($SnapShot2[0]['NAVDATE'])) }}</li>
                                @else
                                    <li><b>NAV as on : </b> N/A</li>
                                @endif
                                
                                <li><b>Fund Family : </b> {{ $snap['FundName'] }}</li>
                                <li><b>Fund Class : </b> {{ $snap['Category'] }}</li>
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
            
            @if($per_plane == "1")  
                <div class="row mT50">
                    <div class="col-md-12">
                        <div class="comp-stock-sum">
                            <div class="row">
                                <div class="col-md-12">
                                    <h3>Trailing Returns</h3>
                                </div>
                            </div>
                            <!--<table class="table comfin-table table-striped table-hover">
                                <tbody>
                                    <tr>
                                        <th>Returns</th>
                                        <th>Fund</th>
                                        <th class="text-right">Category</th>
                                    </tr>

                                    @if(!empty($SnapShot3))
                                        <tr>
                                            <td>1 Week [%]&nbsp;</td>
                                            @if(!empty($SnapShot3[0]['1WEEKRET'] ))
                                                <td class="text-right">{{ round($SnapShot3[0]['1WEEKRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                                            
                                            @if(!empty($SnapShot4[0]['1WEEKRET']))
                                                <td class="text-right">{{ round($SnapShot4[0]['1WEEKRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>1 Month [%]&nbsp;</td>
                                            @if(!empty($SnapShot3[0]['1MONTHRET']))
                                                <td class="text-right">{{ round($SnapShot3[0]['1MONTHRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                    
                                            @if(!empty($SnapShot4[0]['1MONTHRET']))
                                                <td class="text-right">{{ round($SnapShot4[0]['1MONTHRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td class="text-left">3 Months [%]&nbsp;</td>
                                            @if(!empty($SnapShot3[0]['3MONTHRET']))
                                                <td class="text-right">{{ round($SnapShot3[0]['3MONTHRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                    
                                            @if(!empty($SnapShot4[0]['3MONTHRET']))
                                                <td class="text-right">{{ round($SnapShot4[0]['3MONTHRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td class="text-left">6 Months [%]&nbsp;</td>
                                            @if(!empty($SnapShot3[0]['6MONTHRET']))
                                                <td class="text-right">{{ round($SnapShot3[0]['6MONTHRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                    
                                            @if(!empty($SnapShot4[0]['6MONTHRET']) )
                                                <td class="text-right">{{ round($SnapShot4[0]['6MONTHRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td class="text-left">1 Year [%]&nbsp;</td>
                                            @if(!empty($SnapShot3[0]['1YEARRET']))
                                                <td class="text-right">{{ round($SnapShot3[0]['1YEARRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                    
                                            @if(!empty($SnapShot4[0]['1YEARRET'] ))
                                                <td class="text-right">{{ round($SnapShot4[0]['1YEARRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td class="text-left">3 Years [%]&nbsp;</td>
                                            @if(!empty($SnapShot3[0]['3YEARRET']) )
                                                <td class="text-right">{{ round($SnapShot3[0]['3YEARRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                    
                                            @if(!empty($SnapShot4[0]['3YEARRET']) )
                                                <td class="text-right">{{ round($SnapShot4[0]['3YEARRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td class="text-left">5 Years [%]&nbsp;</td>
                                            @if(!empty($SnapShot3[0]['5YEARRET']) )
                                                <td class="text-right">{{ round($SnapShot3[0]['5YEARRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                    
                                            @if(!empty($SnapShot4[0]['5YEARRET']) )
                                                <td class="text-right">{{ round($SnapShot4[0]['5YEARRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td class="text-left">Since INC [%]&nbsp;</td>
                                            @if(!empty($SnapShot3[0]['INCRET'] ))
                                                <td class="text-right">{{ round($SnapShot3[0]['INCRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                    
                                            @if(!empty($SnapShot4[0]['INCRET']))
                                                <td class="text-right">{{ round($SnapShot4[0]['INCRET'], 2) }}&nbsp;</td>
                                            @else
                                                <td class="text-right"></td>
                                            @endif
                                        </tr>
                                    @endif
                                </tbody>
                            </table>-->
                            
                            <table class="table comfin-table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>&nbsp;</th>
                                        <th class="text-right">1 Week [%]</th>
                                        <th class="text-right">1 Month [%]</th>
                                        <th class="text-right">3 Months [%]</th>
                                        <th class="text-right">6 Months [%]</th>
                                        <th class="text-right">1 Year [%]</th>
                                        <th class="text-right">3 Years [%]</th>
                                        <th class="text-right">5 Years [%]</th>
                                        <th class="text-right">Since INC [%]</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($SnapShot3) && !empty($SnapShot4))
                                        <tr>
                                            <td>Returns</td>
                                            <td class="text-right">{{ !empty($SnapShot3[0]['1WEEKRET']) ? round($SnapShot3[0]['1WEEKRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot3[0]['1MONTHRET']) ? round($SnapShot3[0]['1MONTHRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot3[0]['3MONTHRET']) ? round($SnapShot3[0]['3MONTHRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot3[0]['6MONTHRET']) ? round($SnapShot3[0]['6MONTHRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot3[0]['1YEARRET']) ? round($SnapShot3[0]['1YEARRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot3[0]['3YEARRET']) ? round($SnapShot3[0]['3YEARRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot3[0]['5YEARRET']) ? round($SnapShot3[0]['5YEARRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot3[0]['INCRET']) ? round($SnapShot3[0]['INCRET'], 2) : '' }}&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td>Fund</td>
                                            <td class="text-right">{{ !empty($SnapShot4[0]['1WEEKRET']) ? round($SnapShot4[0]['1WEEKRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot4[0]['1MONTHRET']) ? round($SnapShot4[0]['1MONTHRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot4[0]['3MONTHRET']) ? round($SnapShot4[0]['3MONTHRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot4[0]['6MONTHRET']) ? round($SnapShot4[0]['6MONTHRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot4[0]['1YEARRET']) ? round($SnapShot4[0]['1YEARRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot4[0]['3YEARRET']) ? round($SnapShot4[0]['3YEARRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot4[0]['5YEARRET']) ? round($SnapShot4[0]['5YEARRET'], 2) : '' }}&nbsp;</td>
                                            <td class="text-right">{{ !empty($SnapShot4[0]['INCRET']) ? round($SnapShot4[0]['INCRET'], 2) : '' }}&nbsp;</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            <p>* Equity - Returns upto 1 year are absolute and over 1 year are CAGR.</p>
                            <p>* Debt - Returns upto 1 year are annualised and over 1 year are CAGR.</p>
                        </div>
                    </div>
                    <input type="hidden" id="scheme1" value="{{$scheme}}">
                </div>
                <div class="row mT50">
                    <div class="col-md-12">
                        <div class="finace-wrap">
                            <h3 class="title-box">NAV GRAPH</h3>
                            <select id="periodSelect">
                                <option value="1M">1 Month</option>
                                <option value="3M">3 Months</option>
                                <option value="6M">6 Months</option>
                                <option value="1Y" selected>1 Year</option>
                                <option value="3Y">3 Years</option>
                                <option value="5Y">5 Years</option>
                                <option value="">Since Inception</option>
                            </select>
                            <select id="rawTypeSelect">
                                <option value="RAW">Raw Type </option>
                                <option value="ADJ">ADJ Type </option>
                            </select>
                            <div id="plotlyChart" style="width:100%;max-width:100%;"></div>
                        </div>
                    </div>
                </div>
            @endif
            
            @if($per_plane == "1")  
                <div class="row mT50">
                    <div class="col-md-5">
                        <div class="comp-stock-sum">
                            <div class="row">
                                <div class="col-md-12">
                                    <h3>Investment Details</h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <table class="table company-table">
                                        <tbody>
                                            <!--<tr>
                                                <td>52-Week High (<i class="fa-solid fa-indian-rupee-sign"></i>)</td>
                                                <td class="text-right"></td>
                                            </tr>
                                            <tr>
                                                <td>52-Week Low (<i class="fa-solid fa-indian-rupee-sign"></i>)</td>
                                                <td class="text-right"></td>
                                            </tr>-->
                                            <tr>
                                                <td>Type</td>
                                                <td class="text-right">
                                                    @if(($SnapShot1) && isset($SnapShot1[0]['TYPE']))
                                                        {{$SnapShot1[0]['TYPE']}}
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Launch Date</td>
                                                <td class="text-right">
                                                    @if(($SnapShot1) && isset($SnapShot1[0]['LaunchDate']))
                                                        {{ date('d-M-y',strtotime($SnapShot1[0]['LaunchDate'])) }}
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Net Assets(<i class="fa-solid fa-indian-rupee-sign"></i>in Cr)</td>
                                                <td class="text-right">
                                                    @if(($SnapShot1) && isset($SnapShot1[0]['NetAsset']))
                                                        {{ round($SnapShot1[0]['NetAsset'],2)}}
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="compin-form-wrap">
                            <div class="compincorp">
                                <div class="companyhead">AMC DETAILS</div>
                            </div>
                            <div class="compincorp">
                                <div class="companyhead">{{$SnapShot65[0]['AMC']}}</div>
                                <div class="compincorp-address">
                                    <div class="single-compincorp-address">
                                        <p>{{$SnapShot65[0]['ADD1']}}{{$SnapShot65[0]['ADD2']}}{{$SnapShot65[0]['ADD3']}}</p>
                                    </div>
                                    <div class="single-compincorp-address">
                                        <b>Phone</b>
                                        <p><a href="mailto:{{$SnapShot65[0]['EMAIL']}}">{{$SnapShot65[0]['PHONE']}}, {{$SnapShot65[0]['FAX']}}</a></p>
                                    </div>
                                    <div class="single-compincorp-address">
                                        <b>Email</b>
                                        <p><a href="mailto:{{$SnapShot65[0]['EMAIL']}}">{{$SnapShot65[0]['EMAIL']}}</a></p>
                                    </div>
                                    <div class="single-compincorp-address">
                                        <b>Website</b>
                                        <p><a href="{{$SnapShot65[0]['WEBISTE']}}" target="_blank">{{$SnapShot65[0]['WEBISTE']}}</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            
            @if($per_plane == "1")  
                <div class="row mT50">
                    <div class="col-md-6">
                        <div class="comp-stock-sum ">
                            <div class="row">
                                <div class="col-md-12">
                                    <h3>Portfolio Summary</h3>
                                </div>
                            </div>
                            <table class="table comevent-table">
                                <tbody>
                                    <tr>
                                        <th>Record Date</th>
                                        <th>Bonus Ratio</th>
                                    </tr>
                                    @foreach($SnapShot5 as $ss)
                                        <tr>
                                            <td>{{$ss['Compname']}}</td>
                                            <td>{{ round($ss['Holdpercentage'], 2)}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="comp-stock-sum ">
                            <div class="row">
                                <div class="col-md-12">
                                    <h3>Entry Load / Exit Load</h3>
                                </div>
                            </div>
                            <table class="table comevent-table">
                                @if(!empty($SnapShot2))
                                    <tbody>
                                        <tr>
                                            <td>Max Entry Load [%]</td>
                                            <td class="text-right">{{$SnapShot2[0]['MaxEntry']}}</td>
                                        </tr>
                                        <tr>
                                            <td>Entry Remark</td>
                                            <td class="text-right">{{$SnapShot2[0]['Remarks']}}</td>
                                        </tr>
                                        <tr>
                                            <td>Max Exit Load [%]</td>
                                            <td class="text-right">{{$SnapShot2[0]['MaxExit']}}</td>
                                        </tr>
                                        <tr>
                                            <td>Exit Remark</td>
                                            <td class="text-right">{{$SnapShot2[0]['Remarks']}}</td>
                                        </tr>
                                    </tbody>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
                
                <section class="pricing-section sec-pad">
                    <div class="container">
                        <span>PEER CATEGORY COMPARISON </span>
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Scheme Name</th>
                                        <th>NAV  (<i class="fa-solid fa-indian-rupee-sign"></i>) As On<br> {{ isset($SnapShot010[0]['ASonDate']) ? date('d-m-y',strtotime($SnapShot010[0]['ASonDate'])) : 'Not Available' }}</th>
                                        <th>Inception Date</th>
                                        <th>1 Yr (%)</th>
                                        <th>3 Yrs (%)</th>
                                        <th>5 Yrs (%)</th>
                                        <th>Since <br>Inception (%)</th>
                                    </tr>
                                </thead>
                                <tbody id="schemeData">
                                    @if(!empty($SnapShot10))
                                        @foreach($SnapShot10 as $val)
                                            <tr>
                                                <td>{{ $val['S_NAME'] }}</td>
                                                <td>{{ isset($val['NAVRS']) ? round(floatval($val['NAVRS']), 2) : '0.00' }}</td>
                                                <td>{{ date('d-M-y', strtotime($val['INCDate'])) }}</td>
                                                <td>{{ isset($val['1YEARRET']) ? round(floatval($val['1YEARRET']), 2) : '0.00' }}</td>
                                                <td>{{ isset($val['3YEARRET']) ? round(floatval($val['3YEARRET']), 2) : '0.00' }}</td>
                                                <td>{{ isset($val['5YEARRET']) ? round(floatval($val['5YEARRET']), 2) : '0.00' }}</td>
                                                <td>{{ isset($val['INCRET']) ? round(floatval($val['INCRET']), 2) : '0.00' }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- <div class="row mT50">
                    <div class="col-md-6">
                        <div class="news-wrap">
                            <h3 class="title-box">News and Analysis</h3>
                            <div class="single-new">
                                <div class="news-text">
                                    <span>01 Apr</span> 
                                    <p><b class="bold">Transcorp International informs about <br></b>With reference to the SEBI Circular No. SEBI/HO/DDHS/CIR/P/2018/144 date..</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
            @endif

            @if($per_plane == "2")  
                <section class="pricing-section sec-pad">
                    <div class="container">
                        <span>PERFORMANCE</span>
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>PERFORMANCE</th>
                                        <th>1 Wk [%]</th>
                                        <th>1 Mth [%]</th>
                                        <th>3 Mths [%]</th>
                                        <th>6 Mths [%]</th>
                                        <th>1 Yr [%]</th>
                                        <th>3 Yrs [%]</th>
                                        <th>5 Yrs [%]</th>
                                        <th>Since INC [%]</th>
                                    </tr>
                                </thead>
                                <tbody id="schemeData">
                                    <tr>
                                        <td>Scheme Return</td>
                                        @if(!empty($SnapShot3[0]['1WEEKRET']))
                                            <td>{{ round($SnapShot3[0]['1WEEKRET'], 2) }}</td>
                                        @else
                                            <td></td>
                                        @endif
                                        
                                        @if(!empty($SnapShot3[0]['1MONTHRET']))
                                            <td>{{ round($SnapShot3[0]['1MONTHRET'], 2) }}</td>
                                        @else
                                            <td></td>
                                        @endif
                
                                        @if(!empty($SnapShot3[0]['3MONTHRET']))
                                            <td>{{ round($SnapShot3[0]['3MONTHRET'], 2) }}</td>
                                        @else
                                            <td></td>
                                        @endif
                
                                        @if(!empty($SnapShot3[0]['6MONTHRET']))
                                            <td>{{ round($SnapShot3[0]['6MONTHRET'], 2) }}</td>
                                        @else
                                            <td></td>
                                        @endif
                
                                        @if(!empty($SnapShot3[0]['1YEARRET']))
                                            <td>{{ round($SnapShot3[0]['1YEARRET'], 2) }}</td>
                                        @else
                                            <td></td>
                                        @endif
                
                                        @if(!empty($SnapShot3[0]['3YEARRET']))
                                            <td>{{ round($SnapShot3[0]['3YEARRET'], 2) }}</td>
                                        @else
                                            <td></td>
                                        @endif
                
                                        @if(!empty($SnapShot3[0]['5YEARRET']))
                                            <td>{{ round($SnapShot3[0]['5YEARRET'], 2) }}</td>
                                        @else
                                            <td></td>
                                        @endif
                    
                                        @if(!empty($SnapShot3[0]['INCRET']))
                                            <td>{{ round($SnapShot3[0]['INCRET'], 2) }}</td>
                                        @else
                                            <td></td>
                                        @endif
                                    </tr>
                                    <tr>
                                        <td>Category Avg</td>
                                        <td>{{ round($SnapShot4[0]['1WEEKRET'], 2) }}</td>
                                        <td>{{ round($SnapShot4[0]['1MONTHRET'], 2) }}</td>
                                        <td>{{ round($SnapShot4[0]['3MONTHRET'], 2) }}</td>
                                        <td>{{ round($SnapShot4[0]['6MONTHRET'], 2) }}</td>
                                        <td>{{ round($SnapShot4[0]['1YEARRET'], 2) }}</td>
                                        <td>{{ round($SnapShot4[0]['3YEARRET'], 2) }}</td>
                                        <td>{{ round($SnapShot4[0]['5YEARRET'], 2) }}</td>
                                        <td>{{ round($SnapShot4[0]['INCRET'], 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Category Best</td>
                                        @if(!empty($SnapShot6) && isset($SnapShot6[0]))
                                            <td>{{ round($SnapShot6[0]['WeekHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot6[0]['MonthHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot6[0]['3MonthHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot6[0]['6MonthHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot6[0]['1YHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot6[0]['3YHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot6[0]['5YHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot6[0]['INCRETHighRet'], 2) }}</td>
                                        @endif
                                    </tr>
                                    <tr>
                                        <td>Category Worst</td>
                                        @if(!empty($SnapShot7) && isset($SnapShot7[0]))
                                            <td>{{ round($SnapShot7[0]['WeekHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot7[0]['MonthHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot7[0]['3MonthHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot7[0]['6MonthHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot7[0]['1YHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot7[0]['3YHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot7[0]['5YHighRet'], 2) }}</td>
                                            <td>{{ round($SnapShot7[0]['INCRETHighRet'], 2) }}</td>
                                        @endif
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div><br><br>
                    <div class="container">
                        <span>QUARTERLY RETURNS</span>
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Year</th>
                                        <th>Q1</th>
                                        <th>Q2</th>
                                        <th>Q3</th>
                                        <th>Q4</th>
                                    </tr>
                                </thead>
                                <tbody id="schemeData">
                                    @if(!empty($SnapShot8))
                                        @foreach($SnapShot8 as $snapshot)
                                            <tr>
                                                <td>{{ round(floatval($snapshot['YearEnd']), 2) }}</td>
                                                <td>{{ isset($snapshot['QTR1']) ? round(floatval($snapshot['QTR1']), 2) : '0.00' }}</td>
                                                <td>{{ isset($snapshot['QTR2']) ? round(floatval($snapshot['QTR2']), 2) : '0.00' }}</td>
                                                <td>{{ isset($snapshot['QTR3']) ? round(floatval($snapshot['QTR3']), 2) : '0.00' }}</td>
                                                <td>{{ isset($snapshot['QTR4']) ? round(floatval($snapshot['QTR4']), 2) : '0.00' }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div><br><br>
                    <div class="container">
                        <span>ANNUAL RETURNS </span>
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Year</th>
                                        <th>Fund Return</th>
                                        <th>Rank in Category</th>
                                        <th>Category Total</th>
                                    </tr>
                                </thead>
                                <tbody id="schemeData">
                                    @if(!empty($SnapShot9))
                                        @foreach($SnapShot9 as $snapshotv)
                                            <tr>
                                                <td>{{ isset($snapshotv['Year']) ? round(floatval($snapshotv['Year']), 2) : '0.00' }}</td>
                                                <td>{{ isset($snapshotv['FundReturn']) ? round(floatval($snapshotv['FundReturn']), 2) : '0.00' }}</td>
                                                <td>{{ isset($snapshotv['CatRank']) ? round(floatval($snapshotv['CatRank']), 2) : '0.00' }}</td>
                                                <td>{{ isset($snapshotv['CatTotal']) ? round(floatval($snapshotv['CatTotal']), 2) : '0.00' }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div><br><br>
                    <div class="container">
                        <span>PEER CATEGORY COMPARISON </span>
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Scheme Name</th>
                                        <th>NAV  (<i class="fa-solid fa-indian-rupee-sign"></i>) As On<br> {{ isset($SnapShot010[0]['ASonDate']) ? date('d-m-y',strtotime($SnapShot010[0]['ASonDate'])) : 'Not Available' }}</th>
                                        <th>Inception Date</th>
                                        <th>1 Yr (%)</th>
                                        <th>3 Yrs (%)</th>
                                        <th>5 Yrs (%)</th>
                                        <th>Since <br>Inception (%)</th>
                                    </tr>
                                </thead>
                                <tbody id="schemeData">
                                    @if(!empty($SnapShot10))
                                        @foreach($SnapShot10 as $val)
                                            <tr>
                                                <td>{{ $val['S_NAME'] }}</td>
                                                <td>{{ isset($val['NAVRS']) ? round(floatval($val['NAVRS']), 2) : '0.00' }}</td>
                                                <td>{{ date('d-M-y', strtotime($val['INCDate'])) }}</td>
                                                <td>{{ isset($val['1YEARRET']) ? round(floatval($val['1YEARRET']), 2) : '0.00' }}</td>
                                                <td>{{ isset($val['3YEARRET']) ? round(floatval($val['3YEARRET']), 2) : '0.00' }}</td>
                                                <td>{{ isset($val['5YEARRET']) ? round(floatval($val['5YEARRET']), 2) : '0.00' }}</td>
                                                <td>{{ isset($val['INCRET']) ? round(floatval($val['INCRET']), 2) : '0.00' }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div><br>
                    <div class="container">
                        <div class="row">
                            <span>RATIOS</span>
                            <div class="col-md-6">
                                <div class="table-outer">
                                    <table class="pricing-table">
                                        <thead class="table-header">
                                            <tr>
                                                <th>Statistical Ratios</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="schemeData">
                                            <tr>
                                                @if(!empty($SnapShot11) && isset($SnapShot11[0]))
                                                    <td>Standard Deviation [%]	</td>
                                                    <td>{{ round($SnapShot11[0]['STANDARDR'], 2) }}</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                @if(!empty($SnapShot11) && isset($SnapShot11[0]))
                                                    <td>Semi Standard Deviation [%]	</td>
                                                    <td>{{ round($SnapShot11[0]['SEMISTDR'], 2) }}</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                @if(!empty($SnapShot11) && isset($SnapShot11[0]))
                                                    <td>Beta [%]</td>
                                                    <td>{{ round($SnapShot11[0]['BETAR'], 2) }}</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                @if(!empty($SnapShot11) && isset($SnapShot11[0]))
                                                    <td>Sharp Ratio [%]	</td>
                                                    <td>{{ round($SnapShot11[0]['SHARPR'], 2) }}</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                @if(!empty($SnapShot11) && isset($SnapShot11[0]))
                                                    <td>R-Square [%]</td>
                                                    <td>{{ $SnapShot11[0]['RSquare'] }}</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                @if(!empty($SnapShot11) && isset($SnapShot11[0]))
                                                    <td>Expense Ratio [%]	</td>
                                                    <td>{{ $SnapShot11[0]['EXPRATIO'] }}</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                @if(!empty($SnapShot11) && isset($SnapShot11[0]))
                                                    <td>AVG Ratio [%]		</td>
                                                    <td>{{ $SnapShot11[0]['AVGR'] }}</td>
                                                @endif
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="table-outer">
                                    <table class="pricing-table">
                                        <thead class="table-header">
                                            <tr>
                                                <th>Other Ratios</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="schemeData">
                                            <tr>
                                                @if(!empty($SnapShot11) && isset($SnapShot11[0]))
                                                    <td>Jenson Ratio [%]</td>
                                                    <td>{{ $SnapShot11[0]['Jenson'] }}</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                @if(!empty($SnapShot11) && isset($SnapShot11[0]))
                                                    <td>Treynor Ratio [%]		</td>
                                                    <td>{{ $SnapShot11[0]['SEMISTDR'] }}</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                @if(!empty($SnapShot11) && isset($SnapShot11[0]))
                                                    <td>Turnover Ratio [%]	</td>
                                                    <td>{{ $SnapShot11[0]['TREYNORR'] }}</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                @if(!empty($SnapShot11) && isset($SnapShot11[0]))
                                                    <td>FAMA Ratio [%]		</td>
                                                    <td>{{ $SnapShot11[0]['FAMA'] }}</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                @if(!empty($SnapShot11) && isset($SnapShot11[0]))
                                                    <td>SORTINO Ratio [%]	</td>
                                                    <td>{{ $SnapShot11[0]['SORTINO'] }}</td>
                                                @endif
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            @if($per_plane == "3")  
                <section class="pricing-section sec-pad">
                    <div class="container">
                        <div class="row">
                            <span>PERFORMANCE TOP HOLDINGS AS ON {{ date('d-M-Y',strtotime($SnapShot12[0]['INVDATE'])) }}</span>
                            <div class="col-md-6">
                                <div class="table-outer">
                                    <table class="pricing-table">
                                        <thead class="table-header">
                                            <tr>
                                                <th>Company</th>
                                                <th>Instrument</th>
                                                <th>Hold(%)</th>
                                            </tr>
                                        </thead>
                                        <tbody id="schemeData">
                                            @if(!empty($SnapShot12))
                                                @foreach($SnapShot12 as $val12)
                                                    <tr>
                                                        @if($val12['Status'] == "Decrease")
                                                            <td><i class='fas fa-angle-double-down' style='font-size:10px;color:red'></i> {{ $val12['Compname'] }}</td>
                                                        @elseif($val12['Status'] == "Increase")
                                                            <td><i class='fas fa-angle-double-up' style='font-size:10px;color:green'></i> {{ $val12['Compname'] }}</td>
                                                        @else
                                                            <td>{{ $val12['Compname'] }}</td>
                                                        @endif
                                            
                                                        <td>{{ $val12['Instrument'] }}</td>
                                                        <td>{{ round($val12['HoldPer'], 2) }}</td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h2>PORTFOLIO ANALYSIS</h2>
                                <div id="chartContainer" style="height: 300px; width: 100%;"></div><br><br><br>
                                <canvas id="myChart" style="width:100%;max-width:600px"></canvas>
                            </div>
                            <div class="container">
                                <div class="row row p-5">
                                    <div class="col-md-4">
                                        <span>INSTRUMENT BREAK UP</span>
                                        <div class="table-outer">
                                            <table class="pricing-table">
                                                <thead class="table-header">
                                                    <tr>
                                                        <th>As on {{ date('d-M-Y',strtotime($SnapShot12[0]['INVDATE'])) }}</th>
                                                        <th>% Net Assets</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="schemeData">
                                                    @if (!empty($groupedSnapShot13))
                                                        @foreach ($groupedSnapShot13 as $asectType => $groupedVal13)
                                                            <tr>
                                                                <td>{{ $asectType }}</td>
                                                                <td>
                                                                    @foreach ($groupedVal13 as $data)
                                                                        {{ round($data['HOLDPERCENTAGE'], 2) }}
                                                                    @endforeach
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-4 p-3">
                                        <span>Asset Allocation</span>
                                        <div class="table-outer">
                                            <table class="pricing-table">
                                                <thead class="table-header">
                                                    <tr>
                                                        <th>As on  {{ date('d-M-Y',strtotime($SnapShot12[0]['INVDATE'])) }}</th>
                                                        <th>% Net Assets</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="schemeData">
                                                    @if(!empty($SnapShot14))
                                                        @foreach ($SnapShot14 as $SnapShot12val)
                                                            <tr>
                                                                <td>{{ $SnapShot12val['ASSET'] }}</td>
                                                                <td>{{ round($SnapShot12val['HOLDPERCENTAGE'],2) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-4 p-3">
                                        <span>portfolio characteristics</span>
                                        <div class="table-outer">
                                            <table class="pricing-table">
                                                <thead class="table-header">
                                                    <tr>
                                                        <th>As on  {{ date('d-M-Y',strtotime($SnapShot12[0]['INVDATE'])) }}</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody id="schemeData">
                                                    <tr>
                                                        <td>Average Maturity</td>

                                                        @if(!empty($SnapShot15))
                                                            <td>{{ $SnapShot15[0]['AVG_MAT_NUM'] }}</td>
                                                        @endif
                                                    </tr>
                                                    <tr>
                                                        <td>Modified Duration</td>
                                                        <td>{{ $SnapShot15[0]['MOD_DUR_NUM']  }} </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Yield to Maturity</td>
                                                        <td>{{ $SnapShot15[0]['YTM']  }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Portfolio Turnover Ratio</td>
                                                        <td>{{ $SnapShot15[0]['TURNOVER_RATIO'] }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            @if($per_plane == "4")  
                <section class="pricing-section sec-pad">
                    <div class="container">
                        <div class="row row p-5">
                            <div class="col-md-4">
                                <span>INVESTMENT DETAILS</span>
                                <div class="table-outer">
                                    <table class="pricing-table">
                                        <thead class="table-header">
                                            <tr>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="schemeData">
                                            <tr>
                                                <td>Min. Investment (<i class="fa-solid fa-indian-rupee-sign"></i>)</td>
                                                @if(!empty($SnapShot16))
                                                    <td>{{ $SnapShot16[0]['MININVT'] }}</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td>Increm.Investment (<i class="fa-solid fa-indian-rupee-sign"></i>)	</td>
                                                <td>{{ $SnapShot16[0]['INC_INVEST']  }} </td>
                                            </tr>
                                            <tr>
                                                <td>Purchase Cut-off Time(hrs)</td>
                                                <td>{{ $SnapShot16[0]['Pur_Cut_Time']  }}</td>
                                            </tr>
                                            <tr>
                                                <td>Redemption Cut-off Time(hrs)</td>
                                                <td>{{ $SnapShot16[0]['Red_Cut_Time'] }}</td>
                                            </tr>
                                            <tr>
                                                <td>Redemption Time(days)</td>
                                                <td>{{ $SnapShot16[0]['Red_Days'] }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    
                            <div class="col-md-4">
                                <span>PAYOUT</span>
                                <div class="table-outer">
                                    <table class="pricing-table">
                                        <thead class="table-header">
                                            <tr>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="schemeData">
                                            <tr>
                                                <td>Current Scheme</td>
                                                @if(!empty($SnapShot17))
                                                    <td>{{ $SnapShot17[0]['DIV_TYPE'] }}</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td>Other Options</td>
                                                <td> 
                                                    @if(!empty($uniqueDivTypes))
                                                        @foreach ($uniqueDivTypes as $val18)
                                                            <div>{{ $val18['DIV_TYPE'] }}</div>
                                                        @endforeach
                                                    @endif 
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <span>ELIGIBILITY</span>
                                <div class="table-outer">
                                    <table class="pricing-table">
                                        <thead class="table-header">
                                            <tr>
                                                <th>Who is eligible to invest ?</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="schemeData">
                                            <tr>
                                                <td>Repatriable</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div><br><br>
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="strock-info-text">
                                        <h1>FUND OBJECTIVE</h1>
                                        <div class="hmgrntxt mb-3">
                                            <p>{{ $SnapShot16[0]['OBJECTIVE'] }}</p>
                                        </div>
                                    </div>
                                </div>
        
                                <div class="col-md-6">
                                    <span>ASSET ALLOCATION</span>
                                    <div class="table-outer">
                                        <table class="pricing-table">
                                            <thead class="table-header">
                                                <tr>
                                                    <th>As on {{ date('d-M-Y',strtotime($SnapShot12[0]['INVDATE'])) }}</th>
                                                    <th>% Net Assets</th>
                                                </tr>
                                            </thead>
                                            <tbody id="schemeData">
                                                @if (!empty($SnapShot14))
                                                    @foreach ($SnapShot14 as $SnapShot12val)
                                                        <tr>
                                                            <td>{{ $SnapShot12val['ASSET'] }}</td>
                                                            <td>{{ round($SnapShot12val['HOLDPERCENTAGE'],2) }}</td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div><br><br>
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6">
                                    <span>INVESTMENT PATTERN</span>
                                    <div class="table-outer">
                                        <table class="pricing-table">
                                            <thead class="table-header">
                                                <tr>
                                                    <th>Type</th>
                                                    <th>Minimum</th>
                                                    <th>Maximum</th>
                                                </tr>
                                            </thead>
                                            <tbody id="schemeData">
                                                @if(!empty($SnapShot19))
                                                    @foreach ($SnapShot19 as $Snapval19)
                                                        <tr>
                                                            <td>{{ $Snapval19['INVESTMENT'] }}</td>
                                                            <td>{{ round($Snapval19['MININV'],2) }}</td>
                                                            <td>{{ round($Snapval19['MAXINV'],2) }}</td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <span>SYSTEMATIC INVESTMENT PLAN</span>
                                    <div class="table-outer">
                                        <table class="pricing-table">
                                            <thead class="table-header"></thead>
                                            <tbody id="schemeData">
                                                <tr>
                                                    <td>Minimum Investments (<i class="fa-solid fa-indian-rupee-sign"></i>)</td>
                                                    @if(!empty( $SnapShot20[0]['MinimumInvest']))
                                                        <td>{{ $SnapShot20[0]['MinimumInvest'] }}</td>
                                                    @else
                                                        <td></td>
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <td>Additional Investments (<i class="fa-solid fa-indian-rupee-sign"></i>)</td>
                                                    @if(!empty( $SnapShot20[0]['IncrementalInvest']))
                                                        <td>{{ $SnapShot20[0]['IncrementalInvest'] }}</td>
                                                    @else
                                                        <td></td>
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <td>Frequency</td>
                                                    @if(!empty( $SnapShot20[0]['Frequency']))
                                                        <td>{{ $SnapShot20[0]['Frequency'] }}</td>
                                                    @else
                                                        <td></td>
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <td>No.of Cheques	</td>
                                                    @if(!empty( $SnapShot20[0]['NoOFCheques']))
                                                        <td>{{ $SnapShot20[0]['NoOFCheques'] }}</td>
                                                    @else
                                                        <td></td>
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <td>Note</td>
                                                    @if(!empty( $SnapShot20[0]['NOTE']))
                                                        <td>{{ $SnapShot20[0]['NOTE'] }}</td>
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
                </section>
            @endif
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
</div>















  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


  <script src="https://cdn.plot.ly/plotly-latest.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
  <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>

  <script>
document.addEventListener("DOMContentLoaded", function() {  

$('#fund').on('change', function() {
    var idState = this.value;

    $("#category").html(''); // Clear previous options
    $.ajax({
        type: "GET",
        url: 'https://aumsecurities.in/mutual-funds/daily-nav-category',
        data: {
            "fund": idState
        },
        dataType: 'json',
        success: function(res) {
            console.log(res); // Debugging: Inspect the response
            
            if (res.funds) {
                $.each(res.funds, function(key, value) {
                    $("#category").append('<option value="' + value.classcode + '">' + value.className + '</option>');
                });
            } else if (res.error) {
                alert(res.error); // Show error message from server
            }
        },
        error: function(err) {
            console.error('Error fetching data:', err);
            alert('Failed to fetch category list. Please try again later.'); // Show generic error message
        }
    });
});

$('#category').on('change', function() {
    var idState1 = $('#fund').val(); // Get the value of the fund select element
    var idState2 = this.value;

    $.ajax({
        type: "GET",
        url: 'https://aumsecurities.in/mutual-funds/daily-nav-scheme',
        data: {
            "fund": idState1,
            "category": idState2
        },
        dataType: 'json',
        success: function(res) {
            console.log(res); // Debugging: Inspect the response
            
            if (res.scheme) {
                $("#scheme").html(''); // Clear previous options
                $.each(res.scheme, function(key, value) {
                    $("#scheme").append('<option value="' + value.SCHEMECODE + '">' + value.S_NAME + '</option>');
                });
            } else if (res.error) {
                alert(res.error); // Show error message from server
            }
        },
        error: function(err) {
            console.error('Error fetching data:', err);
            alert('Failed to fetch scheme list. Please try again later.'); // Show generic error message
        }
    });
});

});

        
    </script>
<script>
 
 window.onload = function () {
    var chartData = @json($SnapShot13); // Assuming $SnapShot13 contains the data for the pie chart

    // Prepare dataPoints array from chartData
    var dataPoints = [];
    chartData.forEach(function(data) {
        let roundedHoldPercentage = Math.ceil(parseFloat(data.HOLDPERCENTAGE) * 100) / 100;

        dataPoints.push({
            y: roundedHoldPercentage,
            name: data.ASECT_TYPE + " (" + roundedHoldPercentage.toFixed(2) + "%)", // Combining type and percentage
            exploded: false // Initial exploded state
        });
    });

    // Create the chart
    var chart = new CanvasJS.Chart("chartContainer", {
        exportEnabled: true,
        animationEnabled: true,
        title: {
            text: ""
        },
        legend: {
            cursor: "pointer",
            itemclick: explodePie
        },
        data: [{
            type: "pie",
            showInLegend: true,
            toolTipContent: "{name}: <strong>{y}%</strong>",
            indexLabel: "{name} - {y}%",
            dataPoints: dataPoints // Use the dynamically prepared dataPoints array
        }]
    });
    chart.render();

    // Function to handle explode on legend item click
    function explodePie(e) {
        var dataIndex = e.dataPointIndex;
        if (typeof dataPoints[dataIndex].exploded === "undefined" || !dataPoints[dataIndex].exploded) {
            dataPoints[dataIndex].exploded = true;
        } else {
            dataPoints[dataIndex].exploded = false;
        }
        chart.render();
    }
}


</script>
<script>
  // Pass the PHP variable to JavaScript
  var graphResult = @json($graph_result);

  // Extract the labels and data for the chart
  var labels = graphResult.map(function(item) {
    return item.ASECT_TYPE;
  });

  var data = graphResult.map(function(item) {
    return parseFloat(item.HOLDPERCENTAGE);
  });

  // Set the same color for all bars
  var barColor = "rgb(177, 207, 61)";
  var barColors = Array(data.length).fill(barColor);

  new Chart("myChart", {
    type: "bar",
    data: {
      labels: labels,
      datasets: [{
        backgroundColor: barColors,
        data: data
      }]
    },
    options: {
      legend: { display: false },
      title: {
        display: true,
        text: "Asset Allocation"
      }
    }
  });
</script>

<script>
$(document).ready(function() {
      // Event listener for period and raw type select changes
      $('#periodSelect, #rawTypeSelect').change(fetchDataAndCreateChart);

      // Initial data fetch and chart creation
      fetchDataAndCreateChart();

      // Function to fetch data from backend and create/update chart
      function fetchDataAndCreateChart() {
        var period = $('#periodSelect').val();
        var rawType = $('#rawTypeSelect').val();
        var scheme1 = $('#scheme1').val();
        var dateOption = ""; // If needed, set this value

        // AJAX request to fetch data
        $.ajax({
          url: '{{ route("getNavData") }}',
          method: 'GET',
          data: { 
            scheme1: scheme1,
            period: period,
            rawType: rawType,
            dateOption: dateOption
          },
          success: function(response) {
            console.log('AJAX response:', response); // Log the response for debugging

            if (response.error) {
              console.error(response.error);
              return;
            }

            var navData = response.nav;

            if (!navData || navData.length === 0) {
              console.error('No NAV data received');
              return;
            }

            // Extract labels and data for the chart
            var labels = navData.map(function(item) {
              return new Date(item.NAVDATE);
            });

            var data = navData.map(function(item) {
              return parseFloat(item.NAVRS);
            });

            console.log('Chart labels:', labels); // Log labels
            console.log('Chart data:', data); // Log data

            var trace = {
              x: labels,
              y: data,
              type: 'scatter',
              mode: 'lines',
              line: {color: 'rgb(177, 207, 61)'}
            };

            var layout = {
              title: 'NAV Data',
              xaxis: {
                title: 'Date',
                tickformat: '%d-%b-%Y'  // Customize date format
              },
              yaxis: {title: 'NAVRS'}
            };

            Plotly.newPlot('plotlyChart', [trace], layout);
          },
          error: function(xhr, status, error) {
            console.error('Error fetching data:', error);
          }
        });
      }
    });
</script>

@endsection