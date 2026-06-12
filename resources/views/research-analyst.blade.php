@extends('layouts.app')
@section('title', 'Research Analyst Disclosure | Analyst Certification & Compliance | AUM Securities')

@section('meta_description', 'Access AUM Securities’ Research Analyst disclosure details, including analyst certifications, compliance statements, and investment research standards.')

@section('meta')
    <meta name="description" content="Access AUM Securities’ Research Analyst disclosure details, including analyst certifications, compliance statements, and investment research standards.">
@endsection
@section('content')


<h1 style="margin-top:30px; margin-left:80px;">Research Analyst Services – Market Insights, Reports & Recommendations</h1>

<section class="knowledge-list-wrap">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="open-account-info">
                    <h3><strong>Investor Charter for Research Analysts (RAs)</strong></h3><br>
                    
                    <h5><strong>A. Vision and Mission Statements for Investors</strong></h5><br>
                    <p class="custom-bullet"><strong>Vision:</strong> Empower investors to make informed and secure investment decisions.</p>
                    <p class="custom-bullet"><strong>Mission:</strong> Ensure that every investor has access to appropriate investment products aligned with their needs, can effectively manage and monitor their investments to achieve financial goals, and enjoys overall financial well-being.</p>
                    <br>

                    <h5><strong>B. Business Activities Undertaken by Research Analysts for Investors</strong></h5><br>
                    <p class="custom-bullet">Publish research reports based on comprehensive research activities.</p>
                    <p class="custom-bullet">Provide independent and unbiased views on securities.</p>
                    <p class="custom-bullet">Offer recommendations with transparent disclosure of any financial interests in the recommended securities.</p>
                    <p class="custom-bullet">Base research recommendations on publicly available information and well-founded observations.</p>
                    <p class="custom-bullet">Conduct annual audits to ensure compliance and integrity.</p>
                    <br>

                    <h5><strong>C. Services Provided to Investors (No Indicative Timelines)</strong></h5><br>
                    <p class="custom-bullet">Client Onboarding: Facilitate seamless onboarding of clients.</p>
                    <p class="custom-bullet">Disclosures to Clients:</p>
                    <ul class="custom-ul">
                        <p class="custom-bullet">Distribute research reports and recommendations without discrimination.</p>
                        <p class="custom-bullet">Maintain confidentiality regarding the publication of research reports until they are made public. <a href="https://www.sebi.gov.in/" target="_blank" style="color: #116A9A; text-decoration: underline;">
                                Securities and Exchange Board of India
                            </a></p>
                    </ul>
                    <br>

                    <h5><strong>D. Grievance Redressal Mechanism</strong></h5><br>
                    <p class="custom-bullet">Investors should first approach the concerned Research Analyst with any grievances, ensuring resolution within 30 days.</p>
                    <p class="custom-bullet">If unsatisfied, investors can lodge complaints through SEBI's SCORES portal, a centralized web-based complaints redressal system. SEBI addresses complaints registered via SCORES with the concerned intermediary for timely redressal. SCORES also facilitates tracking the status of complaints.</p>
                    <p class="custom-bullet">For physical complaints, investors may write to:</p>
                    <p class="custom-bullet">
                        <strong>Office of Investor Assistance and Education</strong><br>
                        Securities and Exchange Board of India (SEBI)<br>
                        SEBI Bhavan, Plot No. C4-A, 'G' Block<br>
                        Bandra-Kurla Complex, Bandra (E)<br>
                        Mumbai - 400 051
                    </p>
                    <br>
                    
                    
                    <h5><strong>E. Investor Responsibilities</strong></h5><br>
                    <p><strong>Do's:</strong></p>
                    <ul class="custom-ul">
                        <p class="custom-bullet">Engage only with SEBI-registered Research Analysts.</p>
                        <p class="custom-bullet">Verify the Research Analyst's valid registration certificate.</p>
                        <p class="custom-bullet">Check the SEBI registration number.</p>
                        <p class="custom-bullet">Refer to the list of all SEBI-registered Research Analysts available on the SEBI website.</p>
                        <p class="custom-bullet">Pay attention to disclosures made in research reports before investing.</p>
                        <p class="custom-bullet">Make payments to Research Analysts through banking channels only and retain duly signed receipts detailing the payments.</p>
                        <p class="custom-bullet">Before purchasing securities or applying in public offers, review the research recommendations provided by your Research Analyst.</p>
                        <p class="custom-bullet">Ask relevant questions and clarify doubts with your Research Analyst before acting on recommendations.</p>
                        <p class="custom-bullet">Report to SEBI any Research Analyst offering assured or guaranteed returns.</p>
                    </ul>
                    <p><strong>Don'ts:</strong></p>
                    <ul class="custom-ul">
                        <p class="custom-bullet">Do not provide funds to the Research Analyst for investment purposes.</p>
                        <p class="custom-bullet">Avoid falling prey to enticing advertisements or market rumours.</p>
                        <p class="custom-bullet">Do not be swayed by limited-period discounts, incentives, gifts, etc., offered by Research Analysts.</p>
                        <p class="custom-bullet">Never share your trading and demat account login credentials and passwords with the Research Analyst.</p>
                    </ul>
                    <br>


                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .custom-bullet {
        list-style-type: none;
        position: relative;
        padding-left: 20px;
    }

    .custom-bullet::before {
        content: "•";
        color: #116A9A;
        position: absolute;
        left: 0;
    }

    .table th, .table td {
        vertical-align: middle;
    }

    .custom-ul {
        list-style-type: disc;
        padding-left: 40px;
        margin-bottom: 1rem;
    }

    .custom-ul li {
        margin-bottom: 5px;
    }
</style>

@endsection
