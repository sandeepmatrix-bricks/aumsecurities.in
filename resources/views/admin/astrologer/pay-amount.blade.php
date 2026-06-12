@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Pay Amount</u></h4>
						<div class="card-content">
							<form action="{{route('admin.pay_amount')}}" method="post">
							{{csrf_field()}}
								<input type="hidden" name="request_id" value="{{$fetch_request_details->id}}">
								<input type="hidden" name="astrologer_id" value="{{$fetch_request_details->astrologer_id}}">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-6">
												<label>Request Amount <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="request_amount" value="{{ round($fetch_request_details->request_amount) }}" readonly>
											</div>
											<div class="col-md-6">
												<label>Pending Amount <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="pending_amount" value="{{ round($fetch_request_details->pending_amount) }}" readonly>
											</div>
										</div>	
										<div class="form-group row">
											<div class="col-md-12">
												<label>Pay Amount <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="paid_amount" placeholder="Enter Amount" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
												
												@if ($errors->has('paid_amount'))
													<span class="text-danger">{{ $errors->first('paid_amount') }}</span>
												@endif
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<button type="submit" name="submit" class="btn btn-primary btn-sm waves-effect waves-light">Submit</button>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>