@extends('layouts.app')
@section('title', 'Investor Grievance Redressal | Complaint Resolution | AUM Securities')

@section('meta_description', 'Submit your grievances or complaints related to trading or investment services. AUM Securities ensures transparent and timely redressal through a structured resolution process.')

@section('meta')
    <meta name="description" content="Submit your grievances or complaints related to trading or investment services. AUM Securities ensures transparent and timely redressal through a structured resolution process.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Grievances
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Grievances</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Investor Grievances – Complaint Registration & Support</h1>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'disclaimer' ? 'active' : '' }}" href="{{ route('disclaimer') }}">Disclaimer</a></li>
                <li><a class="{{ Route::currentRouteName() == 'privacy_policy' ? 'active' : '' }}" href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'terms_of_use' ? 'active' : '' }}" href="{{ route('terms_of_use') }}">Terms Of Use</a></li>
                <li><a class="{{ Route::currentRouteName() == 'rules_and_regulations' ? 'active' : '' }}" href="{{ route('rules_and_regulations') }}">Rules & Regulations</a></li>
                <li><a class="{{ Route::currentRouteName() == 'disclosure' ? 'active' : '' }}" href="{{ route('disclosure') }}">Disclosure</a></li>
                <li><a class="{{ Route::currentRouteName() == 'grievances' ? 'active' : '' }}" href="{{ route('grievances') }}">Grievances</a></li>
                <li><a class="{{ Route::currentRouteName() == 'sebi_scores' ? 'active' : '' }}" href="{{ route('sebi_scores') }}">SEBI Scores</a></li>
            </ul>
        </div>
    </section>
    <section class="sec-pad">
        <div class="container">
            <div class="row clearfix">
                
                <div class="col-lg-6 col-md-6 col-sm-12 trading-block">
                    <div class="trading-block-one about-wt-text wow fadeInUp animated" data-wow-delay="600ms"
                        data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box">Grievances</div>
                            <div class="text">
                                <h5><i class="fas fa-people-group"></i> Team</h5><br/>
                                <h5><i class="fa fa-envelope"></i> <a href="mailto:grievances@aumsecurities.in">grievances@aumsecurities.in</a></h5><br/>
                                <h5><i class="fa fa-phone"></i> <a href="tel:022-69396600">022-69396600</a></h5>
                            </div>
                        </div>
                    </div>
                </div>
                
                
                
                <!--<div class="col-lg-6 col-md-6 col-sm-12 trading-block">
                    <div class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
                        data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box">Director</div>
                            <div class="text">
                                <h5><i class="fa fa-user"></i> Hemal Arunbhai Mehta</h5><br/>
                                <h5><i class="fa fa-envelope"></i> <a href="mailto:mehtah@aumsecurities.in">mehtah@aumsecurities.in</a></h5><br/>
                                <h5><i class="fa fa-phone"></i> <a href="tel:8691994231">8691994231</a></h5>
                            </div>
                        </div>
                    </div>
                </div>-->
                
                
                <div class="col-lg-6 col-md-6 col-sm-12 trading-block">
                    <div class="trading-block-one about-wt-text wow fadeInUp animated" data-wow-delay="600ms"
                        data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box">Secretary</div>
                            <div class="text">
                                <h5><i class="fa fa-user"></i> Mihen</h4><br/>
                                <h5><i class="fa fa-envelope"></i> <a href="mailto:mihenhalani@mha-cs.com">mihenhalani@mha-cs.com</a></h5><br/>
                                <h5><i class="fa fa-phone"></i> <a href="tel:02262360279">022-62360279</a></h4>
                            </div>
                        </div>
                    </div>
                </div>
                
                
                <!--<div class="col-lg-6 col-md-6 col-sm-12 trading-block">-->
                <!--    <div class="trading-block-one about-wt-text wow fadeInUp animated" data-wow-delay="600ms"-->
                <!--        data-wow-duration="1500ms">-->
                <!--        <div class="inner-box">-->
                <!--            <div class="icon-box">Compliance Officer</div>-->
                <!--            <div class="text">-->
                <!--                <h5><i class="fa fa-user"></i> Renuka Kale</h5><br/>-->
                <!--                <h5><i class="fa fa-envelope"></i> <a href="mailto:renuka@aumsecurities.in">renuka@aumsecurities.in</a></h5><br/>-->
                <!--                <h5><i class="fa fa-phone"></i> <a href="tel:8879670929">8879670929</a></h5>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
                
                

                
                
                <div class="col-lg-6 col-md-6 col-sm-12 trading-block">
                    <div class="trading-block-one about-wt-text wow fadeInUp animated" data-wow-delay="00ms"
                        data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box">CEO/Director</div>
                            <div class="text">
                                <h5><i class="fa fa-user"></i> Hemal Arunbhai Mehta</h5><br/>
                                <h5><i class="fa fa-envelope"></i> <a href="mailto:mehtah@aumsecurities.in">mehtah@aumsecurities.in</a></h5><br/>
                                <h5><i class="fa fa-phone"></i> <a href="tel:8691994231">8691994231</a></h5>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
    
    <style>
        .text h5 a
        {
            color: #116a9a;
        }
    </style>
@endsection