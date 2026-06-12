@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Edit Recharge Package</u></h4>
						<div class="card-content">
							<form action="{{route('admin.edit_recharge_package')}}" method="post">
							{{csrf_field()}}
								<input type="hidden" name="recharge_package_id" value="{{$fetch_recharge_package_details->id}}">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-6">
												<label>Package Name <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="name" id="name" placeholder="Enter Package Name" value="{{$fetch_recharge_package_details->name}}">
												
												@if ($errors->has('name'))
													<span class="text-danger">{{ $errors->first('name') }}</span>
												@endif
											</div>
											<div class="col-md-6">
												<label>Amount <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="amount" id="amount" placeholder="Enter Package Amount" value="{{round($fetch_recharge_package_details->amount)}}" oninput="this.value = this.value.replace(/[^0-9]/g, '');">

												@if ($errors->has('amount'))
													<span class="text-danger">{{ $errors->first('amount') }}</span>
												@endif
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-6">
												<label>Is Popular</label>
												<select class="form-control" name="is_popular">
													<option value="">Select Option</option>
													<option value="1" {{ $fetch_recharge_package_details->is_popular == '1' ? 'selected' : '' }}>Yes</option>
													<option value="0" {{ $fetch_recharge_package_details->is_popular == '0' ? 'selected' : '' }}>No</option>
												</select>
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