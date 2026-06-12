@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Support Videos
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a href="{{ route('support') }}">Support Center</a></li>
                            <li><a href="javascript:void(0);">Support Videos</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="video-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="custom-tabs-box">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">Beyond App Demo</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">ODIN Diet</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">ODIN Aero <span class="new-flag">New</span></button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#tab4" type="button" role="tab" aria-controls="contact" aria-selected="false">Stock Pledging <span class="new-flag">New</span></button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#tab5" type="button" role="tab" aria-controls="contact" aria-selected="false">KYC Support <span class="new-flag">New</span></button>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="big-video-box">
                                        <a href="https://www.youtube.com/watch?v=msL5Ou3_EZI" data-fancybox="gallery">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}" />
                                            <i class="fa fa-circle-play" aria-hidden="true"></i>
                                        </a>
                                        <div class="big-video-text">
                                            <h3>Beyond Pro Overview</h3>
                                            <p>Oct 11, 2023</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="video-img-list">
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Beyond Pro Overview</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>How to transfer Funds?</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>TOTP Authentication</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>How to authenticate a password?</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>How to place an order?</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="big-video-box">
                                        <a href="https://www.youtube.com/watch?v=msL5Ou3_EZI" data-fancybox="gallery">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}" />
                                            <i class="fa fa-circle-play" aria-hidden="true"></i>
                                        </a>
                                        <div class="big-video-text">
                                            <h3>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h3>
                                            <p>Oct 11, 2023</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="video-img-list">
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="big-video-box">
                                        <a href="https://www.youtube.com/watch?v=msL5Ou3_EZI" data-fancybox="gallery">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}" />
                                            <i class="fa fa-circle-play" aria-hidden="true"></i>
                                        </a>
                                        <div class="big-video-text">
                                            <h3>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h3>
                                            <p>Oct 11, 2023</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="video-img-list">
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab4" role="tabpanel" aria-labelledby="contact-tab">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="big-video-box">
                                        <a href="https://www.youtube.com/watch?v=msL5Ou3_EZI" data-fancybox="gallery">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}" />
                                            <i class="fa fa-circle-play" aria-hidden="true"></i>
                                        </a>
                                        <div class="big-video-text">
                                            <h3>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h3>
                                            <p>Oct 11, 2023</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="video-img-list">
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab5" role="tabpanel" aria-labelledby="contact-tab">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="big-video-box">
                                        <a href="https://www.youtube.com/watch?v=msL5Ou3_EZI" data-fancybox="gallery">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}" />
                                            <i class="fa fa-circle-play" aria-hidden="true"></i>
                                        </a>
                                        <div class="big-video-text">
                                            <h3>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h3>
                                            <p>Oct 11, 2023</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="video-img-list">
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                        <div class="single-video">
                                            <img src="{{asset('public/frontend/images/video.jpg')}}">
                                            <div class="single-video-text">
                                                <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                                <p>Oct 11, 2023</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection