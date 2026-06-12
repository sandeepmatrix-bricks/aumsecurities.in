@extends('layouts.app')
@section('title', 'Support Center – Get Help with Trading & Investments | AUM Securities')

@section('meta_description', 'Need assistance with trading or investing? AUM Securities’ Support Center provides quick solutions for account services, technical issues, platform guidance, and compliance help.')

@section('meta')
    <meta name="description" content="Need assistance with trading or investing? AUM Securities’ Support Center provides quick solutions for account services, technical issues, platform guidance, and compliance help.Need assistance with trading or investing? AUM Securities’ Support Center provides quick solutions for account services, technical issues, platform guidance, and compliance help.">
@endsection
<style>
.contact-block {
    margin-bottom: 20px;
}

.contact-box {
    display: block;
    text-align: center;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease-in-out;
}

.contact-box:hover {
    box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
    transform: translateY(-5px);
}

.contact-box .inner-box {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.contact-box .icon-box {
    width: 50px;
    height: 50px;
    margin-bottom: 10px;
}

.contact-box .icon-box img {
    width: 100%;
    height: auto;
}

.contact-box p strong {
    color: black !important;
    text-decoration: none; /* Prevents underline */
}

.contact-box a {
    text-decoration: none; /* Ensures the entire box does not get underlined */
    color: inherit; /* Prevents default blue link color */
}


</style>
@section('content')



    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					Support Center
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>Support Center</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    
    
    <h1 style="margin-top:30px; margin-left:80px;">Support Center</h1>

<section class="knowledge-list-wrap">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="open-account-info">
                    <h3>Contact Information</h3><br><br>

                     <div class="row"> <!-- Add this wrapper -->
                        <div class="col-lg-4 col-md-6 col-sm-12 contact-block">
                            <a href="https://openaccount.aumsecurities.in" class="contact-box">
                                <div class="inner-box">
                                    <div class="icon-box">
                                        <img src="{{ asset('public/frontend/images/icons/add-account.png') }}" alt="Email Icon">
                                    </div>
                                    <p><strong>Open Account</strong></p>
                                    <h6>openaccount@aumsecurities.in</h6>
                                </div>
                            </a>
                        </div>
                    
                        <div class="col-lg-4 col-md-6 col-sm-12 contact-block">
                            <a href="mailto:support@aumsecurities.in" class="contact-box">
                                <div class="inner-box">
                                    <div class="icon-box">
                                        <img src="{{ asset('public/frontend/images/icons/support_1.png') }}" alt="Email Icon">
                                    </div>
                                    <p><strong>Support</strong></p>
                                    <h6>support@aumsecurities.in</h6>
                                </div>
                            </a>
                        </div>
                    
                        <div class="col-lg-4 col-md-6 col-sm-12 contact-block">
                            <a href="mailto:helpdesk@aumsecurities.in" class="contact-box">
                                <div class="inner-box">
                                    <div class="icon-box">
                                        <img src="{{ asset('public/frontend/images/icons/file_1.png') }}" alt="Email Icon">
                                    </div>
                                    <p><strong>Complaints</strong></p>
                                    <h6>helpdesk@aumsecurities.in</h6>
                                </div>
                            </a>
                        </div>
                    
                        <div class="col-lg-4 col-md-6 col-sm-12 contact-block">
                            <a href="mailto:escalate@aumsecurities.in" class="contact-box">
                                <div class="inner-box">
                                    <div class="icon-box">
                                        <img src="{{ asset('public/frontend/images/icons/escalation_1.png') }}" alt="Email Icon">
                                    </div>
                                    <p><strong>Escalations</strong></p>
                                    <h6>escalate@aumsecurities.in</h6>
                                </div>
                            </a>
                        </div>
                    
                        <div class="col-lg-4 col-md-6 col-sm-12 contact-block">
                            <a href="mailto:info@aumsecurities.in" class="contact-box">
                                <div class="inner-box">
                                    <div class="icon-box">
                                        <img src="{{ asset('public/frontend/images/icons/enquiry.png') }}" alt="Email Icon">
                                    </div>
                                    <p><strong>General Enquiry</strong></p>
                                    <h6>info@aumsecurities.in</h6>
                                </div>
                            </a>
                        </div>
                    
                        <div class="col-lg-4 col-md-6 col-sm-12 contact-block">
                            <a href="mailto:openings@aumsecurities.in" class="contact-box">
                                <div class="inner-box">
                                    <div class="icon-box">
                                        <img src="{{ asset('public/frontend/images/icons/job_1.png') }}" alt="Email Icon">
                                    </div>
                                    <p><strong>Apply for a Job</strong></p>
                                    <h6>openings@aumsecurities.in</h6>
                                </div>
                            </a>
                        </div>
                    
                        <div class="col-lg-4 col-md-6 col-sm-12 contact-block">
                            <a href="tel:02269396600" class="contact-box">
                                <div class="inner-box">
                                    <div class="icon-box">
                                        <img src="{{ asset('public/frontend/images/icons/contact-mail.png') }}" alt="Phone Icon">
                                    </div>
                                    <p><strong>Contact Us</strong></p>
                                    <h6>022-69396600</h6>
                                </div>
                            </a>
                        </div>
                    </div> <!-- Close the row wrapper -->


                </div>
            </div>
        </div>
    </div>
</section>


@endsection
