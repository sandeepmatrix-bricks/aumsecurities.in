@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Knowledge Base
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a href="{{ route('support') }}">Support Center</a></li>
                            <li><a href="javascript:void(0);">Knowledge Base</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="knowledge-list-wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="knowledge-list">
                        <ul>
                            <li class="active"><a href="#">ODIN</a></li>
                            <li><a href="#">AERO</a></li>
                            <li><a href="#">BEYOND-MOBILE</a></li>
                            <li><a href="#">LD Addon</a></li>
                            <li><a href="#">LD Client</a></li>
                            <li><a href="#">E-KYC</a></li>
                            <li><a href="#">LD RAKSHAK</a></li>
                            <li><a href="#">LD BACKOFFICE</a></li>
                        </ul>
                    </div>
                    <div class="knowledge-text">
                        <ul class="accordion-box">
                            <li class="accordion block active-block">
                                <div class="acc-btn active">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>01</span>
                                    <h4>How to Install Odin?</h4>
                                </div>
                                <div class="acc-content current">
                                    <div class="text">
                                        <p>
                                            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. 
                                        </p>
                                        <p>
                                            It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>02</span>
                                    <h4>How to get my Trading ID?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>
                                            Voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur commodo Nunc tempor amet massa diam mauris Risus sodales interdum.
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>03</span>
                                    <h4>How to add portfolio in Market Watch?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>
                                            Laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem mattis commodo Nunc tempor amet massa diam mauris Risus sodales interdum.
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>04</span>
                                    <h4>How to add new script in portfolio?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>
                                            Optio cumque nihil impedit quo minus id quod maxime placeat facere commodo Nunc tempor amet massa diam mauris Risus sodales interdum.
                                        </p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="knowledge-sidebar">
                        <div class="adv-img">
                            <img src="{{asset('public/frontend/images/adv.png')}}" class="img-fluid">
                        </div>
                        <div class="sidebar-form-wrap">
                            <div class="form-wrap">
                                <p>Open Demat Account</p>
                                <form action="{{ route('send_account_enquiry') }}" method="post">
                                    @csrf
                                    <div class="row clearfix">
                                        <div class="form-group col-md-12">
                                            <input type="text" class="form-control" placeholder="Full Name" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" required>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <input type="text" class="form-control" placeholder="Mobile No" oninput="validate_mobile_number(this);" required>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <input type="text" class="form-control" placeholder="Email Id" oninput="validate_email(this);" required>
                                        </div>
                                        <div class="form-group col-md-12">
        										<select class="form-control" name="city" required>
        											<option value="">Select City</option>
        											<option value="Adilabad">Adilabad</option>
        											<option value="Agartala">Agartala</option>
        											<option value="Agra">Agra</option>
        											<option value="Ahmedabad">Ahmedabad</option>
        											<option value="Ahmednagar">Ahmednagar</option>
        											<option value="Aizawl">Aizawl</option>
        											<option value="Ajmer">Ajmer</option>
        											<option value="Akola">Akola</option>
        											<option value="Alappuzha">Alappuzha</option>
        											<option value="Aldona">Aldona</option>
        											<option value="Alibag">Alibag</option>
        											<option value="Aligarh">Aligarh</option>
        											<option value="Allahabad">Allahabad</option>
        											<option value="Almora">Almora</option>
        											<option value="Alwar">Alwar</option>
        											<option value="Ambala">Ambala</option>
        											<option value="Amli">Amli</option>
        											<option value="Amravati">Amravati</option>
        											<option value="Amreli">Amreli</option>
        											<option value="Amritsar">Amritsar</option>
        											<option value="Anand">Anand</option>
        											<option value="Anantapur">Anantapur</option>
        											<option value="Andaman &amp; Nicobar Island">Andaman &amp; Nicobar Island</option>
        											<option value="Angul">Angul</option>
        											<option value="Aquem">Aquem</option>
        											<option value="Auraiya">Auraiya</option>
        											<option value="Aurangabad">Aurangabad</option>
        											<option value="Azamgarh">Azamgarh</option>
        											<option value="Badgam">Badgam</option>
        											<option value="Bagalkot">Bagalkot</option>
        											<option value="Bahadurgarh">Bahadurgarh</option>
        											<option value="Bahraich">Bahraich</option>
        											<option value="Balaghat">Balaghat</option>
        											<option value="Balangir">Balangir</option>
        											<option value="Baleshwar">Baleshwar</option>
        											<option value="Baltana">Baltana</option>
        											<option value="Bambolim">Bambolim</option>
        											<option value="Banaskantha">Banaskantha</option>
        											<option value="Bandora">Bandora</option>
        											<option value="Bangalore">Bangalore</option>
        											<option value="Banka">Banka</option>
        											<option value="Banswara">Banswara</option>
        											<option value="Barabanki">Barabanki</option>
        											<option value="Baramula">Baramula</option>
        											<option value="Baran">Baran</option>
        											<option value="Bardez">Bardez</option>
        											<option value="Bardoli">Bardoli</option>
        											<option value="Bareilly">Bareilly</option>
        											<option value="Bargarh">Bargarh</option>
        											<option value="Baripada">Baripada</option>
        											<option value="Barmer">Barmer</option>
        											<option value="Barnala">Barnala</option>
        											<option value="Barpeta">Barpeta</option>
        											<option value="Barwani">Barwani</option>
        											<option value="Bastar">Bastar</option>
        											<option value="Basti">Basti</option>
        											<option value="Bazpur">Bazpur</option>
        											<option value="Begusarai">Begusarai</option>
        											<option value="Belgaum">Belgaum</option>
        											<option value="Bellary">Bellary</option>
        											<option value="Betul">Betul</option>
        											<option value="Bhadrak">Bhadrak</option>
        											<option value="Bhagalpur">Bhagalpur</option>
        											<option value="Bhandara">Bhandara</option>
        											<option value="Bharatpur">Bharatpur</option>
        											<option value="Bharuch">Bharuch</option>
        											<option value="Bhatinda">Bhatinda</option>
        											<option value="Bhavnagar">Bhavnagar</option>
        											<option value="Bhilwara">Bhilwara</option>
        											<option value="Bhind">Bhind</option>
        											<option value="Bhiwadi">Bhiwadi</option>
        											<option value="Bhiwani">Bhiwani</option>
        											<option value="Bhopal">Bhopal</option>
        											<option value="Bhubaneswar">Bhubaneswar</option>
        											<option value="Bhuj">Bhuj</option>
        											<option value="Bicholim">Bicholim</option>
        											<option value="Bid">Bid</option>
        											<option value="Bidar">Bidar</option>
        											<option value="Bijapur">Bijapur</option>
        											<option value="Bijnor">Bijnor</option>
        											<option value="Bikaner">Bikaner</option>
        											<option value="Bilaspur">Bilaspur</option>
        											<option value="Bishnupur">Bishnupur</option>
        											<option value="Bokaro">Bokaro</option>
        											<option value="Bongaigaon">Bongaigaon</option>
        											<option value="Bulandshahar">Bulandshahar</option>
        											<option value="Buldana">Buldana</option>
        											<option value="Bundi">Bundi</option>
        											<option value="Buxar">Buxar</option>
        											<option value="Calangute">Calangute</option>
        											<option value="Canacona">Canacona</option>
        											<option value="Candolim">Candolim</option>
        											<option value="Chamba">Chamba</option>
        											<option value="Champhai">Champhai</option>
        											<option value="Chandigarh">Chandigarh</option>
        											<option value="Chandrapur">Chandrapur</option>
        											<option value="Changlang">Changlang</option>
        											<option value="Chatra">Chatra</option>
        											<option value="Chennai">Chennai</option>
        											<option value="Chhatarpur">Chhatarpur</option>
        											<option value="Chhindwara">Chhindwara</option>
        											<option value="Chikmagalur">Chikmagalur</option>
        											<option value="Chitradurga">Chitradurga</option>
        											<option value="Chittaurgarh">Chittaurgarh</option>
        											<option value="Chittoor">Chittoor</option>
        											<option value="Churu">Churu</option>
        											<option value="Coimbatore">Coimbatore</option>
        											<option value="Colvale">Colvale</option>
        											<option value="Cuddalore">Cuddalore</option>
        											<option value="Cuddapah">Cuddapah</option>
        											<option value="Cuttack">Cuttack</option>
        											<option value="Dadra">Dadra</option>
        											<option value="Dalhousie">Dalhousie</option>
        											<option value="Daman">Daman</option>
        											<option value="Damoh">Damoh</option>
        											<option value="Dantewada">Dantewada</option>
        											<option value="Darbhanga">Darbhanga</option>
        											<option value="Datia">Datia</option>
        											<option value="Dausa">Dausa</option>
        											<option value="Davanagere">Davanagere</option>
        											<option value="Debagarh">Debagarh</option>
        											<option value="Dehradun">Dehradun</option>
        											<option value="Deoghar">Deoghar</option>
        											<option value="Deoria">Deoria</option>
        											<option value="Dewas">Dewas</option>
        											<option value="Dhalai">Dhalai</option>
        											<option value="Dhamtari">Dhamtari</option>
        											<option value="Dhanbad">Dhanbad</option>
        											<option value="Dhar">Dhar</option>
        											<option value="Dharamshala">Dharamshala</option>
        											<option value="Dharmapuri">Dharmapuri</option>
        											<option value="Dhemaji">Dhemaji</option>
        											<option value="Dhenkanal">Dhenkanal</option>
        											<option value="Dholpur">Dholpur</option>
        											<option value="Dhubri">Dhubri</option>
        											<option value="Dhule">Dhule</option>
        											<option value="Dibrugarh">Dibrugarh</option>
        											<option value="Dimapur">Dimapur</option>
        											<option value="Dindigul">Dindigul</option>
        											<option value="Dindori">Dindori</option>
        											<option value="Diu">Diu</option>
        											<option value="Doda">Doda</option>
        											<option value="Dohad">Dohad</option>
        											<option value="Dumka">Dumka</option>
        											<option value="Dungarpur">Dungarpur</option>
        											<option value="Durg">Durg</option>
        											<option value="Durgapur">Durgapur</option>
        											<option value="Dwarka">Dwarka</option>
        											<option value="East Godavari">East Godavari</option>
        											<option value="East Singhbhum">East Singhbhum</option>
        											<option value="Ernakulam">Ernakulam</option>
        											<option value="Erode">Erode</option>
        											<option value="Etah">Etah</option>
        											<option value="Etawah">Etawah</option>
        											<option value="Faizabad">Faizabad</option>
        											<option value="Faridabad">Faridabad</option>
        											<option value="Faridkot">Faridkot</option>
        											<option value="Farrukhabad">Farrukhabad</option>
        											<option value="Fatehabad">Fatehabad</option>
        											<option value="Fatehgarh Sahib">Fatehgarh Sahib</option>
        											<option value="Firozabad">Firozabad</option>
        											<option value="Firozpur">Firozpur</option>
        											<option value="Gadchiroli">Gadchiroli</option>
        											<option value="Gandhidham">Gandhidham</option>
        											<option value="Gandhinagar">Gandhinagar</option>
        											<option value="Gangtok">Gangtok</option>
        											<option value="Ganjam">Ganjam</option>
        											<option value="Garhwa">Garhwa</option>
        											<option value="Gautam Budh Nagar">Gautam Budh Nagar</option>
        											<option value="Gaya">Gaya</option>
        											<option value="Ghaziabad">Ghaziabad</option>
        											<option value="Ghazipur">Ghazipur</option>
        											<option value="Giridih">Giridih</option>
        											<option value="Goalpara">Goalpara</option>
        											<option value="Godda">Godda</option>
        											<option value="Golaghat">Golaghat</option>
        											<option value="Gonda">Gonda</option>
        											<option value="Gondia">Gondia</option>
        											<option value="Gopalganj">Gopalganj</option>
        											<option value="Gorakhpur">Gorakhpur</option>
        											<option value="Greater Noida">Greater Noida</option>
        											<option value="Gulbarga">Gulbarga</option>
        											<option value="Guna">Guna</option>
        											<option value="Guntur">Guntur</option>
        											<option value="Gurdaspur">Gurdaspur</option>
        											<option value="Gurgaon">Gurgaon</option>
        											<option value="Guwahati">Guwahati</option>
        											<option value="Gwalior">Gwalior</option>
        											<option value="Hailakandi">Hailakandi</option>
        											<option value="Hamirpur">Hamirpur</option>
        											<option value="Hanumangarh">Hanumangarh</option>
        											<option value="Hapur">Hapur</option>
        											<option value="Harda">Harda</option>
        											<option value="Hardoi">Hardoi</option>
        											<option value="Haridwar">Haridwar</option>
        											<option value="Hassan">Hassan</option>
        											<option value="Hathras">Hathras</option>
        											<option value="Haveri">Haveri</option>
        											<option value="Hazaribag">Hazaribag</option>
        											<option value="Hingoli">Hingoli</option>
        											<option value="Hisar">Hisar</option>
        											<option value="Hoshangabad">Hoshangabad</option>
        											<option value="Hoshiarpur">Hoshiarpur</option>
        											<option value="Hubballi-Dharwad">Hubballi-Dharwad</option>
        											<option value="Hyderabad">Hyderabad</option>
        											<option value="Idukki">Idukki</option>
        											<option value="Imphal">Imphal</option>
        											<option value="Indore">Indore</option>
        											<option value="Itanagar">Itanagar</option>
        											<option value="Jabalpur">Jabalpur</option>
        											<option value="Jagatsinghapur">Jagatsinghapur</option>
        											<option value="Jaipur">Jaipur</option>
        											<option value="Jaisalmer">Jaisalmer</option>
        											<option value="Jajapur">Jajapur</option>
        											<option value="Jalandhar">Jalandhar</option>
        											<option value="Jalaun">Jalaun</option>
        											<option value="Jalgaon">Jalgaon</option>
        											<option value="Jalna">Jalna</option>
        											<option value="Jalor">Jalor</option>
        											<option value="Jammu">Jammu</option>
        											<option value="Jamnagar">Jamnagar</option>
        											<option value="Jamshedpur">Jamshedpur</option>
        											<option value="Jamui">Jamui</option>
        											<option value="Jasidih">Jasidih</option>
        											<option value="Jaunpur">Jaunpur</option>
        											<option value="Jehanabad">Jehanabad</option>
        											<option value="Jhabua">Jhabua</option>
        											<option value="Jhajjar">Jhajjar</option>
        											<option value="Jhalawar">Jhalawar</option>
        											<option value="Jhansi">Jhansi</option>
        											<option value="Jharsuguda">Jharsuguda</option>
        											<option value="Jhunjhunu">Jhunjhunu</option>
        											<option value="Jind">Jind</option>
        											<option value="Jodhpur">Jodhpur</option>
        											<option value="Jorhat">Jorhat</option>
        											<option value="JP Nagar">JP Nagar</option>
        											<option value="Junagadh">Junagadh</option>
        											<option value="Kaithal">Kaithal</option>
        											<option value="Kala Amb">Kala Amb</option>
        											<option value="Kanchipuram">Kanchipuram</option>
        											<option value="Kangra">Kangra</option>
        											<option value="Kanker">Kanker</option>
        											<option value="Kanniyakumari">Kanniyakumari</option>
        											<option value="Kannur">Kannur</option>
        											<option value="Kanpur">Kanpur</option>
        											<option value="Kapurthala">Kapurthala</option>
        											<option value="Karaikal">Karaikal</option>
        											<option value="Karauli">Karauli</option>
        											<option value="Kargil">Kargil</option>
        											<option value="Karimganj">Karimganj</option>
        											<option value="Karimnagar">Karimnagar</option>
        											<option value="Karnal">Karnal</option>
        											<option value="Karur">Karur</option>
        											<option value="Karwar">Karwar</option>
        											<option value="Kasaragod">Kasaragod</option>
        											<option value="Kashipur">Kashipur</option>
        											<option value="Kathua">Kathua</option>
        											<option value="Katihar">Katihar</option>
        											<option value="Katni">Katni</option>
        											<option value="Kavaratti">Kavaratti</option>
        											<option value="Kawardha">Kawardha</option>
        											<option value="Kendrapara">Kendrapara</option>
        											<option value="Kendujhar">Kendujhar</option>
        											<option value="Khagaria">Khagaria</option>
        											<option value="Khajuraho">Khajuraho</option>
        											<option value="Khammam">Khammam</option>
        											<option value="Khandala">Khandala</option>
        											<option value="Kheda">Kheda</option>
        											<option value="Kheri">Kheri</option>
        											<option value="Khurda">Khurda</option>
        											<option value="Kishanganj">Kishanganj</option>
        											<option value="Kochi">Kochi</option>
        											<option value="Kodaikanal">Kodaikanal</option>
        											<option value="Kodarma">Kodarma</option>
        											<option value="Kohima">Kohima</option>
        											<option value="Kokrajhar">Kokrajhar</option>
        											<option value="Kolar">Kolar</option>
        											<option value="Kolasib">Kolasib</option>
        											<option value="Kolhapur">Kolhapur</option>
        											<option value="Kolkata">Kolkata</option>
        											<option value="Kollam">Kollam</option>
        											<option value="Koppal">Koppal</option>
        											<option value="Koraput">Koraput</option>
        											<option value="Korba">Korba</option>
        											<option value="Kota">Kota</option>
        											<option value="Kottayam">Kottayam</option>
        											<option value="Kovalam">Kovalam</option>
        											<option value="Kozhikode">Kozhikode</option>
        											<option value="Krishna">Krishna</option>
        											<option value="Krishnagiri">Krishnagiri</option>
        											<option value="Kudal">Kudal</option>
        											<option value="Kullu">Kullu</option>
        											<option value="Kupwara">Kupwara</option>
        											<option value="Kurnool">Kurnool</option>
        											<option value="Kurukshetra">Kurukshetra</option>
        											<option value="Kushinagar">Kushinagar</option>
        											<option value="Kutch">Kutch</option>
        											<option value="Lakhisarai">Lakhisarai</option>
        											<option value="Lalitpur">Lalitpur</option>
        											<option value="Latehar">Latehar</option>
        											<option value="Latur">Latur</option>
        											<option value="Leh">Leh</option>
        											<option value="Lohardaga">Lohardaga</option>
        											<option value="Lonavala">Lonavala</option>
        											<option value="Lucknow">Lucknow</option>
        											<option value="Ludhiana">Ludhiana</option>
        											<option value="Lunglei">Lunglei</option>
        											<option value="Madhepura">Madhepura</option>
        											<option value="Madhubani">Madhubani</option>
        											<option value="Madikeri">Madikeri</option>
        											<option value="Madurai">Madurai</option>
        											<option value="Mahasamund">Mahasamund</option>
        											<option value="Mahbubnagar">Mahbubnagar</option>
        											<option value="Mahe">Mahe</option>
        											<option value="Mahendragarh">Mahendragarh</option>
        											<option value="Mahesana">Mahesana</option>
        											<option value="Mahoba">Mahoba</option>
        											<option value="Mahona">Mahona</option>
        											<option value="Mainpuri">Mainpuri</option>
        											<option value="Malappuram">Malappuram</option>
        											<option value="Mamallapuram">Mamallapuram</option>
        											<option value="Mamit">Mamit</option>
        											<option value="Manali">Manali</option>
        											<option value="Mandi">Mandi</option>
        											<option value="Mandla">Mandla</option>
        											<option value="Mandsaur">Mandsaur</option>
        											<option value="Mandya">Mandya</option>
        											<option value="Mangalore">Mangalore</option>
        											<option value="Mansa">Mansa</option>
        											<option value="Marakkanam">Marakkanam</option>
        											<option value="Marcela">Marcela</option>
        											<option value="Margao">Margao</option>
        											<option value="Marigaon">Marigaon</option>
        											<option value="Mathura">Mathura</option>
        											<option value="Matli">Matli</option>
        											<option value="Medak">Medak</option>
        											<option value="Meerut">Meerut</option>
        											<option value="Moga">Moga</option>
        											<option value="Mohali">Mohali</option>
        											<option value="Mokokchung">Mokokchung</option>
        											<option value="Monterio">Monterio</option>
        											<option value="Moradabad">Moradabad</option>
        											<option value="Morena">Morena</option>
        											<option value="Mormugao">Mormugao</option>
        											<option value="Muktsar">Muktsar</option>
        											<option value="Mumbai">Mumbai</option>
        											<option value="Munger">Munger</option>
        											<option value="Mussorie">Mussorie</option>
        											<option value="Muzaffarnagar">Muzaffarnagar</option>
        											<option value="Muzaffarpur">Muzaffarpur</option>
        											<option value="Mysore">Mysore</option>
        											<option value="Nabarangapur">Nabarangapur</option>
        											<option value="Nagaon">Nagaon</option>
        											<option value="Nagapattinam">Nagapattinam</option>
        											<option value="Nagaur">Nagaur</option>
        											<option value="Nagpur">Nagpur</option>
        											<option value="Nainital">Nainital</option>
        											<option value="Nalanda">Nalanda</option>
        											<option value="Nalbari">Nalbari</option>
        											<option value="Nalgonda">Nalgonda</option>
        											<option value="Namakkal">Namakkal</option>
        											<option value="Nanded">Nanded</option>
        											<option value="Nandurbar">Nandurbar</option>
        											<option value="Narsimhapur">Narsimhapur</option>
        											<option value="Narwana">Narwana</option>
        											<option value="Nasik">Nasik</option>
        											<option value="Navi Mumbai">Navi Mumbai</option>
        											<option value="Navsari">Navsari</option>
        											<option value="Nawada">Nawada</option>
        											<option value="Nawalgarh">Nawalgarh</option>
        											<option value="Nawan Shehar">Nawan Shehar</option>
        											<option value="Nayagarh">Nayagarh</option>
        											<option value="Nellore">Nellore</option>
        											<option value="New Delhi">New Delhi</option>
        											<option value="New Tehri">New Tehri</option>
        											<option value="Nimach">Nimach</option>
        											<option value="Nizamabad">Nizamabad</option>
        											<option value="Noida">Noida</option>
        											<option value="North Goa">North Goa</option>
        											<option value="North Kannada">North Kannada</option>
        											<option value="Ooty">Ooty</option>
        											<option value="Orchha">Orchha</option>
        											<option value="Osmanabad">Osmanabad</option>
        											<option value="Pakaur">Pakaur</option>
        											<option value="Palakkad">Palakkad</option>
        											<option value="Palampur">Palampur</option>
        											<option value="Palamu">Palamu</option>
        											<option value="Pali">Pali</option>
        											<option value="Palwal">Palwal</option>
        											<option value="Panaji">Panaji</option>
        											<option value="Panchkula">Panchkula</option>
        											<option value="Panipat">Panipat</option>
        											<option value="Panna">Panna</option>
        											<option value="Paramakudi">Paramakudi</option>
        											<option value="Parbhani">Parbhani</option>
        											<option value="Patan">Patan</option>
        											<option value="Pathanamthitta">Pathanamthitta</option>
        											<option value="Pathankot">Pathankot</option>
        											<option value="Patiala">Patiala</option>
        											<option value="Patna">Patna</option>
        											<option value="Perambalur">Perambalur</option>
        											<option value="Pernem">Pernem</option>
        											<option value="Perungalathur">Perungalathur</option>
        											<option value="Phek">Phek</option>
        											<option value="Pilibhit">Pilibhit</option>
        											<option value="Pinjore">Pinjore</option>
        											<option value="Pithoragarh">Pithoragarh</option>
        											<option value="Ponda">Ponda</option>
        											<option value="Pondicherry">Pondicherry</option>
        											<option value="Porbandar">Porbandar</option>
        											<option value="Port Blair">Port Blair</option>
        											<option value="Porvorim">Porvorim</option>
        											<option value="Pouri Gharwal">Pouri Gharwal</option>
        											<option value="Pudukkottai">Pudukkottai</option>
        											<option value="Pune">Pune</option>
        											<option value="Puri">Puri</option>
        											<option value="Purnia">Purnia</option>
        											<option value="Pushkar">Pushkar</option>
        											<option value="Rae Bareli">Rae Bareli</option>
        											<option value="Raichur">Raichur</option>
        											<option value="Raigad">Raigad</option>
        											<option value="Raigarh">Raigarh</option>
        											<option value="Raipur">Raipur</option>
        											<option value="Raisen">Raisen</option>
        											<option value="Rajahmundry">Rajahmundry</option>
        											<option value="Rajauri">Rajauri</option>
        											<option value="Rajgarh">Rajgarh</option>
        											<option value="Rajkot">Rajkot</option>
        											<option value="Rajnandgaon">Rajnandgaon</option>
        											<option value="Rajsamand">Rajsamand</option>
        											<option value="Rampur">Rampur</option>
        											<option value="Ranchi">Ranchi</option>
        											<option value="Ranga Reddy">Ranga Reddy</option>
        											<option value="Ratlam">Ratlam</option>
        											<option value="Ratnagiri">Ratnagiri</option>
        											<option value="Raurkela">Raurkela</option>
        											<option value="Rayagada">Rayagada</option>
        											<option value="Rewa">Rewa</option>
        											<option value="Rewari">Rewari</option>
        											<option value="Rohtak">Rohtak</option>
        											<option value="Roorkee">Roorkee</option>
        											<option value="Ropar">Ropar</option>
        											<option value="Rudrapur">Rudrapur</option>
        											<option value="Sabarkantha">Sabarkantha</option>
        											<option value="Sagar">Sagar</option>
        											<option value="Saharanpur">Saharanpur</option>
        											<option value="Saharsa">Saharsa</option>
        											<option value="Sahibganj">Sahibganj</option>
        											<option value="Saiha">Saiha</option>
        											<option value="Salem">Salem</option>
        											<option value="Saligao">Saligao</option>
        											<option value="Samastipur">Samastipur</option>
        											<option value="Sambalpur">Sambalpur</option>
        											<option value="Sancoale">Sancoale</option>
        											<option value="Sangli">Sangli</option>
        											<option value="Sangrur">Sangrur</option>
        											<option value="Sanguem">Sanguem</option>
        											<option value="Satara">Satara</option>
        											<option value="Satna">Satna</option>
        											<option value="Sawai Madhopur">Sawai Madhopur</option>
        											<option value="sdfs">sdfs</option>
        											<option value="Sehore">Sehore</option>
        											<option value="Seoni">Seoni</option>
        											<option value="Serchhip">Serchhip</option>
        											<option value="Shahjahanpur">Shahjahanpur</option>
        											<option value="Shikohabad">Shikohabad</option>
        											<option value="Shillong">Shillong</option>
        											<option value="Shimla">Shimla</option>
        											<option value="Shimoga">Shimoga</option>
        											<option value="Shirdi">Shirdi</option>
        											<option value="Shivpuri">Shivpuri</option>
        											<option value="Sholapur">Sholapur</option>
        											<option value="Shri Ganganagar">Shri Ganganagar</option>
        											<option value="Sibsagar">Sibsagar</option>
        											<option value="Sidhi">Sidhi</option>
        											<option value="Sikar">Sikar</option>
        											<option value="Silchar">Silchar</option>
        											<option value="Silvassa">Silvassa</option>
        											<option value="Sindhudurg">Sindhudurg</option>
        											<option value="Sirmour">Sirmour</option>
        											<option value="Sirohi">Sirohi</option>
        											<option value="Sirsa">Sirsa</option>
        											<option value="Sitapur">Sitapur</option>
        											<option value="Sivaganga">Sivaganga</option>
        											<option value="Solan">Solan</option>
        											<option value="Somvarpet">Somvarpet</option>
        											<option value="Sonipat">Sonipat</option>
        											<option value="South Goa">South Goa</option>
        											<option value="South kannada">South kannada</option>
        											<option value="Srikakulam">Srikakulam</option>
        											<option value="Srinagar">Srinagar</option>
        											<option value="Sultanpur">Sultanpur</option>
        											<option value="Sundargarh">Sundargarh</option>
        											<option value="Surat">Surat</option>
        											<option value="Sylhet">Sylhet</option>
        											<option value="Tawang">Tawang</option>
        											<option value="Tezpur">Tezpur</option>
        											<option value="Thane">Thane</option>
        											<option value="Thanjavur">Thanjavur</option>
        											<option value="Theni">Theni</option>
        											<option value="Thiruvannamalai">Thiruvannamalai</option>
        											<option value="Thiruvarur">Thiruvarur</option>
        											<option value="Thoubal">Thoubal</option>
        											<option value="Thrissur">Thrissur</option>
        											<option value="Tikamgarh">Tikamgarh</option>
        											<option value="Tindivanam">Tindivanam</option>
        											<option value="Tinsukia">Tinsukia</option>
        											<option value="Tiruchirapalli">Tiruchirapalli</option>
        											<option value="Tirunelveli">Tirunelveli</option>
        											<option value="Tiruppur">Tiruppur</option>
        											<option value="Tiruvallur">Tiruvallur</option>
        											<option value="Tonk">Tonk</option>
        											<option value="Trivandrum">Trivandrum</option>
        											<option value="Tuensang">Tuensang</option>
        											<option value="Tumkur">Tumkur</option>
        											<option value="Tuticorin">Tuticorin</option>
        											<option value="Udaipur">Udaipur</option>
        											<option value="Udham Singh Nagar">Udham Singh Nagar</option>
        											<option value="Udhampur">Udhampur</option>
        											<option value="Udupi">Udupi</option>
        											<option value="Ujjain">Ujjain</option>
        											<option value="Umaria">Umaria</option>
        											<option value="Una">Una</option>
        											<option value="Unnao">Unnao</option>
        											<option value="Uttarkashi">Uttarkashi</option>
        											<option value="Vadodara">Vadodara</option>
        											<option value="Vaishali">Vaishali</option>
        											<option value="Valsad">Valsad</option>
        											<option value="Vapi">Vapi</option>
        											<option value="Varanasi">Varanasi</option>
        											<option value="Varca">Varca</option>
        											<option value="Vasco">Vasco</option>
        											<option value="Vellore">Vellore</option>
        											<option value="Vidisha">Vidisha</option>
        											<option value="Vijayawada">Vijayawada</option>
        											<option value="Villupuram">Villupuram</option>
        											<option value="Virudhunagar">Virudhunagar</option>
        											<option value="Visakhapatnam">Visakhapatnam</option>
        											<option value="Vizianagaram">Vizianagaram</option>
        											<option value="Vyara">Vyara</option>
        											<option value="Warangal">Warangal</option>
        											<option value="Wardha">Wardha</option>
        											<option value="Washim">Washim</option>
        											<option value="West Godavari">West Godavari</option>
        											<option value="West Singhbhum">West Singhbhum</option>
        											<option value="Wokha">Wokha</option>
        											<option value="Yamunanagar">Yamunanagar</option>
        											<option value="Yanam">Yanam</option>
        											<option value="Yavatmal">Yavatmal</option>
        											<option value="Zirakpur">Zirakpur</option>
        											<option value="Zunheboto">Zunheboto</option>
        										</select>
        									</div>
                                    </div>
                                    <div class="message-btn text-center">
                                        <button type="submit" class="theme-btn btn-three submit-btn" name="submit-form"><span>Submit</span></button>
                                    </div>
                                </form>
                                <!--<div class="form-side-text">
                                    <p class="small-text">(You will receive a Call & SMS from our end)</p>
                                    <span>free demat</span>
                                    <p class="small-text">account opening</p>
                                    <span>rs<span class="middium-text">5,00,000</span></span> 
                                    <p class="small-text">personal accident insurance *</p>
                                    <h6>+</h6>
                                    <span>rs<span class="middium-text">50,000</span></span> 
                                    <p class="small-text">accidental mediclaim *</p>
                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection