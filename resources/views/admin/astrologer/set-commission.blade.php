@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Set Amount & Commission</u></h4>
						<div class="card-content">
							<form action="{{route('admin.set_commission')}}" method="post" enctype="multipart/form-data">
							{{csrf_field()}}
								<input type="hidden" name="astrologer_id" value="{{$fetch_astrologer_details->id}}">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-6">
												<label>Amount <span class="text-danger"> *</span></label>
												
												@if(isset($fetch_astrologer_details->amount))
													<input type="text" class="form-control" name="amount" placeholder="Enter Amount" value="{{$fetch_astrologer_details->amount}}" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
												@else
													<input type="text" class="form-control" name="amount" placeholder="Enter Amount" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
												@endif
												
												@if ($errors->has('amount'))
													<span class="text-danger">{{ $errors->first('amount') }}</span>
												@endif
											</div>
											<div class="col-md-6">
												<label>Commission (in %) <span class="text-danger"> *</span></label>
												
												@if(isset($fetch_astrologer_details->commission))
													<input type="text" class="form-control" name="commission" placeholder="Enter Commission" value="{{$fetch_astrologer_details->commission}}" oninput="this.value = this.value.replace(/[^0-9]/g, '');"  maxlength="2" required>
												@else
													<input type="text" class="form-control" name="commission" placeholder="Enter Commission" oninput="this.value = this.value.replace(/[^0-9]/g, '');"  maxlength="2" required>
												@endif
												
												@if ($errors->has('commission'))
													<span class="text-danger">{{ $errors->first('commission') }}</span>
												@endif
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-6">
												<label>Report Amount <span class="text-danger"> *</span></label>
												
												@if(isset($fetch_astrologer_details->report_amount))
													<input type="text" class="form-control" name="report_amount" placeholder="Enter Report Amount" value="{{$fetch_astrologer_details->report_amount}}" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
												@else
													<input type="text" class="form-control" name="report_amount" placeholder="Enter Report Amount" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
												@endif
												
												@if ($errors->has('report_amount'))
													<span class="text-danger">{{ $errors->first('report_amount') }}</span>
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