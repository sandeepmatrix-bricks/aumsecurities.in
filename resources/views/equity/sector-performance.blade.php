@extends('layouts.app')
@section('title', 'Sector-Wise Stocks, Market Trends, Performance & Analysis – AUM Securities')

@section('meta_description', 'Track sector-wise stock performance, compare market trends, and analyze top-performing sectors with detailed insights from AUM Securities. Make smarter, data-driven investment decisions.')

@section('meta')
    <meta name="description" content="Track sector-wise stock performance, compare market trends, and analyze top-performing sectors with detailed insights from AUM Securities. Make smarter, data-driven investment decisions.">
@endsection
@section('content')
<style>
.heading {
    position: relative;
    display: block;
    line-height: 1;
    font-size: 20px;
    font-weight: 700;
    margin: 4px 0px;
    color: #116a9a;
}

</style>

    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				 <h1 class="breadcrumb-text heading">
                        Equity- Sector Performance 
                    </h1>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a href="{{ route('equity') }}">Equity</a></li>
    						<li><a>Sector Performance</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    
   
    
    <section class="discription" style="background: #f1f1f1">
        
         <h2 style="margin-bottom:30px; margin-left:80px;">Sector Wise Performance – NSE & BSE Sector Market Trends</h2>
         
        <div class="container">
            <p>Stay ahead of the trend and the pace of the market by exploring the in-depth reports of <b>sector-wise stock</b> performance by AUM securities. Our curated analysis helps you spot emerging trends, compare industry leaders, and identify opportunities across the market. From tracking your momentum to diversifying your portfolio, this is your one-stop hub for smart, sector-based investing.  </p>
        </div>
    </section>
    <section class="trading-section sec-pad invest-guru-sec">
        
    	<div class="container">
    	    <div class="row">
        	    <div class="col-lg-6 col-md-6 col-sm-6 trading-block">
            		<div class="sec-title light mb-3">
            			<h2><span>NSE</span></h2>
            		</div>
            		<div class="row clearfix investing-guru" id="nse_sector_data_container">
            			
            			
            		</div>
            	</div>
            	<div class="col-lg-6 col-md-6 col-sm-6 trading-block">
            		<div class="sec-title light mb-3">
            			<h2><span>BSE</span></h2>
            		</div>
            		<div class="row clearfix investing-guru" id="bse_sector_data_container">
            			
            			
            		</div>
            	</div>
            </div>
    	</div>
    </section>
    <section class="CTA-sec">
        <div class="container">
            <div class="row">
                <h4>Get in touch with our expert financial advisors for your investment and insurance requirements.</h4>
                <h4><img src="{{asset('public/frontend/images/investguru/telephone.png')}}"/>Number: +91 8355843430</h4>
                <h4><img src="{{asset('public/frontend/images/investguru/big-envelope.png')}}"/>Support Email: info@aumsecurities.in</h4>
            </div>
        </div>
    </section>
  
 <section class="faq-section">
<div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
            <div class="accordion" id="riskFaqs">

     


<!-- Q3 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingThree">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
            What is sector-wise stock performance and why does it matter?
        </button>
    </h2>
    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Sector-wise performance refers to the analysis of how different industry sectors, like technology, healthcare, finance, etc., perform overall in the share market during a particular period. Understanding this helps investors identify which sectors are driving market trends and where growth opportunities lie.
            <br><br>
            • It highlights the strengths and weaknesses of various sectors in terms of returns and market behaviour. <br>
            • Helps diversify portfolios by spreading investments across well-performing sectors. <br>
            • Enables investors to anticipate market cycles and economic shifts by tracking sector trends. <br>
            • Facilitates targeted investment strategies based on sector growth potential.  
            <br><br>
            AUM Securities offers detailed reports and insights on sector-wise stock performance to help investors make informed choices.
        </div>
    </div>
</div>

<!-- Q4 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingFour">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
            How is sector-wise stock classification done?
        </button>
    </h2>
    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Sector-wise stock classification involves grouping companies based on their primary business activities or the industry they operate in. This categorisation is essential for analysing sector-specific trends.
            <br><br>
            • Companies are classified according to standardised frameworks like the Global Industry Classification Standard (GICS). <br>
            • Each stock is assigned to a sector based on revenue sources and business operations. <br>
            • This classification helps benchmark sector performance against overall market indices. <br>
            • Allows investors to compare companies within the same industry effectively.  
            <br><br>
            AUM Securities utilises reliable classification methods to provide clear sector-based investment guidance.
        </div>
    </div>
</div>

<!-- Q5 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingFive">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
            How frequently is equity sector performance data updated?
        </button>
    </h2>
    <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Equity sector performance data is typically updated regularly to reflect the latest market conditions and provide accurate insights.
            <br><br>
            • Most data providers update sector performance daily alongside stock market trading hours. <br>
            • Some platforms also offer real-time or intraday updates during market hours. <br>
            • Periodic reports, such as weekly, monthly, or quarterly summaries, give deeper performance analysis. <br>
            • Frequent updates ensure investors can react promptly to market changes.  
            <br><br>
            AUM Securities ensures timely updates on sector performance data, supporting swift investment decisions.
        </div>
    </div>
</div>

<!-- Q6 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingSix">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
            Can sector performance help in making better investment decisions?
        </button>
    </h2>
    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Yes, analysing sector performance is crucial for making more strategic investment choices.
            <br><br>
            • It helps identify emerging sectors with high growth potential. <br>
            • Allows investors to reduce risk by avoiding underperforming or volatile sectors. <br>
            • Supports tactical asset allocation by shifting focus to sectors showing strength. <br>
            • Provides a broader market perspective beyond individual stock performance.  
            <br><br>
            AUM Securities leverages sector performance insights to guide clients in optimising their investment portfolios.
        </div>
    </div>
</div>

<!-- Q7 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingSeven">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
            Are there alerts available for changing trends in sector performance?
        </button>
    </h2>
    <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Many financial services now offer alert systems to keep investors informed about shifts in sector performance.
            <br><br>
            • Alerts notify investors of sudden gains or declines in specific sectors. <br>
            • They help track momentum changes and market sentiment shifts. <br>
            • Customised alerts can be set based on performance thresholds or technical indicators. <br>
            • Timely notifications enable proactive portfolio adjustments.  
            <br><br>
            AUM Securities provides advanced alert services to keep investors ahead of market trends.
        </div>
    </div>
</div>

<!-- Q8 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingEight">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
            How is sector risk or volatility measured?
        </button>
    </h2>
    <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            Sector risk or volatility reflects the degree of variation in sector returns and is a key factor in investment decisions.
            <br><br>
            • Volatility is often measured using statistical metrics like standard deviation or beta. <br>
            • Beta compares sector movements relative to the overall market, indicating sensitivity. <br>
            • High-volatility sectors may offer higher returns but come with increased risk. <br>
            • Risk assessment helps investors balance portfolio stability with growth opportunities.  
            <br><br>
            AUM Securities offers comprehensive risk analysis tools that evaluate sector volatility to assist investors in managing their exposure.
        </div>
    </div>
</div>







      

    </div>
</div>
 </section>
    <script>
		document.addEventListener("DOMContentLoaded", function() {
		    const nse_sector_data_container = document.getElementById('nse_sector_data_container');
		    const bse_sector_data_container = document.getElementById('bse_sector_data_container');
			
			
			function fetch_nse_sector_list() 
			{
				let nse_api_url;
		
				nse_api_url = `https://stock.accordwebservices.com/NSEStock/GetIndexList?ExCode=NE83D51S&IndexCode=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				fetch(nse_api_url)
				.then(response => response.json())
				.then(data => {
					const list_nse_sector = data.Table;
					
					if(list_nse_sector.length > 0)
	                {
						const nseSectorHTML = list_nse_sector.map(list_nse_sector_ind => {
						    
						    const nse_generate_slug = (text) => {
                                return text.toString().toLowerCase()
                                    .replace(/\s+/g, '-')           
                                    .replace(/[^\w\-]+/g, '')       
                                    .replace(/\-\-+/g, '-')         
                                    .replace(/^-+/, '')             
                                    .replace(/-+$/, '');            
                            };
            
                            const nse_base_url = "{{ url('/') }}";
                            const nse_slug = nse_generate_slug(list_nse_sector_ind.INDICES);
                            
                            const nse_sector_performance_url = `${nse_base_url}/list-sector-performance/NSE/${nse_slug}`;
						    
						    return `
								<div class="col-lg-12 col-md-12 col-sm-12 trading-block">
                    				<a href="${nse_sector_performance_url}" class="trading-block-one bbox-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                    					<div class="inner-box">
                    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
                    							${list_nse_sector_ind.INDICES}
                    						</div>
                    					</div>
                    				</a>
                    			</div>
                            `;
                        }).join('');
		
						nse_sector_data_container.innerHTML = nseSectorHTML;
	                }
	                else
	                {
	                    nse_sector_data_container.innerHTML = `<div class="col-lg-12 col-md-12 col-sm-12 trading-block">
                                                    				<a href="javascript:void(0);" class="trading-block-one bbox-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                                                    					<div class="inner-box">
                                                    						<div class="icon-box text-center">No Data Found!</div>
                                                    					</div>
                                                    				</a>
                                                    			</div>`;
	                }
				})
				.catch(error => {
					console.error('Error fetching data:', error);
				});
			}
			
			
			function fetch_bse_sector_list() 
			{
				let bse_api_url;
		
				bse_api_url = `https://stock.accordwebservices.com/BSEStockXV/GetIndexList?ExCode=BE49H6S&IndexCode=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				fetch(bse_api_url)
				.then(response => response.json())
				.then(data => {
					const list_bse_sector = data.Table;
					
					if(list_bse_sector.length > 0)
	                {
						const bseSectorHTML = list_bse_sector.map(list_bse_sector_ind => {
						    
						    const bse_generate_slug = (text) => {
                                return text.toString().toLowerCase()
                                    .replace(/\s+/g, '-')           
                                    .replace(/[^\w\-]+/g, '')       
                                    .replace(/\-\-+/g, '-')         
                                    .replace(/^-+/, '')             
                                    .replace(/-+$/, '');            
                            };
            
                            const bse_base_url = "{{ url('/') }}";
                            const bse_slug = bse_generate_slug(list_bse_sector_ind.INDICES);
                            
                            const bse_sector_performance_url = `${bse_base_url}/list-sector-performance/BSE/${bse_slug}`;
						    
						    return `
								<div class="col-lg-12 col-md-12 col-sm-12 trading-block">
                    				<a href="${bse_sector_performance_url}" class="trading-block-one bbox-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                    					<div class="inner-box">
                    						<div class="icon-box"><img src="{{asset('public/frontend/images/money.png')}}" alt="">
                    							${list_bse_sector_ind.INDICES}
                    						</div>
                    					</div>
                    				</a>
                    			</div>
                            `;
                        }).join('');
		
						bse_sector_data_container.innerHTML = bseSectorHTML;
	                }
	                else
	                {
	                    bse_sector_data_container.innerHTML = `<div class="col-lg-12 col-md-12 col-sm-12 trading-block">
                                                    				<a href="javascript:void(0);" class="trading-block-one bbox-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                                                    					<div class="inner-box">
                                                    						<div class="icon-box text-center">No Data Found!</div>
                                                    					</div>
                                                    				</a>
                                                    			</div>`;
	                }
				})
				.catch(error => {
					console.error('Error fetching data:', error);
				});
			}
		
			fetch_nse_sector_list();
			
			fetch_bse_sector_list();
		});
	</script>
@endsection