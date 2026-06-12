@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Order Details</u></h4>
						<div class="card-content">
							<form action="" method="post">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-4">
												<p>Name: <strong>{{$fetch_order_details->name}}</strong></p>
											</div>
											<div class="col-md-4">
												<p>Mobile No.: <strong>{{$fetch_order_details->mobile_no}}</strong></p>
											</div>
											<div class="col-md-4">
												<p>Email: <strong>{{$fetch_order_details->email}}</strong></p>
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-4">
												<p>Pincode: <strong>{{$fetch_order_details->pincode}}</strong></p>
											</div>
											@if(!empty($fetch_order_details->landmark))
												<div class="col-md-4">
													<p>Landmark: <strong>{{$fetch_order_details->landmark}}</strong></p>
												</div>
											@endif
											<div class="col-md-4">
												<p>City: <strong>{{$fetch_order_details->city}}</strong></p>
											</div>
											@if(empty($fetch_order_details->landmark))
												<div class="col-md-4">
													<p>State: <strong>{{$fetch_order_details->state}}</strong></p>
												</div>
											@endif
										</div>
										<div class="form-group row">
											@if(!empty($fetch_order_details->landmark))
												<div class="col-md-4">
													<p>State: <strong>{{$fetch_order_details->state}}</strong></p>
												</div>
											@endif
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<p>Address: <strong>{{$fetch_order_details->address}}</strong></p>
											</div>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>


					<div class="col-md-12">
						<h4 class="box-title"><u>Order Products</u></h4>
						<div class="table-responsive">
							<table class="table table-bordered">
								<thead> 
									<tr> 
										<th>Sr No.</th>
										<th>Image</th>
										<th>Product Name</th>
										<th>Quantity</th> 
										<th>Amount</th> 
									</tr> 
								</thead> 
								<tbody> 
									<?php $i = 1; ?>
									@foreach($list_order_products as $list_order_products_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td><img src="{{asset('public/assets/images/products/'.$list_order_products_ind->img_src)}}" style="width: 150px; height:100px;"></td>
											<td>{{$list_order_products_ind->product_name}}</td> 
											<td>{{$list_order_products_ind->quantity}}</td>
											<td>Rs.{{round($list_order_products_ind->product_amount)}}</td> 
										</tr> 
									@endforeach
								</tbody> 
							</table>
						</div><br/>
					</div>


					<div class="col-md-12">
						<h4 class="box-title"><u>Order Summary</u></h4>
						<div class="card-content">
							<form action="" method="post">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-4">
												<p>Order Amount: <strong>Rs.{{round($fetch_order_details->order_amount)}}</strong></p>
											</div>
											<div class="col-md-4">
												<p>GST (18%): <strong>Rs.{{round($fetch_order_details->gst_amount)}}</strong></p>
											</div>
											<div class="col-md-4">
												<p>Total Order Amount: <strong>Rs.{{round($fetch_order_details->total_order_amount)}}</strong></p>
											</div>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>