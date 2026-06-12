@extends('layouts.app')
@section('content')

<section class="breadcrumb-wrap">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <h2 class="breadcrumb-text">Refer & Earn</h2>
            </div>
            <div class="col-sm-6">
                <div class="breadcrumb-list">
                    <ul>
                        <li><a href="{{ route('/') }}">Home</a></li>
                        <li><a>Refer & Earn</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="contact-section alternat-2 sec-pad pt-0">
    <div class="container">
<br>
        <h2 class="text-center mb-5" style="font-size: 32px; font-weight: 700; color: #116a9a;">
Refer & Earn        </h2>

        <div class="row">
            <!-- LEFT CONTENT -->
            <div class="col-lg-6 col-md-12 mb-4">
                <h2 style="font-size:25px;font-weight:700;color:black;">Share and Get Rewarded!</h2>
                <br>
                <p style="font-size:18px;color:#555;line-height:1.8;">
                    Invite your friends, family, or colleagues to join AUM Securities and open a demat/trading account. 
                    For every successful referral, you earn instant rewards and even lifetime benefits. 
                </p>
                <div class="text-center mt-4">
                    <img src="{{ asset('public/frontend/images/1041.webp') }}" 
                         alt="Refer and Earn"
                         style="max-width:100%;border-radius:12px;box-shadow:0 6px 15px rgba(0,0,0,0.1);">
                </div>
            </div>

            <!-- RIGHT CONTENT (Steps Form) -->
            <div class="col-lg-6 col-md-12">

                <!-- STEP INDICATORS -->
                <div class="d-flex justify-content-between mb-4">
                    <div class="step-indicator" id="step1-indicator">
                        <span class="circle">1</span>
                        <span class="label">Your Details</span>
                    </div>
                    <div class="step-indicator" id="step2-indicator">
                        <span class="circle">2</span>
                        <span class="label">Referral Details</span>
                    </div>
                </div>

                <!-- STEP 1: User Details -->
                <div class="card shadow-sm mb-4" id="step1-card">
                    <div class="card-body">
                        <h5 class="mb-3">Step 1: Enter Your Details</h5>
                        <form id="user-details-form" onsubmit="event.preventDefault(); completeStep1();">
                            <div class="mb-3">
                                <label>User Name</label>
                                <input type="text" name="user[name]" placeholder="Enter Your Username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>User Email</label>
                                <input type="email" name="user[email]" placeholder="Enter Your Email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>User Mobile No</label>
                                <input type="text" name="user[mobile_no]" placeholder="Enter Your Mobile Number" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Client Code</label>
                                <input type="text" name="user[client_code]" placeholder="Enter Your Client Code" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary" style="background: linear-gradient(333deg, #1C6A9D 0%, #7A356B 98%);padding: 10px;width: 21%;font-size: 20px;">Next</button>
                        </form>
                    </div>
                </div>

                <!-- STEP 2: Referral Details -->
                <div class="card shadow-sm" id="step2-card" style="display:none;">
                    <div class="card-body">
                        <h5 class="mb-3">Step 2: Add Referral(s)</h5>
                        <form action="{{ route('send_referal') }}" method="POST" id="referral-form">
                            @csrf

                            <!-- Hidden user inputs will be injected by JS -->
                            <div id="hidden-user-inputs"></div>

                            <div id="referrals-wrapper">
                                <div class="referral-block mb-4 p-3 border rounded">
                                    <h6>Referral 1</h6>
                                    <input type="text" name="referrals[0][name]" class="form-control mb-2" placeholder="Referral Name" required>
                                    <input type="email" name="referrals[0][email]" class="form-control mb-2" placeholder="Referral Email" required>
                                    <input type="text" name="referrals[0][mobile_no]" class="form-control" placeholder="Referral Mobile" required>
                                </div>
                            </div>

                            <button type="button" class="btn btn-success" onclick="addReferral()" style="background: linear-gradient(333deg, #1C6A9D 0%, #7A356B 98%);padding: 10px;
    width: 41%;
    font-size: 20px;">+ Add More</button>
                            <button type="submit" class="btn btn-primary" style="background: linear-gradient(333deg, #1C6A9D 0%, #7A356B 98%);padding: 10px; width: 41%;font-size: 20px;">Submit </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<style>
.step-indicator {
    text-align: center;
    flex: 1;
    position: relative;
}
.step-indicator .circle {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #ccc;
    color: #fff;
    font-weight: bold;
    transition: all 0.3s ease;
}
.step-indicator.active .circle {
    background: #116a9a;
}
.step-indicator.completed .circle {
    background: #28a745;
    content: "✔";
}
.step-indicator .label {
    display: block;
    margin-top: 8px;
    font-size: 14px;
    color: #555;
}
</style>

<script>
let referralCount = 1;

function completeStep1() {
    let userForm = document.getElementById('user-details-form');
    let hiddenInputsDiv = document.getElementById('hidden-user-inputs');

    hiddenInputsDiv.innerHTML = `
        <input type="hidden" name="user[name]" value="${userForm.querySelector('[name="user[name]"]').value}">
        <input type="hidden" name="user[email]" value="${userForm.querySelector('[name="user[email]"]').value}">
        <input type="hidden" name="user[mobile_no]" value="${userForm.querySelector('[name="user[mobile_no]"]').value}">
        <input type="hidden" name="user[client_code]" value="${userForm.querySelector('[name="user[client_code]"]').value}">
    `;

    // Hide step 1 card
    document.getElementById('step1-card').style.display = "none";

    // Show step 2 card
    document.getElementById('step2-card').style.display = "block";

    // Update indicators
    document.getElementById('step1-indicator').classList.add("completed");
    document.getElementById('step2-indicator').classList.add("active");
}

function addReferral() {
    let wrapper = document.getElementById('referrals-wrapper');
    wrapper.insertAdjacentHTML('beforeend', `
        <div class="referral-block mb-4 p-3 border rounded">
            <h6>Referral ${referralCount + 1}</h6>
            <input type="text" name="referrals[${referralCount}][name]" class="form-control mb-2" placeholder="Referral Name" required>
            <input type="email" name="referrals[${referralCount}][email]" class="form-control mb-2" placeholder="Referral Email" required>
            <input type="text" name="referrals[${referralCount}][mobile_no]" class="form-control" placeholder="Referral Mobile" required>
        </div>
    `);
    referralCount++;
}
</script>

@endsection
