@extends('layouts.app')
@section('title', 'Our Founders – Leadership & Vision Behind AUM Securities')

@section('meta_description', 'Leadership profile highlighting the founders of AUM Securities, their market experience, core values, and strategic vision shaping the company’s growth journey.')

@section('meta')
    <meta name="description" content="Leadership profile highlighting the founders of AUM Securities, their market experience, core values, and strategic vision shaping the company’s growth journey.">
@endsection

<style>
/*.contact-block {*/
/*    margin-bottom: 20px;*/
/*}*/

/*.contact-box {*/
/*    display: block;*/
/*    text-align: center;*/
/*    background: #fff;*/
/*    padding: 20px;*/
/*    border-radius: 10px;*/
/*    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);*/
/*    transition: all 0.3s ease-in-out;*/
/*}*/

/*.contact-box:hover {*/
/*    box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);*/
/*    transform: translateY(-5px);*/
/*}*/

/*.contact-box .inner-box {*/
/*    display: flex;*/
/*    flex-direction: column;*/
/*    align-items: center;*/
/*}*/

/*.contact-box .icon-box {*/
  
/*    margin-bottom: 10px;*/
/*}*/

/*.contact-box .icon-box img {*/
/*    width: 100%;*/
/*    height: 350px;*/
/*}*/

/*.contact-box p strong {*/
/*    color: black !important;*/
/*    text-decoration: none;*/
/*}*/

/*.contact-box a {*/
/*    text-decoration: none; */
/*    color: inherit; */
/*}*/

  .team-section {
      /*background: linear-gradient(90deg, #1C6A9D 0%, #7A356B 98%) !important;*/
      background:white !important;
      padding: 40px 20px 20px !important;
      text-align: center !important;
      position: relative !important;
      z-index: 1 !important;
    }

    .team-section h2 {
      margin: 0 !important;
      color: #116a9a !important;
      font-weight: 600 !important;
      font-size: 45px !important;
    }

  
    .team-bg-half {
      background:white !important;
      height: 150px !important;
      width: 100% !important;
      margin-top: -20px !important; 
      z-index: 0 !important;
    }

    .team-container {
      display: flex !important;
      justify-content: center !important;
      gap: 30px !important;
      flex-wrap: wrap !important;
      margin: -100px auto 50px !important; 
      padding: 0 20px !important;
      max-width: 1200px !important;
      position: relative !important;
      z-index: 2 !important;
    }

    .team-member {
      padding: 20px !important;
      border-radius: 10px !important;
      text-align: center !important;
      max-width: 250px !important;
      width: 100% !important;
  
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05) !important;
      transition: transform 0.3s ease, box-shadow 0.3s ease !important;
    }

    .team-member:hover {
      transform: scale(1.05) !important;
      box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1) !important;
    }

    .team-member img {
      width: 200px !important;
      height: 200px !important;
      border-radius: 50% !important;
      object-fit: cover !important;
      margin-bottom: 10px !important;
    }

    .team-member h3 {
      margin: 10px 0 5px !important;
      font-size: 18px !important;
    }

    .team-member p {
      font-size: 14px !important;
      color: #111 !important;
      margin: 0 !important;
    }

    @media (max-width: 768px) {
      .team-container {
        /*flex-direction: column !important;*/
        align-items: center !important;
        margin-top: -80px !important;
      }
      .team-bg-half {
        height: 120px !important;
      }
      
    }

</style>
@section('content')



    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					Our Founders
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>Our Founders</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>

<h1 style="margin-top:30px; margin-left:80px;">Meet the Founders of AUM Securities</h1>

<!--<section class="knowledge-list-wrap">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="col-12">-->
<!--                <div class="open-account-info">-->
<!--                    <h3>Our Founders</h3><br><br>-->

<!--                     <div class="row"> -->
<!--                        <div class="col-lg-4 col-md-6 col-sm-12 contact-block">-->
<!--                            <a href="https://openaccount.aumsecurities.in" class="contact-box">-->
<!--                                <div class="inner-box">-->
<!--                                    <div class="icon-box" style="width:none !important; height:none !important;">-->
<!--                                        <img src="{{ asset('public/frontend/images/team/kamal-sir.jpg') }}" alt="Email Icon">-->
<!--                                    </div>-->
<!--                                    <p><strong>Mr. Kamal Parekh</strong></p>-->
<!--                                    <h6>CEO</h6>-->
<!--                                </div>-->
<!--                            </a>-->
<!--                        </div>-->
                    
<!--                        <div class="col-lg-4 col-md-6 col-sm-12 contact-block">-->
<!--                            <a href="mailto:support@aumsecurities.in" class="contact-box">-->
<!--                                <div class="inner-box">-->
<!--                                    <div class="icon-box">-->
<!--                                        <img src="{{ asset('public/frontend/images/team/hemal-mehta.jpg') }}" alt="Email Icon">-->
<!--                                    </div>-->
<!--                                    <p><strong>Mr. Hemal Mehta</strong></p>-->
<!--                                    <h6>Managing Director</h6>-->
<!--                                </div>-->
<!--                            </a>-->
<!--                        </div>-->
                    
<!--                        <div class="col-lg-4 col-md-6 col-sm-12 contact-block">-->
<!--                            <a href="mailto:helpdesk@aumsecurities.in" class="contact-box">-->
<!--                                <div class="inner-box">-->
<!--                                    <div class="icon-box">-->
<!--                                        <img src="{{ asset('public/frontend/images/team/mamraj-yogi-sir.jpeg') }}" alt="Email Icon">-->
<!--                                    </div>-->
<!--                                    <p><strong>Mr. Mamraj Yogi</strong></p>-->
<!--                                    <h6>Director</h6>-->
<!--                                </div>-->
<!--                            </a>-->
<!--                        </div>-->
                    
                        
<!--                    </div> -->


<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<div class="team-section">
    <h2>Our Founders</h2>
  </div>

  <div class="team-bg-half"></div>

  <div class="team-container">
    <div class="team-member">
      <img src="public/frontend/images/Vimal_Mehta.png" alt="Fred Morrison" />
      <h3><strong>Mr. Vimal Mehta</strong></h3>
      <p>Designated Director</p>
    </div>
    <div class="team-member">
      <img src="public/frontend/images/Mamraj aum.webp" alt="Jen Smith" />
      <h3><strong>Mr. Hemal Mehta</strong></h3>
      <p>Managing Director</p>
    </div>
    <div class="team-member">
      <img src="public/frontend/images/hemal aum.webp" alt="Rosie Swanson" />
      <h3><strong>Mr. Mamraj Yogi</strong></h3>
      <p>Director</p>
    </div>
  </div>

@endsection
