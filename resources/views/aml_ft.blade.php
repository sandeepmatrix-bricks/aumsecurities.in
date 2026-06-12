@extends('layouts.app')
@section('title', 'AML & CFT Policy – Anti-Money Laundering Guidelines | AUM Securities')

@section('meta_description', 'Read AUM Securities’ Anti-Money Laundering (AML) and Counter Financing of Terrorism (CFT) policy outlining preventive measures and regulatory compliance standards.')

@section('meta')
    <meta name="description" content="Read AUM Securities’ Anti-Money Laundering (AML) and Counter Financing of Terrorism (CFT) policy outlining preventive measures and regulatory compliance standards.">
@endsection
@section('content')


    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        AML & CFT Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>AML & CFT Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">AML–CFT Policy – Anti-Money Laundering & Counter-Terrorist Financing Standards</h1>

    <section class="intervalmenus">
        <div class="container">
            <ul>
                
                <li><a class="{{ Route::currentRouteName() == 'policies_and_procedures' ? 'active' : '' }}" href="{{ route('policies_and_procedures') }}">Policy & Procedures</a></li>
                <li><a class="{{ Route::currentRouteName() == 'privacy_policy' ? 'active' : '' }}" href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'client_acceptance_policy' ? 'active' : '' }}" href="{{ route('client_acceptance_policy') }}">Client Acceptance Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'client_code_modification_policy' ? 'active' : '' }}" href="{{ route('client_code_modification_policy') }}">Client Code Modification Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'inactive_trading_account_policy' ? 'active' : '' }}" href="{{ route('inactive_trading_account_policy') }}">Inactive Trading Account Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'sorm_policy' ? 'active' : '' }}" href="{{ route('sorm_policy') }}">SORM Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'pre_funded_policy' ? 'active' : '' }}" href="{{ route('pre_funded_policy') }}">Pre Funded Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'risk_management_policy' ? 'active' : '' }}" href="{{ route('risk_management_policy') }}">Risk Management Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'voluntary_freeze_policy' ? 'active' : '' }}" href="{{ route('voluntary_freeze_policy') }}">Voluntary Freeze Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'kyc_aml_policy' ? 'active' : '' }}" href="{{ route('kyc_aml_policy') }}">KYC AML Policy</a></li>
                
                <li><a class="{{ Route::currentRouteName() == 'refund_policy' ? 'active' : '' }}" href="{{ route('refund_policy') }}">Refund Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'aml.cmf' ? 'active' : '' }}" href="{{ route('aml.cmf') }}">AML & CFT Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'surveillance.policy' ? 'active' : '' }}" href="{{ route('surveillance.policy') }}">Surveillance Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'good.till.cancelled' ? 'active' : '' }}" href="{{ route('good.till.cancelled') }}">Good till Cancelled Policy</a></li>
            </ul>
        </div>
    </section>
    
    
<section class="knowledge-list-wrap">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="open-account-info">
                    <h3><strong>Anti-Money Laundering (AML) and Combating the Financing of Terrorism (CFT) Policy</strong></h3><br>
                    
                    <h5><strong>1. Introduction</strong></h5><br>
                    <p>
                        AUM Securities Private Limited ("the Company") is committed to upholding the highest standards of integrity and transparency in all its operations. In adherence to the provisions of the Prevention of Money Laundering Act, 2002 (PMLA), the guidelines issued by the Securities and Exchange Board of India (SEBI), and other applicable regulatory requirements, the Company has formulated this policy to effectively prevent and mitigate the risks associated with money laundering and terrorist financing.<br><br>
                        This PMLA Policy sets forth specific parameters for the classification of clients into the category of Clients of Special Category (CSC), which includes, but is not limited to, Politically Exposed Persons (PEPs), Non-Resident Indians (NRIs), High Net-Worth Individuals (HNIs), and clients with a known dubious reputation. The policy further incorporates the additional requirements and obligations prescribed by SEBI with respect to Clients of Special Category.<br><br>
                        Additionally, this policy outlines the procedures prescribed under SEBI and PMLA guidelines for the freezing of funds, financial assets, or economic resources of individuals or entities identified as posing a threat under applicable sanctions or enforcement actions.
                    
                    </p><br>

                    <h5><strong>2. Objectives</strong></h5><br>
                    <p class="custom-bullet">To establish a robust framework for detecting and preventing money laundering and terrorist financing activities.</p>
                    <p class="custom-bullet">To ensure compliance with all applicable laws, regulations, and guidelines issued by SEBI and other regulatory authorities.</p>
                    <p class="custom-bullet">To safeguard the Company's reputation and protect its stakeholders from the risks associated with money laundering and terrorist financing.</p>
                    <br>

                    <h5><strong>3. Scope</strong></h5><br>
                    <p>This policy applies to all employees, directors, and associated persons of the Company, including those engaged in:</p>
                        <p class="custom-bullet custom-ul">Securities trading</p>
                        <p class="custom-bullet custom-ul">Investment advisory services</p>
                        <p class="custom-bullet custom-ul">Portfolio management</p>
                        <p class="custom-bullet custom-ul">Research and analysis</p>
                        <p class="custom-bullet custom-ul">Compliance and audit functions</p>
                    <br>
                    
                    <h5><strong>4. Key Provisions</strong></h5><br>
                    
                    <p class="custom-ul"><strong>4.1 Customer Due Diligence (CDD)</strong></p>
                    
                    <p class="custom-ul">The Company shall implement a risk-based approach to Customer Due Diligence (CDD), including:</p><br>
                        <p class="custom-bullet custom-ul1">Obtaining and verifying the identity of clients using reliable, independent source documents.</p>
                        <p class="custom-bullet custom-ul1">Identifying and verifying the beneficial ownership of clients.</p>
                        <p class="custom-bullet custom-ul1">Understanding the nature and purpose of the business relationship</p>
                        <p class="custom-bullet custom-ul1">Conducting ongoing monitoring of the business relationship.</p>
                        <p class="custom-bullet custom-ul1">Periodically updating client information to ensure accuracy and completeness.</p>
                    <br>
                    
                    <p class="custom-ul"><strong>4.2 Record Keeping</strong></p>
                    
                    <p class="custom-ul">The Company shall maintain records of:</p><br>
                        <p class="custom-bullet custom-ul1">Client identification and verification documents.</p>
                        <p class="custom-bullet custom-ul1">Transaction records.</p>
                        <p class="custom-bullet custom-ul1">Correspondence and other relevant documents.</p><br>
                        
                        <p class="custom-ul">These records shall be retained for a minimum period of five years after the end of the business relationship or the date of the transaction, whichever is later.</p>
                    <br>
                    
                    <p class="custom-ul"><strong>4.3 Reporting of Suspicious Transactions</strong></p>
                    
                    <p class="custom-ul">The Company shall promptly report any suspicious transactions to the Financial Intelligence Unit – India (FIU-IND) as per the prescribed procedures.</p><br>
                    
                    
                    <p class="custom-ul"><strong>4.4 Training and Awareness</strong></p>
                    
                    <p class="custom-ul">The Company shall provide regular training to its employees on:</p><br>
                        <p class="custom-bullet custom-ul1">AML and CFT regulations and obligations</p>
                        <p class="custom-bullet custom-ul1">Identification and reporting of suspicious activities.</p>
                        <p class="custom-bullet custom-ul1">Internal policies and procedures related to AML and CFT.</p><br>
                        
                        <p class="custom-ul">These records shall be retained for a minimum period of five years after the end of the business relationship or the date of the transaction, whichever is later.</p>
                    <br>
                    
                    
                   
                    <p class="custom-ul"><strong>4.5 Compliance Officer</strong></p>
                    
                    <p class="custom-ul">The Company shall appoint a designated Compliance Officer responsible for:</p><br>
                        <p class="custom-bullet custom-ul1">Overseeing the implementation of this policy.</p>
                        <p class="custom-bullet custom-ul1">Liaising with regulatory authorities.</p>
                        <p class="custom-bullet custom-ul1">Ensuring compliance with AML and CFT obligations.</p><br>
                    <br>
                    
                    <p class="custom-ul"><strong>4.6 Surveillance and Monitoring</strong></p>
                    
                    <p class="custom-ul">The Company shall establish systems for:</p><br>
                        <p class="custom-bullet custom-ul1">Monitoring client transactions to detect unusual or suspicious activities.</p>
                        <p class="custom-bullet custom-ul1">Implementing internal controls to prevent and detect fraud or market abuse.</p>
                        <p class="custom-bullet custom-ul1">Conducting periodic audits to assess the effectiveness of AML and CFT measures</p><br>
                    <br>
                    
                    <p class="custom-ul"><strong>4.7 Client Acceptance and Risk Assessment</strong></p>
                    
                        <p class="custom-bullet custom-ul1">The Depository Participant (DP) has implemented a system to screen clients at the time of on boarding and to conduct periodic searches of its client database against the sanctions lists of designated individuals, as published by the UNSC, UAPA, WMD Act, FIU-IND, FATF, and other relevant authorities, from time to time.</p>
                        <p class="custom-bullet custom-ul1">The DP adopts client acceptance policies that are aligned with the assessed risk of money laundering and terrorist financing.</p>
                        <p class="custom-bullet custom-ul1">The DP undertakes client due diligence measures that are commensurate with the level of risk associated with the client, the nature of the business relationship, or the specific transaction.</p><br>
                    <br>
                   
                    <p class="custom-ul"><strong>4.8 Group-Wide Policies</strong></p>
                    
                    <p class="custom-ul">If applicable, the Company shall:</p><br>
                        <p class="custom-bullet custom-ul1">Implement group-wide policies and procedures for dealing with money laundering and terrorist financing.</p>
                        <p class="custom-bullet custom-ul1">Ensure that these policies are communicated to all relevant staff and are regularly reviewed for effectiveness.</p><br>
                    <br>
                    
                    <h5><strong>5. Clients of Special Category</strong></h5><br>
                    <p class="custom-ul">In alignment with the guidelines established by the Securities and Exchange Board of India (SEBI) under the Prevention of Money Laundering Act (PMLA) framework, we define the parameters for categorizing clients into "Clients of Special Category (CSC)" as follows:</p><br>
                   
                    <p class="custom-ul"><strong>5.1 Politically Exposed Persons (PEPs)</strong></p>
                    <p class="custom-ul custom-ul1"><strong>Definition:</strong> Individuals who are or have been entrusted with prominent public functions, either domestically or internationally.</p><br>
                    
                        <p class="custom-bullet custom-ul1">Heads of State or Government</p>
                        <p class="custom-bullet custom-ul1">High-Ranking Judiciary or Military Officials</p>
                        <p class="custom-bullet custom-ul1">Senior Executives of State-Owned Corporations</p>
                        <p class="custom-bullet custom-ul1">Senior Functionaries of Political Parties</p><br>
                        
                    <p class="custom-ul"><strong>Note: </strong>Family members and close associates of PEPs are also classified within this category.</p>
        
                    <br>
                    
                    <p class="custom-ul"><strong>5.2 Non-Resident Indians (NRIs)</strong></p>
                    <p class="custom-ul custom-ul1"><strong>Definition:</strong> Indian citizens residing outside India for employment, business, or other purposes.</p><br>
                    <p class="custom-ul custom-ul1"><strong>Key Parameters:</strong></p>
                        <p class="custom-bullet custom-ul1">Clients holding NRI status in accordance with the Foreign Exchange Management Act (FEMA)</p>
                        <p class="custom-bullet custom-ul1">Accounts operated on either a non-repatriable or repatriable basis</p>
                        <p class="custom-bullet custom-ul1">Investments made through Non-Resident External (NRE) or Non-Resident Ordinary (NRO) accounts</p>
                    <br>
                    
                    
                    <p class="custom-ul"><strong>5.3 High Net Worth Individuals (HNIs)</strong></p>
                    <p class="custom-ul custom-ul1"><strong>Definition:</strong> Clients engaging in significantly high financial transactions or investments.</p><br>
                    <p class="custom-ul custom-ul1"><strong>SEBI's Criteria (as per KYC Norms):</strong></p>
                        <p class="custom-bullet custom-ul1">Individuals with an annual income of ₹50 lakhs or more</p>
                        <p class="custom-bullet custom-ul1">Net worth of ₹5 crores or more, including family members</p>
                        <p class="custom-bullet custom-ul1">Investments in the securities market amounting to ₹10 lakhs or more per transaction (or as specified by SEBI/AMFI).</p>
                    <br>
                    
                    
                    <p class="custom-ul"><strong>5.4 Clients with Dubious Reputation</strong></p>
                    <p class="custom-ul custom-ul1"><strong>Definition:</strong> Individuals or entities suspected of involvement in illegal activities.</p><br>
                    <p class="custom-ul custom-ul1"><strong>Indicators Include:</strong></p>
                        <p class="custom-bullet custom-ul1">Clients with a criminal background (as evidenced by publicly available information)</p>
                        <p class="custom-bullet custom-ul1">Entities that are sanctioned (including those on the UN, OFAC, or SEBI blacklist)</p>
                        <p class="custom-bullet custom-ul1">Unusual transaction patterns, such as frequent large cash transactions inconsistent with known income</p>
                        <p class="custom-bullet custom-ul1">Links to shell companies or concerns regarding fake identities</p>
                        <p class="custom-bullet custom-ul1">Negative media coverage associating them with financial frauds</p>
                    <br>
                    
                    <p class="custom-ul custom-ul"><strong>Additional SEBI Requirements for CSCs</strong></p><br>
                    <p class="custom-ul custom-ul"><strong>Enhanced Due Diligence (EDD):</strong></p>
                        <p class="custom-bullet custom-ul1">Additional KYC documentation is required.</p>
                        <p class="custom-bullet custom-ul1">Approval from senior management is mandatory for onboarding.</p>
                        <p class="custom-bullet custom-ul1">Ongoing monitoring of transactions is essential.</p><br>
                        
                    <p class="custom-ul custom-ul"><strong>Lower Risk Threshold:</strong></p>
                        <p class="custom-bullet custom-ul1">Increased scrutiny is warranted for PEPs and clients with dubious reputations.</p>
                        <p class="custom-bullet custom-ul1">Regular updates of KYC records must be maintained.</p>
                    <br>
                    
                    <h5><strong>6. Procedure for Freezing of Funds, Financial Assets, or Economic Resources</strong></h5><br>
                    <p>As per SEBI and Prevention of Money Laundering Act (PMLA), 2002</p><br>
                    
                    <p>Under the regulatory framework laid down by the <strong> Securities and Exchange Board of India (SEBI) </strong> and the Prevention of Money Laundering Act, 2002 (PMLA), intermediaries such as stock brokers, mutual funds, and depository participants are obligated to freeze funds, financial assets, or economic resources in cases involving suspected money laundering, terrorist financing, or violation of sanctions. The procedure to be followed in such instances is detailed below:</p><br>
                   
                    <p class="custom-ul"><strong>6.1 Identification of Suspicious Activity</strong></p>
                    <p class="custom-ul custom-ul1">Freezing actions may be triggered by any of the following:</p><br>
                    
                        <p class="custom-bullet custom-ul1">Filing of a Suspicious Transaction Report (STR)</p>
                        <p class="custom-bullet custom-ul1">Receipt of directives from the Financial Intelligence Unit - India (FIU-IND)</p>
                        <p class="custom-bullet custom-ul1">Orders issued by SEBI or the Enforcement Directorate (ED)</p>
                        <p class="custom-bullet custom-ul1">Client name appearing in sanctions lists (e.g., UNSC, OFAC, SEBI blacklist)</p>
                        <p class="custom-bullet custom-ul1">Detection of dubious or atypical transactions that are inconsistent with the client's known profile</p><br>
                    <br>
                    
                    <p class="custom-ul"><strong>6.2 Immediate Freezing Action</strong></p>
                    <p class="custom-ul custom-ul1">Upon identification of a trigger event, the intermediary shall:</p><br>
                    
                        <p class="custom-bullet custom-ul1">Immediately <strong> block all transactions </strong> (buy/sell/withdrawals) in the client’s account</p>
                        <p class="custom-bullet custom-ul1">Freeze all demat holdings, mutual fund units, and other linked financial assets</p>
                        <p class="custom-bullet custom-ul1">Suspend all pay-out obligations, including dividends, redemptions, and interest payments</p>
                        <p class="custom-bullet custom-ul1">Notify SEBI and/or FIU-IND within 24 hours, if the freezing is initiated based on internal detection</p>
                    <br>
                     
                    <p class="custom-ul"><strong>6.3 Reporting to Authorities</strong></p>
                    <p class="custom-ul custom-ul1">A comprehensive report must be submitted to the appropriate authorities, including:</p><br>
                    
                        <p class="custom-bullet custom-ul1"><strong> SEBI – </strong> for market-related regulatory violations</p>
                        <p class="custom-bullet custom-ul1"><strong> FIU-IND – </strong> for reporting under PMLA compliance</p>
                        <p class="custom-bullet custom-ul1"><strong> Enforcement Directorate (ED) – </strong> if the matter pertains to PMLA investigations</p><br>
                        
                        <p class="custom-ul custom-ul1"><strong>The report shall include the following details:</strong></p><br>
                    
                        <p class="custom-bullet custom-ul1">Client information (e.g., PAN, KYC details, account numbers)</p>
                        <p class="custom-bullet custom-ul1">Basis for freezing (suspicion or order reference)</p>
                        <p class="custom-bullet custom-ul1">Description and valuation of assets frozen</p>
                    <br>
                    
                    
                    <p class="custom-ul"><strong>6.4 Compliance with Regulatory Orders</strong></p>
                    <p class="custom-ul custom-ul1">Where the freeze is implemented pursuant to an official directive, the intermediary must:</p><br>
                    
                        <p class="custom-bullet custom-ul1">Continue the freeze <strong> until further written instructions are received</strong></p>
                        <p class="custom-bullet custom-ul1"><strong> Refrain from partial or full release </strong> of assets without appropriate regulatory approval</p>
                        <p class="custom-bullet custom-ul1">Provide <strong> transaction history or additional documentation </strong> as requested by the authorities</p><br>
                    <br>
                    
                    
                    <p class="custom-ul"><strong>6.5 Unfreezing Process</strong></p>
                    <p class="custom-ul custom-ul1">Unfreezing of assets shall be undertaken only under the following conditions:</p><br>
                    
                        <p class="custom-bullet custom-ul1">Issuance of a <strong> release order </strong>by SEBI, FIU-IND, or ED</p>
                        <p class="custom-bullet custom-ul1"><strong> Court direction </strong> mandating the unfreezing after investigation</p>
                        <p class="custom-bullet custom-ul1">Submission of a <strong> valid clarification or documentary evidence </strong> by the client, if the freeze was internally initiated based on suspicion</p><br>
                        
                        <p class="custom-ul custom-ul1">All unfreezing actions must be <strong> documented </strong>, including the basis and authority for the action.</p>
                    <br>
                    
                    <p class="custom-ul"><strong>6.6 Record-Keeping Requirements</strong></p>
                    <p class="custom-ul custom-ul1">Intermediaries are required to maintain detailed records in accordance with PMLA requirements:</p><br>
                    
                        <p class="custom-bullet custom-ul1"><strong>Retention period: </strong> Minimum of <strong> 5 years </strong> from the date of the freeze/unfreeze action</p>
                        <p class="custom-bullet custom-ul1">Maintain logs including:</p>
                        <p class="custom-bullet custom-ul2">Date and time of freeze</p>
                        <p class="custom-bullet custom-ul2">Reference to triggering authority or internal observation</p>
                        <p class="custom-bullet custom-ul2">Date of unfreeze and associated approvals</p><br><br>
                    <br>
                    
                    <h5><strong>7. Review and Audit</strong></h5><br>
                    <p>The Company shall conduct periodic reviews and audits of its AML and CFT framework to ensure its effectiveness and compliance with applicable laws and regulations.</p><br>
                        
                    <h5><strong>8. Enforcement</strong></h5><br>
                    <p>Any employee found violating this policy shall be subject to disciplinary action, which may include termination of employment, legal action, and reporting to regulatory authorities..</p><br>
                   
                        
                   
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .custom-bullet {
        list-style-type: none;
    }

    .custom-bullet::before {
        content: "•";
        color: #116A9A;
        margin-right: 5px;
    }

    .table th, .table td {
        vertical-align: middle;
    }

    .custom-ul {
        list-style-type: disc;
        padding-left: 20px;
        margin-bottom: 1rem;
    }
    
    .custom-ul1 {
        list-style-type: disc;
        padding-left: 40px;
        margin-bottom: 1rem;
    }
    
    .custom-ul2 {
        list-style-type: disc;
        padding-left: 60px;
        margin-bottom: 1rem;
    }

    .custom-ul li {
        margin-bottom: 5px;
    }
</style>


@endsection