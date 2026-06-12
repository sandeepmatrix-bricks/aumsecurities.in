@extends('layouts.app')
@section('content')
      <section class="breadcrumb-wrap">
        <div class="container">
          <div class="row">
            <div class="col-sm-6">
              <h2 class="breadcrumb-text">
              Mutual Fund Trading Holidays

              </h2>
            </div>
            <div class="col-sm-6">
              <div class="breadcrumb-list">
                <ul>
                  <li><a href="#">home</a></li>
                  <li><a>Mutual Funds</a></li>
                  <li><a>About Us</a></li>
                  <li><a>Mutual Fund Trading Holidays
                  </a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
    <section class="discription">
        <div class="container">
            <p>Stay informed about mutual fund holidays. This section lists all non-trading days for mutual funds, helping you plan your investment activities and transactions around these dates.</p>
        </div>
    </section>
        <div class="container">
          <div class="row">
            <div class="col-md-8">
              <section class="strock-info-wrap pricing-section sec-pad platform-style-two four-boxes shanpshot-box">
                  <h3>Trading Holidays for Mutual Funds</h3>
                  <div class="lower-box">
                  <div class="container">
            <div class="table-outer">
                <table class="pricing-table">
                    <thead class="table-header">
            <tr>
                <th>Sr. No</th>
                <th>Holidays</th>
                <th>Date</th>
                <th>Day</th>
            </tr>
        </thead>
        <tbody id="schemeData">
            <tr>
                <td >1</td>
                <td >Republic Day</td>
                <td >January 26,2024	</td>
                <td >Friday</td>
            </tr>
            <tr>
                <td >2</td>
                <td >Mahashivratri</td>
                <td >March 08,2024	</td>
                <td >Friday</td>
            </tr>
            <tr>
                <td >3</td>
                <td >Holi</td>
                <td >March 25,2024	</td>
                <td >Monday</td>
            </tr>
            <tr>
                <td >4</td>
                <td >Good Friday</td>
                <td >March 29,2024	</td>
                <td >Friday</td>
            </tr>
            <tr>
                <td >5</td>
                <td >Id-Ul-Fitr (Ramadan Eid)</td>
                <td >April 11,2024	</td>
                <td >Thursday</td>
            </tr>
            <tr>
                <td >6</td>
                <td >Shri Ram Navmi	</td>
                <td >April 17,2024	</td>
                <td >Wednesday</td>
            </tr>
            <tr>
                <td >7</td>
                <td >Maharashtra Day</td>
                <td >May 01,2024</td>
                <td >Wednesday</td>
            </tr>
            <tr>
                <td >8</td>
                <td >Bakri Id</td>
                <td >June 17,2024	</td>
                <td >Monday</td>
            </tr>
            <tr>
                <td >9</td>
                <td >Moharram</td>
                <td >July 17,2024	</td>
                <td >Wednesday</td>
            </tr>
            <tr>
                <td >10</td>
                <td >Independence Day/Parsi New Year</td>
                <td >August 15,2024	</td>
                <td >Thursday</td>
            </tr>
            <tr>
                <td >11</td>
                <td >Mahatma Gandhi Jayanti	</td>
                <td >October 02,2024	</td>
                <td >Wednesday</td>
            </tr>
            <tr>
                <td >12</td>
                <td >Diwali Laxmi Pujan	</td>
                <td >November 01,2024	</td>
                <td >Friday</td>
            </tr>
            <tr>
                <td >13</td>
                <td >Gurunanak Jayanti	</td>
                <td >November 15,2024	</td>
                <td >Friday</td>
            </tr>
            <tr>
                <td >14</td>
                <td >Christmas</td>
                <td >December 25,2024</td>
                <td >Wednesday</td>
    </table>
            </div>
        </div>
    </div>
</section>
  
            <div class="row mT50">
              <div class="col-md-12">
               <div class="company-info-wrap">
            <h3 class="title-box">Objective</h3>
                <div class="about-company">
            <p>*Muhurat Trading will be conducted.
            </p>
            <p>Timings of Muhurat Trading shall be notified subsequently.</p>
               </div>
            </div>
        </div>
    </div>

    <section class="strock-info-wrap pricing-section sec-pad platform-style-two four-boxes shanpshot-box">
                  <h3>Trading Holidays on Saturday/Sunday</h3><br><br>
                  <div class="lower-box">
                  <div class="container">
            <div class="table-outer">
                <table class="pricing-table">
                    <thead class="table-header">
            <tr>
                <th>Sr. No</th>
                <th>Holidays</th>
                <th>Date</th>
                <th>Day</th>
            </tr>
        </thead>
        <tbody id="schemeData">
            <tr>
                <td >1</td>
                <td >Dr.Baba Saheb Ambedkar Jayanti	</td>
                <td >April 14,2024		</td>
                <td >Sunday</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Shri Mahavir Jayanti	</td>
                <td>April 21,2024		</td>
                <td>Sunday</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Ganesh Chaturthi</td>
                <td>September 07,2024	</td>
                <td>Saturday</td>
            </tr>
            <tr>
                <td>4</td>
                <td>Dussehra</td>
                <td>October 12,2024	</td>
                <td>Saturday</td>
            </tr>
            <tr>
                <td>5</td>
                <td>Diwali-Balipratipada	</td>
                <td>November 02,2024		</td>
                <td>Saturday</td>
            </tr>
</tbody>
    </table>
            </div>
        </div>
    </div>
</section>
</div>


            
            <div class="col-md-4">
              <div class="banner-form">
                <h3>Maximise Your Returns
                    with <span>Zero Expenses</span>
                </h3>
                <h5>Open Account</h5>
                <form method="post" action="sendemail.php" id="contact-form" novalidate="novalidate">
                    <div class="row clearfix">
                        <div class="col-lg-12 col-md-12 col-sm-12 left-column">
                            <div class="left-content">
    
                                <div class="form-group">
                                    <input type="text" name="mobile" placeholder="Mobile Number*
                                    " required="" aria-required="true">
                                </div>
    
    
                                <div class="form-group">
                                    <input type="text" name="code" placeholder="Referral Code (Optional)" required="" aria-required="true">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="check-box">
                        <input class="check" type="checkbox" id="checkbox1">
                        <label for="checkbox1">By proceeding, you agree&nbsp;to&nbsp;all&nbsp;T&amp;C*</label>
                    </div>
                    <div class="message-btn">
                        <button type="submit" class="theme-btn btn-three" name="submit-form"><span>Open An
                                Account
                            </span></button>
                    </div>
                </form>
            </div>

            
            </div>
          </div>


        </div>
      </section>
@endsection