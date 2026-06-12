@extends('layouts.app')
@section('title', 'Investor Grievance Tracking Mechanism | Complaint Status | AUM Securities')

@section('meta_description', 'Track your investor grievance or complaint status with AUM Securities. Our transparent tracking mechanism ensures quick resolution and investor protection.')

@section('meta')
    <meta name="description" content="Track your investor grievance or complaint status with AUM Securities. Our transparent tracking mechanism ensures quick resolution and investor protection.">
@endsection
@section('content')


<h1 style="margin-top:30px; margin-left:80px;">Investor Grievance Tracking Mechanism – Complaint Resolution & Support</h1>

<section class="knowledge-list-wrap">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="open-account-info">
                    <h3><strong>Investor Grievance Tracking Mechanism</strong></h3><br>
                    
                    <p>When clients encounter issues or concerns with our services, it's important to have a clear and efficient procedure for filing complaints and tracking their progress. Here's a detailed write-up outlining the procedure, along with a flowchart for visual reference:</p>
                    <br>

                    <p class="custom-bullet"><strong>Step 1: Initiating the Complaint</strong></p>
                    <p class="custom-bullet">Clients initiate the complaint resolution process by sending an email to us on our designated email address <a href="mailto:grievances@aumsecurities.in" style="color: #116A9A; text-decoration: underline;">grievances@aumsecurities.in</a> for complaints. This email address is specifically established to handle and address client grievances.</p>
                    <br>

                    <p class="custom-bullet"><strong>Step 2: Providing Relevant Information</strong></p>
                    <ul class="custom-ul">
                        <p class="custom-bullet">Full name, contact information, and UCC code AND/OR DEMAT account details.</p>
                        <p class="custom-bullet">A clear and concise description of the complaint, including relevant dates and transaction details.</p>
                        <p class="custom-bullet">Any supporting documents or evidence that can help in understanding the issue.</p>
                    </ul>
                    <br>

                    <p class="custom-bullet"><strong>Step 3: Acknowledgment</strong></p>
                    <p class="custom-bullet">Upon receiving the complaint email, we send an acknowledgment email to the client, confirming the receipt of the complaint. This acknowledgment provides the client with a reference number for future communication.</p>
                    <br>

                    <p class="custom-bullet"><strong>Step 4: Initial Review and Assigning</strong></p>
                    <p class="custom-bullet">The complaint is then reviewed by the relevant department within the organization. Based on the nature of the complaint, it is assigned to the appropriate personnel for investigation.</p>
                    <br>

                    <p class="custom-bullet"><strong>Step 5: Investigation and Response</strong></p>
                    <p class="custom-bullet">The assigned team investigates the complaint thoroughly, gathering all necessary information, records, and documents. They analyse the client's concerns in relation to our policies and practices.</p>
                    <br>

                    <p class="custom-bullet"><strong>Step 6: Providing Resolution</strong></p>
                    <p class="custom-bullet">After a comprehensive analysis, they prepare a detailed response addressing the client's complaint. This response is sent to the client's email address.</p>
                    <br>

                    <p class="custom-bullet"><strong>Step 7: Amicable Resolution Attempted</strong></p>
                    <p class="custom-bullet">If the client finds the resolution satisfactory, the complaint is considered resolved. The broker and client work together to ensure that the solution aligns with the client's expectations.</p>
                    <br>

                    <p class="custom-bullet"><strong>Step 8: Unsatisfactory Resolution</strong></p>
                    <p class="custom-bullet">If the client remains unsatisfied with the broker's resolution, or if the issue is not fully addressed, the client may choose to escalate the complaint further.</p>
                    <br>

                    <p class="custom-bullet"><strong>Step 9: Providing Escalation Details</strong></p>
                    <p class="custom-bullet">The client is provided with information about the escalation process. This includes instructions on how to escalate the complaint to a higher authority.</p>
                    <br>

                    <p class="custom-bullet"><strong>Step 10: Further Escalation</strong></p>
                    <p class="custom-bullet">If the client decides to proceed with escalation, they follow the designated process to raise the complaint to a higher level within the organization.</p>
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
