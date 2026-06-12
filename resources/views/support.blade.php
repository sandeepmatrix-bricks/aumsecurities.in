@extends('layouts.app')
@section('content')
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="active" href="{{ route('support_videos') }}">Support Videos</a></li>
                <li><a href="{{ route('knowledge_base') }}">Knowledge Base</a></li>
                <li><a href="#">Customer Service Forms</a></li>
                <li><a href="#">FAQs</a></li>
            </ul>
        </div>
    </section>
    <section class="header-info-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="heading">
                        <h1>Support Center</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="contact-info-wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="contact-box">
                        <img src="{{asset('public/frontend/images/icons/new/phone.png')}}">
                        <div class="contact-text">
                            <p>Call Us @</p>
                            <a href="tel:+919876543210">+91-9876543210</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="contact-box">
                        <img src="{{asset('public/frontend/images/icons/new/whatsapp.png')}}">
                        <div class="contact-text">
                            <p>Whatsapp</p>
                            <a href="tel:+919876543210">+91-9876543210</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="contact-box">
                        <img src="{{asset('public/frontend/images/icons/new/email.png')}}">
                        <div class="contact-text">
                            <p>Email Us @</p>
                            <a href="mailto:support@nirmalbang.com">support@aum.com</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="contact-box">
                        <img src="{{asset('public/frontend/images/icons/new/whatsapp.png')}}">
                        <div class="contact-text">
                            <p>Backoffice Reports Whatsapp</p>
                            <a href="tel:+919876543210">+91-9876543210</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="list-stock-info-wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="list-stock-box">
                        <h2>Odin Downloads</h2>
                        <div class="single-list-box">
                            <h6><a href="#">Installation Guide</a></h6>
                            <ul>
                                <li><a href="#">ODIN Client</a> </li>
                                <li><a href="#">ODIN Diet</a></li>
                            </ul>
                        </div>
                        <div class="single-list-box">
                            <h6><a href="#">Full Download</a></h6>
                            <ul>
                                <li><a href="#">Odin Client</a></li>
                                <li><a href="#">Odin Diet</a></li>
                            </ul>
                        </div>
                        <div class="single-list-box">
                            <h6><a href="#">Patch Update</a></h6>
                            <ul>
                                <li><a href="#">ODIN Dealer Update</a></li>
                                <li><a href="#">ODIN Diet Update</a></li>
                                <li><a href="#">Client Registry</a></li>
                                <li><a href="#">Diet Registry</a></li>
                                <li><a href="#">Dealer Registry</a></li>
                            </ul>
                        </div>
                        <div class="single-list-box">
                            <h6><a href="#">Supported Files</a></h6>
                            <ul>
                                <li><a href="#">Remote Support</a></li>
                                <li><a href="#">.Net Framework 4.5</a></li>
                                <li><a href="#">How to Change Registered Mail ID</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="list-stock-box">
                        <h2>Installation Guide</h2>
                        <div class="single-list-box">
                            <h6><a href="#">ODIN Diet</a></h6>
                            <ul>
                                <li><a href="#">ODIN Diet Installation</a></li>
                            </ul>
                        </div>
                        <div class="single-list-box">
                            <h6><a href="#">ODIN Client</a></h6>
                            <ul>
                                <li><a href="#">ODIN Client Installation</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="list-stock-box">
                        <h2>Daily Downloads</h2>
                        <div class="single-list-box">
                            <h6><a href="#">Daily Master File</a></h6>
                            <ul>
                                <li><a href="#">Client Master</a></li>
                                <li><a href="#">Diet Master</a></li>
                            </ul>
                        </div>
                        <div class="single-list-box">
                            <h6><a href="#">Daily BhavCopy</a></h6>
                            <ul>
                                <li><a href="#">Client BhavCopy</a></li>
                                <li><a href="#">Diet BhavCopy</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="list-stock-box">
                        <h2>LD Software Download</h2>
                        <div class="single-list-box">
                            <h6><a href="#">LD ADDON Branch and Region</a></h6>
                            <ul>
                                <li><a href="#">Installation Setup</a></li>
                            </ul>
                        </div>
                        <div class="single-list-box">
                            <h6><a href="#">LD ADDON for Franchise / AP Login</a></h6>
                            <ul>
                                <li><a href="#">Installation Setup</a></li>
                            </ul>
                        </div>
                        <div class="single-list-box">
                            <h6><a href="#">LD ADDON RM Login</a></h6>
                            <ul>
                                <li><a href="#">Installation Setup</a></li>
                            </ul>
                        </div>
                        <div class="single-list-box">
                            <h6><a href="#">LD DIET for Franchisee / AP Login</a></h6>
                            <ul>
                                <li><a href="#">Installation Setup</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12 col-xs-12">
                    <div class="list-stock-form-wrap">
                        <h2>Support @ AUM Securities</h2>
                        <div class="tabs-box">
                            <div class="tab-btn-box">
                                <ul class="tab-btns tab-buttons clearfix">
                                    <li class="tab-btn" data-tab="#tab-1">
                                        <h5>Request a callback</h5>
                                    </li>
                                    <li class="tab-btn active-btn" data-tab="#tab-2">
                                        <h5>Raise a Ticket</h5>
                                    </li>
                                </ul>
                            </div>
                            <div class="tabs-content">
                                <div class="tab" id="tab-1" style="display: none;">
                                    <div class="form-wrap">
                                        <form>
                                            <div class="row clearfix">
                                                <div class="form-group col-md-12">
                                                    <input type="text" class="form-control" placeholder="Name">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <input type="text" class="form-control" placeholder="Mobile No">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <input type="text" class="form-control" placeholder="Client Code / Pan No">
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <textarea class="form-control" placeholder="Subject"></textarea>
                                                </div>
                                            </div>
                                            <div class="message-btn">
                                                <button type="submit" class="theme-btn btn-three submit-btn" name="submit-form"><span>Submit</span></button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="tab active-tab" id="tab-2" style="display: block;">
                                    <div class="form-wrap">
                                        <form>
                                            <div class="row clearfix">
                                                <div class="form-group col-md-12">
                                                    <select class="form-control" id="sel2">
                                                        <option>Select Option</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                        <option>3</option>
                                                        <option>4</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <select class="form-control" id="sel1">
                                                            <option>Select Option</option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <input type="text" class="form-control" placeholder="Client Code / Pan No">
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <textarea class="form-control" placeholder="Description"></textarea>
                                                </div>
                                            </div>
                                            <div class="message-btn">
                                                <button type="submit" class="theme-btn btn-three submit-btn" name="submit-form"><span>Submit</span></button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="list-stock-box mT70">
                                <h2>Cyber Attack Complaints</h2>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="list-stock-box">
                                <div class="single-list-box">
                                    <h6><a href="#">Helpline Number</a></h6>
                                    <ul>
                                        <li><a href="tel:022-62738182">022-62738182</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="list-stock-box">
                                <div class="single-list-box">
                                    <h6><a href="#">Email Id</a></h6>
                                    <ul>
                                        <li><a href="mailto:support@aum.com">support@aum.com</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection