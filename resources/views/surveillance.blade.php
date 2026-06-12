@extends('layouts.app')
@section('content')
<style>
    .listing-ol-new-sec li {
        list-style: lower-roman;
        font-size: 16px;
        font-family: var(--text-font);
        color: var(--text-color);
    }
</style>


    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Surveillance Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Surveillance Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Surveillance Policy – Market Monitoring & Risk Control Measures</h1>
    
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
                    <h3><strong>Surveillance Policy</strong></h3><br>

                   <h5><strong>1. Applicability:</strong></h5>
<p>a. The policy is applicable to the stock broking operations of AUM SECURITIES PRIVATE LIMITED. The policy is approved in the meeting of Board of Directors of AUM SECURITIES PRIVATE LIMITED </p>
<p>b. The policy is framed in accordance with the provisions of SEBI Circular No. SEBI/HO/ISD/ISD/CIR/P/2021/22	dated	01.03.2021,	NSE Circular No. NSE/SURV/48818 dated September 01, 2021, BSE Circular 20210701-30 dated September 01, 2021 and CDSL communique No. CDSL/OPS/DP/SYSTM/2021/309 dated July 15, 2021.</p>
<br>
<h5><strong>2. Surveillance Policy for Stock Broking: </strong></h5>
<p>a. The Stock Exchanges viz. NSE and BSE are providing alerts based on predefined criteria to the all the stock brokers including AUM SECURITIES PRIVATE LIMITED through their portals. The same has been listed out here below. As per applicable Circulars, AUM SECURITIES PRIVATE LIMITED is reviewing these alerts and taking appropriate actions after carrying out due diligence viz. either disposing off alerts with appropriate reasons/findings recorded or filing Suspicious Transaction Report (STR) with FIU-India in accordance with provisions of PMLA (Maintenance of records) Rules,2005.</p>
<p><strong>Receipt of Alerts from Exchanges / generated on E-Boss & ENIT</strong></p>
<p>In order to facilitate effective surveillance mechanisms at the Member level, the Exchanges provides following mandatory transactional alerts along with other alerts to the trading members through e-BOSS (BSE) and ENIT (NSE). This facilitates the trading members to effectively monitor the trading activity of their clients.</p>
<br>

<table>
   <thead>
    <tr>
        <th>Sr. No.</th>
        <th>Transactional Alerts</th>
        <th>Segment</th>
    </tr>
</thead>

    <tbody>
        <tr>
            <td>1</td>
            <td>Significantly increase in client activity</td>
            <td>Cash</td>
        </tr>
        <tr>
            <td>2</td>
            <td>Sudden trading activity in dormant account</td>
            <td>Cash</td>
        </tr>
        <tr>
            <td>3</td>
            <td>Clients/Group of Client(s), dealing in common scrips</td>
            <td>Cash</td>
        </tr>
        <tr>
            <td>4</td>
            <td>Client(s)/Group of Client(s) concentrated in a few illiquid scrips</td>
            <td>Cash</td>
        </tr>
        <tr>
            <td>5</td>
            <td>Client(s)/Group of Client(s) dealing in scrip in minimum lot size</td>
            <td>Cash</td>
        </tr>
        <tr>
            <td>6</td>
            <td>Client / Group of Client(s) Concentration in a scrip</td>
            <td>Cash</td>
        </tr>
        <tr>
            <td>7</td>
            <td>Circular Trading</td>
            <td>Cash</td>
        </tr>
        <tr>
            <td>8</td>
            <td>Pump and Dump</td>
            <td>Cash</td>
        </tr>
        <tr>
            <td>9</td>
            <td>Wash Sales</td>
            <td>Cash & Derivatives</td>
        </tr>
        <tr>
            <td>10</td>
            <td>Reversal of Trades</td>
            <td>Cash & Derivatives</td>
        </tr>
        <tr>
            <td>11</td>
            <td>Front Running</td>
            <td>Cash</td>
        </tr>
        <tr>
            <td>12</td>
            <td>Concentrated position in the Open Interest / High Turnover concentration</td>
            <td>Derivatives</td>
        </tr>
        <tr>
            <td>13</td>
            <td>Order book spoofing i.e. large orders away from market</td>
            <td>Cash</td>
        </tr>
    </tbody>
</table>
<p>BSE – Alerts can be downloaded by log-in into e-Boss Surveillance System.</p>
<p>NSE - Alerts can be downloaded by log-in into ENIT- ENIT Compliance- Investigation Department – Transactional Alerts.</p>
<p>b. Suspicious / Manipulative activity identification and reporting process</p>
<p>i. Suspicious / Manipulative activity identification and reporting process include gathering of client information, analysing client activity, seeking documentary evidence required, monitoring the trading activities, record maintenance and reporting.</p>
<p>ii. Client Information</p>
<p class="custom-bullet custom-ul">Implementing Anti Money Laundering Policy viz a viz KYC standard for new clients acceptance and implementing high standard of due diligence process.</p>
<p class="custom-bullet custom-ul">Periodic updating of client database and having system to do continues due diligence.</p>
<p class="custom-bullet custom-ul">Identification of Beneficial Ownership</p>
<p class="custom-bullet custom-ul">Identification of Multiple Accounts/common Accounts/group of clients</p>
<p class="custom-bullet custom-ul">Analysing common emails, mobile numbers, address and other linkages</p>
<p class="custom-bullet custom-ul">Other publicly available information</p>
<p>iii.	Analysing Client Activity</p>
<p>Client’ trading pattern or activity shall be analysed based on Alert received/generated through exchange system. There are alerts which require only client confirmation or explanation or trading history analysis and there are other alerts which require documentary evidence viz. Bank Statement or Demat Statement for +/- 15 days as per Exchange requirements.</p>
<p class="custom-bullet custom-ul">Transaction Alerts falling under Sr. No. 1 & 2</p>
<p>It requires only trading history analysis, last 12 months trading turnover analysis, turnover v/s income range comparison and client confirmation on sudden activity in dormant account. Member shall also take reasonable steps to analyse these types of alerts and shall be required to close the status of alerts or report the exchange in case of any adverse findings.</p>
<p class="custom-bullet custom-ul">In case of transactional alerts from Sr. No. 3 to 13,</p>
<p>Apart from analysing trading history and income comparison, member shall take explanations regarding alerts received from the exchange and also ask for +/- 15 Days Bank Statement in case of Funds Movement and Demat Statement in case of movement of shares and Compliance Manager/Operation Manager shall verify whether the funds/securities for the settlement of such trades actually belongs to the client for whom the trades were transacted or not.</p>
<p>Members shall record observation for such transactional alerts and maintain records with regards to such analysis. In case, client failed to provide explanation or documentary evidences, such client shall be deactivated and shall be activated only after they satisfy all requirement of this policy.</p>
<br>
<h5><strong>3. In addition to the above alerts, AUM SECURITIES PRIVATE LIMITED has framed its Surveillance Policy for Stock Broking to generate alerts as per guidance provided by SEBI/Exchanges. The same has been listed out below:</strong></h5>
<ol type="i" class="listing-ol-new-sec">
  <li>Trading activity in a single day by one client or group of clients who have contributed more than 5% in a single scrip or a single derivative contract.</li>
  <li>A client or a group of clients who are either new client/ clients or who have reactivated their trading account after significant time gap and who have contributed more than 10% of the total trading volume of a single scrip or derivative contract in a single day.</li>
  <li>Client or a group of clients dealing frequently in small quantities. Minimum market lot in a scrip / contracts.</li>
  <li>Trading activity of a client found to be disproportionate considering a reported income range detail or net worth.</li>
  <li>A client who has submitted frequent modification request for changes in his/her/its demographic details of address, email id, mobile number, bank details etc.</li>
  <li>A client or a group of clients who have been found to have direct or indirect connection with a listed company and who have executed any transactions prior to any dissemination of any price sensitive information by such listed company.</li>
  <li>A client or group of clients having more than 10% volume of any scrip listed in for ‘information list’ or ‘current watch list’.</li>
  <li>A client or group of clients which persistently earn or incur high amount of Profit/loss through their trading activities or clients who appear to have executed trades with the objective of transfer of profits or losses.</li>
  <li>A client who is having turnover more than 10% of the total turnover of the script and has pledged of his/her/it’s such holding for margin purpose and who has also significant trading volume in the same scrip which he/she/it holds.</li>
  <li>In case of a client or a group of clients who have been identified as per any of the above 9 criteria and whose orders are placed through a dealing office which is far from such client’s address as per his/her/its KYC.</li>
  <li>A client having demat account with AUM SECURITIES PRIVATE LIMITED and who has holding in a scrip of more than 5% of paid-up capital of a listed company which has received the same shares though off-market transfer.</li>
  <li>A client who has received shares of a listed company through multiple off-market transfer and has pledged such shares.</li>
  <li>Identification of IP addresses of clients to identify multiple client codes trading from same IP address.</li>
  <li>Clients who are connected with each other as per key KYC parameters of the clients as updated by respective client.</li>
</ol>
<p>a. The stock broking operation shall review the alerts provided by Stock Exchanges on an ongoing basis and shall ensure to process the same as early as possible. In any case, these alerts will be processed within 45 days from the date of generation of the alert by the Stock Exchanges.</p>
<p>In case of any delay in disposing off any alerts, reasons for the same shall be recorded.</p>
<p>b. The stock broking operation shall, in case of reporting of any transaction as STR to FIU- India, shall evaluate whether any further action including suspension of the trading activity of the suspect client(s), reporting to Stock Exchanges/SEBI and/or other Regulatory Authorities.</p>
<p>c. The stock broking operation shall maintain records for such period as is prescribed under PMLA (Maintenance of Records) Rules, 2005, and Securities Contracts (Regulation) Rules, 1957 and any other directions as may be issued by SEBI/ Stock Exchanges from time to time.</p>
<br>
<h5><strong>4. Surveillance Policy for operations as Depository Participant:</strong></h5>
<p>a. CDSL is providing transactional alerts on Fortnightly basis based on threshold defined by CDSL to the all the Depository Participants including AUM SECURITIES PRIVATE LIMITED through CDSL report download utility. As per applicable Communiques, AUM SECURITIES PRIVATE LIMITED is reviewing these alerts and taking appropriate actions after carrying out due diligence viz. either disposing off alerts with appropriate reasons/findings recorded or filing Suspicious Transaction Report (STR) with FIU-India in accordance with provisions of PMLA (Maintenance of records) Rules,2005.</p>
<p>b. In addition to the same, AUM SECURITIES PRIVATE LIMITED has framed its Surveillance Policy for Stock Broking operations to generate alerts as per guidance based on
 following criteria:</p>
<ol type="i" class="listing-ol-new-sec">
    <li>Multiple Demat accounts opened with same PAN/mobile number/ email ID/ bank account details/ address. While reviewing BO account details, the details of existing BO shall also be considered.</li>
    <li>Email/ letters sent to clients on their registered email ID/address which bounces/ returns undelivered.</li>
    <li>A BO who has submitted modification request for changes in his/her/its demographic details of address, email id, mobile number, bank details, POA holder, Authorized Signatory etc. at least twice in a month.</li>
    <li>Frequent off-market transfer of securities more than twice in a month without genuine reasons.</li>
    <li>Off-market transactions not commensurate with the income/net-worth of the BO.</li>
    <li>Pledge transactions not commensurate with the income/net-worth of the BO.</li>
    <li>High value off-market transfer immediately after modification of either email ID/mobile number/ address without genuine reason.</li>
    <li>Review of reasons for off-market transfer provided by the BO which appears non-genuine based on either profile of the BO or on account of reason codes, including frequent off- market transfer with reason code gift/donation to unrelated parties and/or with reason code off-market sales.</li>
    <li>Sudden increase in transaction activity in a newly opened account in a short span of time. An account in which securities balance suddenly reduces to zero and an active account with regular transaction suddenly becomes dormant.</li>
</ol>
<p>c. The DP shall review the alerts provided by CDSL on fortnightly basis and shall ensure to process the same as early as possible. In any case, these alerts will be processed within 30 days from the date of generation of the alert by CDSL.</p>
<ol type="i" class="listing-ol-new-sec">
    <li>In case of any delay in disposing off any alerts, reasons for the same shall be recorded.</li>
</ol>
<p>d. The DP shall identify suspicious/ manipulative activities undertaken by any client through monitoring of transaction(s).</p>
<p>e. The DP shall, in case of reporting of any transaction as STR to FIU-India, shall evaluate whether any further action including disassociating with the suspect client(s) and reporting to CDSL/SEBI and/or other Regulatory Authorities.</p>
<p>f. The DP shall maintain records for such period as is prescribed under PMLA (Maintenance of Records) Rules, 2005, and Securities Contracts (Regulation) Rules, 1957, SEBI (Depository and Participants) Regulations,1996, DP Operating Instructions and any other directions as may be issued by SEBI/ Stock Exchanges from time to time.</p>
<br>
<h5><strong>5. Process of disposal of alerts and action:</strong></h5>
<p>a. The designated officials who are tasked to review the alerts on daily basis shall review the same.</p>
<p>b. If the designated official finds after review and due diligence that the alert is required to be closed, the official shall close the same with appropriate remarks.</p>
<p>c. If the designated official after due diligence and making such inquiry as such official finds necessarily comes to a conclusion that the alert warrants an action, the official will forward the same with his/her views to the Compliance Officer for his/her approval.</p>
<p>d. The Compliance Officer, after review of the alerts along with the submitted comments of the designated official, decides to close the alert, he/she shall close it with appropriate remarks. If the Compliance Officer finds that action in respect of such alert is warranted, he/she shall take such actions including filing STR with FIU-India, informing to Stock Exchanges and CDSL and/or discontinue the relationship with the client.</p>
<p>e. The report of such instances along with adverse observations and details of actions taken shall be submitted to the Stock Exchanges/ CDSL within 45 days from date of identification of such instances.</p>
<p>f. The records of alerts generated, disposed of as closed and details of action taken wherever applicable shall be maintained with such security measures as would make such records temper proof and the access is available on to designated officials under the supervision of the Compliance Officer.</p>
<br>
<h5><strong>6. Obligations of Compliance Officer/ Designated Director and Internal Auditor of the Stock Broking Business and Depository Participant operations:</strong></h5>
<p>a. The surveillance activities of the stock broking operations and that of DP operations shall be conducted under overall supervision of the Compliance Officer of EQUIRUS AUM SECURITIES PVT. LTD. The policy implemented by AUM SECURITIES PRIVATE LIMITED in accordance with the provisions of Prevention of Money Laundering Act, 2002 and rules made thereunder as Reporting Entity.<p>
<p>b. A quarterly MIS shall be put up by the Compliance Officer to the board and the Designated Director giving number of alerts generated during the quarter, number of alerts closed, number of alerts on which action taken with details of action taken and number of alerts pending at the end of the quarter along with reasons for pendency and action plan for closure. The Board as well as the Designated Director shall be appraised of any exception noticed during the disposal of the alerts.<p>
<p>c. The Designated Director shall be responsible for all surveillance activities carried out by the trading member.<p>
<p>d. AUM SECURITIES PRIVATE LIMITED shall submit its surveillance policy to the internal auditor for stock broking operations and internal auditor of DP operations for review and shall satisfy the queries/questions, if any, raised by the internal auditor with respect to the implementation of the surveillance policy, its effectiveness and the alerts generated.<p>
<br>
<h5><strong>7. Obligation of Quarterly reporting of status of the alerts generated for Stock Broking Operations and Depository Participant Operations:</strong></h5>
<p>a. A quarterly statement providing duly approved status of alerts in respect of stock broking operations on quarterly basis shall be submitted to BSE and NSE in the following format within 15 days after the end of the quarter:</p>
<p><strong>A. Status of Alerts generated by the Trading Member:</strong></p>
<table>
   <thead>
    <tr>
        <th>Name of Alert</th>
        <th>No.	of alerts under process at the beginning of quarter</th>
        <th>No. of new alerts generated in the quarter</th>
        <th>No.	of alerts Verified & Closed in the quarter</th>
        <th>No.	of alerts referred to Exchange (*)</th>
        <th>No.	of alerts pending/ under process at the end	of quarter</th>
    </tr>
</thead>

    <tbody>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    </tbody>
</table>
<p><strong>B. Details of alerts referred to the Exchange</strong></p>
<table>
   <thead>
    <tr>
        <th>Sr. No.</th>
        <th>Date of Alert</th>
        <th>Type of Alert</th>
        <th>Brief observation and details of action taken</th>
        <th>Date referred to Exchange</th>
    </tr>
</thead>

    <tbody>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    </tbody>
</table>
<p><strong>C. Details of any major surveillance action taken (other than alerts referred to Exchanges) if any during the quarter</strong></p>
<table>
   <thead>
    <tr>
        <th>Sr. No.</th>
        <th>Brief action taken during the quarter</th>
    </tr>
</thead>

    <tbody>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    </tbody>
</table>
<p>In case AUM SECURITIES PRIVATE LIMITED does not have anything to report, a “NIL Report” shall be filed within 15 days from the end of the quarter.</p>
<p>b. A quarterly statement providing duly approved status of alerts in respect of DP operations on quarterly basis shall be submitted to CDSL in the following format within 15 days after the end of the quarter:</p>
<p><strong>A. Status of Alerts generated by the Depository Participant:</strong></p>
<table>
   <thead>
    <tr>
        <th>Name of Alert</th>
        <th>No.	of alerts under process at the beginning of quarter</th>
        <th>No. of new alerts generated in the quarter</th>
        <th>No.	of alerts Verified & Closed in the quarter</th>
        <th>No.	of alerts referred to Exchange (*)</th>
        <th>No.	of alerts pending/ under process at the end	of quarter</th>
    </tr>
</thead>

    <tbody>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    </tbody>
</table>
<p><strong>B. Details of any major surveillance action taken (other than alerts reported to CDSL) if any during the quarter</strong></p>
<table>
   <thead>
    <tr>
        <th>Sr. No.</th>
        <th>Brief action taken during the quarter</th>
    </tr>
</thead>

    <tbody>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    </tbody>
</table>
<p>In case AUM SECURITIES PRIVATE LIMITED DP operation does not have anything to report, a “NIL Report” shall be filed within 15 days from the end of the quarter.</p>
<p><strong>Data Privacy and Security</strong></p>
<p>We are committed to protecting the privacy of our clients and have implemented necessary measures to safeguard personal information:</p>
<p><strong>Two-Factor Authentication (2FA): </strong>Clients must use 2FA for secure access to trading platforms and back-office systems.</p>
<p><strong>Data Encryption: </strong>All sensitive data is encrypted during transmission and storage.</p>
<p><strong>Access Controls: </strong>Strict access controls are enforced to limit data access to authorized personnel only.</p>
<p><strong>Regular Audits: </strong>Periodic audits are conducted to ensure compliance with data protection standards.</p>
<p>These measures are in line with SEBI and exchange guidelines for internet-based trading.</p>
<p><strong>Client Responsibilities</strong></p>
<p>Clients are expected to:</p>
<p>Maintain the confidentiality of their login credentials and 2FA information.</p>
<p>Promptly notify us of any unauthorized access or suspicious activities.</p>
<p>Provide accurate and up-to-date information during account opening and KYC processes.</p>
<p>Comply with all applicable laws and regulations governing trading activities.</p>
<p>Failure to adhere to these responsibilities may result in account restrictions or termination</p>
<br>
<h5><strong>8. Review of Policy:</strong></h5>
<p>The Surveillance Policy shall be reviewed on periodic basis and at least once a year (01/10/2025)  by the Compliance Officer to ensure that the same is updated in line with market trends, updated regulations, and practices.</p>















<!--<h5><strong>3. Alert Generation System</strong></h5><br>-->
<!--<p>To proactively identify suspicious activities, the following alert themes are monitored:</p>-->

<!--<p class="custom-bullet custom-ul">Multiple demat accounts opened with identical demographic details.</p>-->
<!--<p class="custom-bullet custom-ul">Frequent changes in demat account information (e.g., address, email, mobile number).</p>-->
<!--<p class="custom-bullet custom-ul">High-frequency off-market transfers inconsistent with client's income or net worth.</p>-->
<!--<p class="custom-bullet custom-ul">Off-market transfers immediately following modifications in account details.</p>-->
<!--<p class="custom-bullet custom-ul">Unusual pledge transactions not aligned with client's financial profile.</p>-->
<!--<p class="custom-bullet custom-ul">Sudden increase in transaction activities followed by account dormancy.</p>-->
<!--<p class="custom-bullet custom-ul">Off-market transfers with reasons such as gifts or donations to unrelated parties.</p>-->

<!--<p class="custom-bullet custom-ul">Alert for multiple demat accounts opened with same demographic details: Alert for accounts opened with same PAN / mobile number / email id / bank account no. / address considering the existing demat accounts held with the DP.</p>-->

<!--<p class="custom-bullet custom-ul">Alert for communication (emails/letters) sent on registered Email id / address of clients are getting bounced.</p>-->

<!--<p class="custom-bullet custom-ul">Frequent changes in details of demat account such as, address, email id, mobile number, Authorized Signatory, POA holder etc.</p>-->

<!--<p class="custom-bullet custom-ul">Frequent Off-Market transfers by a client in a specified period.</p>-->

<!--<p class="custom-bullet custom-ul">Off-market transfers not commensurate with the income / Net worth of the client.</p>-->

<!--<p class="custom-bullet custom-ul">Pledge transactions not commensurate with the income / Net worth of the client.</p>-->

<!--<p class="custom-bullet custom-ul">Off-market transfers (High Value) immediately after modification of details in demat account.</p>-->

<!--<p class="custom-bullet custom-ul">Review of reasons of off-market transfers provided by client for off-market transfers vis-à-vis profile of the client e.g. transfers with reason code Gifts with consideration, frequent transfers with reason code Gifts/Donation to unrelated parties, frequent transfers with reason code off-market sales.</p>-->

<!--<p class="custom-bullet custom-ul">Alert for newly opened accounts wherein sudden increase in transaction activities in short span of time and suddenly holding in demat account becomes zero or account becomes dormant after some time.</p>-->

<!--<p class="custom-bullet custom-ul">Any other alerts and mechanism in order to prevent and detect any type of market manipulation activity carried out by their clients.</p>-->

<!--<p>-->
<!--    These alerts are generated daily using back-office software and are reviewed by the Compliance Officer in collaboration with the Risk Management and KYC teams.-->
<!--</p><br>-->

<!--<h5><strong>4. Alert Processing and Documentation</strong></h5><br>-->
<!--<p>Upon generation, each alert undergoes the following process:</p>-->

<!--<p class="custom-bullet custom-ul"><strong>Initial Review:</strong> Compliance Officer assesses the alert's validity and potential risk.</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Client Verification:</strong> KYC team contacts the client for explanations and necessary documentation.</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Analysis:</strong> Review of client's trading history, communication logs, and transaction patterns.</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Reporting:</strong> Adverse findings are reported to the Depository and regulatory bodies within 7 days.</p>-->

<!--<p>All actions taken are documented and stored for audit purposes.</p><br>-->

<!--                   <h5><strong>5. Time Frame for Alert Disposition</strong></h5><br>-->
<!--<p>-->
<!--    All alerts are reviewed and updated within 30 days. If delays occur, reasons are documented, and extensions are sought from the Depository as necessary. -->
<!--    The Board of Directors is informed of any significant delays.-->
<!--</p><br>-->

<!--<h5><strong>6. Management Information System (MIS) Reporting</strong></h5><br>-->
<!--<p>-->
<!--    A quarterly MIS report is submitted to the Board of Directors, detailing:-->
<!--</p>-->
<!--<p class="custom-bullet custom-ul">Number of alerts pending at the beginning and end of the quarter.</p>-->
<!--<p class="custom-bullet custom-ul">Alerts generated and disposed of during the quarter.</p>-->
<!--<p class="custom-bullet custom-ul">Pending actions and reasons for delays.</p>-->
<!--<p>This ensures transparency and accountability in the surveillance process.</p><br>-->

<!--<h5><strong>7. Quarterly Reporting Requirement</strong></h5><br>-->
<!--<p>-->
<!--    In compliance with the latest CDSL circulars on surveillance measures, the company shall submit a quarterly surveillance report -->
<!--    to the designated authority within 15 days from the end of each quarter. The report shall include, but not be limited to, the following:-->
<!--</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Summary of Surveillance Activities:</strong> An overview of surveillance measures undertaken during the quarter.</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Alerts & Exceptions:</strong> Details of any suspicious transactions, alerts generated, and subsequent actions taken.</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Remedial Actions:</strong> Steps implemented to address any irregularities or gaps identified.</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Regulatory Compliance Status:</strong> Confirmation of adherence to SEBI/CDSL guidelines and any deviations observed.</p>-->
<!--<p class="custom-bullet custom-ul"><strong>System Enhancements:</strong> Updates on improvements made to surveillance mechanisms, if any.</p>-->

<!--<p>The reports will be provided to CDSL in the following format.</p><br>-->

               <style>
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }
    th, td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
    }
    th {
        background-color: #08354d;
        color: white;
        font-weight: bold;
    }
    .section-title {
        margin-top: 40px;
        font-weight: bold;
    }
    /*a {*/
    /*    color: lightblue;*/
    /*    text-decoration: underline;*/
    /*}*/
</style>

<!--<table>-->
<!--   <thead>-->
    <!-- Table Title Row -->
<!--    <tr>-->
<!--        <th colspan="8" >-->
<!--            Status of Alerts generated by the depository-->
<!--        </th>-->
<!--    </tr>-->

    <!-- Column Headers -->
<!--    <tr>-->
<!--        <th rowspan="2">Name of <br>Alert</th>-->
<!--        <th rowspan="2">No. of alerts <br>pending at the <br>beginning of quarter</th>-->
<!--        <th rowspan="2">No. of new alerts <br>generated in the quarter</th>-->
<!--        <th rowspan="2">No. of alerts <br>verified & closed <br>in the quarter</th>-->
<!--        <th rowspan="2">No. of alerts <br>reported to depository</th>-->
<!--        <th rowspan="2">No. of alerts <br>pending process at<br> the end of quarter</th>-->
<!--        <th rowspan="2">Action Taken</th>-->
<!--        <th rowspan="2">Remarks</th>-->
<!--    </tr>-->
<!--</thead>-->

<!--    <tbody>-->
<!--        <tr>-->
<!--            <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>-->
<!--            <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>-->
<!--        </tr>-->
<!--        <tr>-->
<!--            <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>-->
<!--            <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>-->
<!--        </tr>-->
<!--        <tr>-->
<!--            <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>-->
<!--            <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>-->
<!--        </tr>-->
<!--        <tr>-->
<!--            <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>-->
<!--            <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>-->
<!--        </tr>-->
<!--    </tbody>-->
<!--</table>-->


<!--                    <p><strong>Details of any major surveillance action taken (other than alerts reported to depository), if any, during the quarter: </strong></p>-->
<!--                    <table>-->
<!--                        <thead>-->
<!--                            <tr>-->
<!--                                <th>Sr. No.</th>-->
<!--                                <th>Brief action taken during the quarter</th>-->
<!--                            </tr>-->
<!--                        </thead>-->
<!--                        <tbody>-->
<!--                            <tr><td>&nbsp;</td><td>&nbsp;</td></tr>-->
<!--                            <tr><td>&nbsp;</td><td>&nbsp;</td></tr>-->
<!--                            <tr><td>&nbsp;</td><td>&nbsp;</td></tr>-->
<!--                        </tbody>-->
<!--                    </table>-->
<!--<p>-->
<!--    The report shall be reviewed by the Compliance Officer prior to submission. In cases where there are no reportable incidents, a 'NIL Report' shall be filed within the stipulated timeframe.  -->
<!--</p><br>-->
<!--                    <h5><strong>8. Employee Certification and Training</strong></h5><br>-->
<!--<p>-->
<!--    All employees involved in surveillance activities must obtain certification in NISM Series VII – Securities Operation and Risk Management (SORM) within one year of employment. -->
<!--    Employees performing basic clerical tasks are exempt from this requirement but must be supervised by certified personnel.-->
<!--</p><br>-->

<!--<h5><strong>9. Data Privacy and Security</strong></h5><br>-->
<!--<p>We are committed to protecting the privacy of our clients and have implemented necessary measures to safeguard personal information:</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Two-Factor Authentication (2FA):</strong> Clients must use 2FA for secure access to trading platforms and back-office systems.</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Data Encryption:</strong> All sensitive data is encrypted during transmission and storage.</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Access Controls:</strong> Strict access controls are enforced to limit data access to authorized personnel only.</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Regular Audits:</strong> Periodic audits are conducted to ensure compliance with data protection standards.</p>-->
<!--<p>These measures are in line with SEBI and exchange guidelines for internet-based trading.</p><br>-->

<!--<h5><strong>10. Review and Updates</strong></h5><br>-->
<!--<p>-->
<!--    This policy is reviewed annually and updated as needed to comply with regulatory changes. In case of significant regulatory updates, -->
<!--    the policy is revised promptly, and all stakeholders are notified accordingly.-->
<!--</p><br>-->

<!--<h5><strong>11. Escalation Process</strong></h5><br>-->
<!--<p>In case of suspected market abuse or significant surveillance findings:</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Immediate Escalation:</strong> The Compliance Officer escalates the issue to the Board of Directors.</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Investigation:</strong> A thorough investigation is conducted, including reviewing communications, transaction logs, and CCTV footage if available.</p>-->
<!--<p class="custom-bullet custom-ul"><strong>Reporting:</strong> Findings are reported to the Depository and regulatory bodies in a timely manner.</p>-->
<!--<p>This process ensures prompt action and compliance with regulatory requirements.</p><br>-->

<!--<h5><strong>12. Client Responsibilities</strong></h5><br>-->
<!--<p>Clients are expected to:</p>-->
<!--<p class="custom-bullet custom-ul">Maintain the confidentiality of their login credentials and 2FA information.</p>-->
<!--<p class="custom-bullet custom-ul">Promptly notify us of any unauthorized access or suspicious activities.</p>-->
<!--<p class="custom-bullet custom-ul">Provide accurate and up-to-date information during account opening and KYC processes.</p>-->
<!--<p class="custom-bullet custom-ul">Comply with all applicable laws and regulations governing trading activities.</p>-->
<!--<p>Failure to adhere to these responsibilities may result in account restrictions or termination.</p><br>-->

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
