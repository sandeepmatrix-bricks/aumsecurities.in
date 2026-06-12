@extends('layouts.app')
@section('content')
<style>
    .mutual-register-1 {
        color: black;
    }

    .mutual-register-1 ul {
        list-style-type: none; /* Remove default bullets */
        padding: 0;
    }

    .mutual-register-1 ul li {
        position: relative;
        padding-left: 20px; /* Space for the custom bullet */
        margin-bottom: 10px; /* Optional: add some space between items */
    }

    .mutual-register-1 ul li::before {
        content: "•"; /* Bullet point */
        color: green; /* Green color for the bullet */
        font-size: 20px; /* Adjust the size as needed */
        position: absolute;
        left: 0;
        top: 0;
    }
</style>

    <section class="breadcrumb-wrap">
      <div class="container">
        <div class="row">
          <div class="col-sm-6">
            <h2 class="breadcrumb-text">
              About Aum Securities
            </h2>
          </div>
          <div class="col-sm-6">
            <div class="breadcrumb-list">
              <ul>
                <li><a href="#">home</a></li>
                <li><a>Mutual Funds</a></li>
                <li><a>About US</a></li>
                <li><a>Mutual Funds Registers</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>



    <section class="list-stock-info-wrap mutual-register">
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="list-stock-form-wrap text-left">
              <h2 class="text-left">Register As
              </h2>

              <div class="tabs-box">
                <div class="tab-btn-box">
                  <ul class="tab-btns tab-buttons clearfix">
                    <li class="tab-btn" data-tab="#tab-1">
                      <h5>Investor</h5>
                    </li>
                    <li class="tab-btn active-btn" data-tab="#tab-2">
                      <h5>Associate</h5>
                    </li>
                  </ul>
                </div>
                <div class="tabs-content">
                  <div class="tab" id="tab-1" style="display: none;">
                    <div class="form-wrap">
                    <form action="{{ route('send_register_detail') }}" method="post" id="registerForm">
                            @csrf
                            <input type="hidden" name="otp_create" id="otp_create" value="{{ rand(100, 999) }}">
                            <input type="hidden" class="form-control" name="as_a" value="Investor" placeholder="Name">
                            <div class="row clearfix">
                            <div class="form-group col-md-12">
                            <input type="text" class="form-control" name="name" id="name" placeholder="Name">
                            <div id="nameError" style="color: red; display: none;">Please enter a valid name (letters only).</div>
                            </div>
                            <div class="form-group col-md-12">
                            <input type="text" class="form-control" name="email" placeholder="Enter Email-Id">
                            </div>
                            <div class="form-group txtbox_onlineinvest col-md-12">
                            <input type="text" class="form-control" name="otp" id="otp" placeholder="Enter OTP">
                            <span id="get-otp1" style="cursor: pointer; color: blue;">Get OTP</span>
                            </div>
                            <div id="otpError" style="color: red; display: none;">Please enter the OTP.</div>
                            <div class="form-group col-md-12">
                            <input type="text" class="form-control" onkeypress="return isNumber(event)" maxlength="10" minlength="10" name="mobile_no" id="mobile_no" placeholder="Mobile No">
                            <div id="mobileError" style="color: red; display: none;">Please enter a valid 10-digit mobile number.</div>
                            </div>
                            <div class="form-group col-md-12">
                            <select class="form-control" name="product">
                            <option value="">Select Product</option>
                            <option value="Mutual Funds">Mutual Funds</option>
                            <option value="Bonds/NCD">Bonds/NCD</option>
                            <option value="NPS">NPS</option>
                            <option value="Corporate FDs">Corporate FDs</option>
                            </select>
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
                    <form action="{{ route('send_register_detail') }}" method="post" id="associateForm">
                    @csrf
                     <input type="hidden" name="otp_create" id="otp_create" value="{{ rand(100, 999) }}">
                    <input type="hidden" class="form-control" name="as_a" value="Associate" placeholder="Name">
                    <div class="row clearfix">
                    <div class="form-group col-md-12">
                    <input type="text" class="form-control" name="name" id="name" placeholder="Name">
                    </div>
                    <div class="form-group col-md-12">
                    <input type="text" class="form-control" name="email" placeholder="Enter Email-Id">
                    </div>
                    <div class="form-group txtbox_onlineinvest col-md-12">
                    <input type="text" class="form-control" name="otp" placeholder="Enter OTP">
                    <span id="get-otp2" style="cursor: pointer; color: blue;">Get OTP</span>
                    </div>
                    <div id="otpErrorAssociate" style="color: red; display: none;">Please enter the OTP.</div>
                    <div class="form-group col-md-12">
                    <input type="text" class="form-control" onkeypress="return isNumber(event)" maxlength="10" minlength="10" name="mobile_no" id="mobile_no" placeholder="Mobile No">
                    <div id="mobileError" style="color: red; display: none;">Please enter a valid 10-digit mobile number.</div>
                    </div>
                    <div class="form-group col-md-12">
                    <textarea class="form-control" name="comments" placeholder="Comments"></textarea>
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
          </div>
        </div>
      </div>
    </section>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#get-otp1').on('click', function() {
            var email = $('input[name="email"]').val();
            var otpCreate = $('#otp_create').val();

            if (!email) {
                alert('Please enter an email address.');
                return;
            }

            $.ajax({
                url: 'https://aumsecurities.in/mutual-funds/send-otp',
                method: 'POST',
                data: {
                    email: email,
                    otp_create: otpCreate,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        alert('OTP sent successfully!');
                    } else {
                        alert('Failed to send OTP. Please try again.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error: ' + error);
                    alert('An error occurred. Please try again.');
                }
            });
        });
    });
    </script>
<script>
    $(document).ready(function() {
        $('#get-otp2').on('click', function() {
            var email = $('input[name="email1"]').val();
            var otpCreate = $('#otp_create').val();

            if (!email) {
                alert('Please enter an email address.');
                return;
            }

            $.ajax({
                url: 'https://aumsecurities.in/mutual-funds/send-otp',
                method: 'POST',
                data: {
                    email: email,
                    otp_create: otpCreate,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        alert('OTP sent successfully!');
                    } else {
                        alert('Failed to send OTP. Please try again.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error: ' + error);
                    alert('An error occurred. Please try again.');
                }
            });
        });
    });
    </script>
<script>
   document.getElementById('registerForm').addEventListener('submit', function(event) {
        var name = document.getElementById('name').value;
        var otp = document.getElementById('otp').value;
        var mobile_no = document.getElementById('mobile_no').value;
        var nameError = document.getElementById('nameError');
        var otpError = document.getElementById('otpError');
        var mobileError = document.getElementById('mobileError');

        // Reset error visibility
        nameError.style.display = 'none';
        otpError.style.display = 'none';
        mobileError.style.display = 'none';

        // Validate name field
        var namePattern = /^[A-Za-z\s]+$/;
        if (!namePattern.test(name)) {
            nameError.style.display = 'block';
            event.preventDefault(); // Prevent form submission
        }

        // Validate OTP field
        if (!otp) {
            otpError.style.display = 'block';
            event.preventDefault(); // Prevent form submission
        }

        // Validate mobile number field
        if (mobile_no.length !== 10 || !/^[0-9]+$/.test(mobile_no)) {
            mobileError.style.display = 'block';
            event.preventDefault(); // Prevent form submission
        }
    });

    // Example logic to generate OTP (You should replace this with actual OTP generation logic)
    document.getElementById('get-otp1').addEventListener('click', function() {
        var generatedOtp = Math.floor(100000 + Math.random() * 900000); // Generate a 6-digit OTP
        document.getElementById('otp_create').value = generatedOtp;
        alert('Your OTP is: ' + generatedOtp);
    });
    
    
    
        document.getElementById('associateForm').addEventListener('submit', function(event) {
        var otp = this.querySelector('input[name="otp"]').value;
        var otpError = document.getElementById('otpErrorAssociate');

        // Reset error visibility
        otpError.style.display = 'none';

        // Validate OTP field
        if (!otp) {
            otpError.style.display = 'block';
            event.preventDefault(); // Prevent form submission
        }
    });

    // Example logic to generate OTP (You should replace this with actual OTP generation logic)
    document.getElementById('get-otp1').addEventListener('click', function() {
        var generatedOtp = Math.floor(100000 + Math.random() * 900000); // Generate a 6-digit OTP
        document.getElementById('otp_create').value = generatedOtp;
        alert('Your OTP is: ' + generatedOtp);
    });

    document.getElementById('get-otp2').addEventListener('click', function() {
        var generatedOtp = Math.floor(100000 + Math.random() * 900000); // Generate a 6-digit OTP
        document.getElementById('otp_create').value = generatedOtp;
        alert('Your OTP is: ' + generatedOtp);
    });

</script>
 <script>
	  function isNumber(evt)
		 {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true; }
		</script>
		


@endsection