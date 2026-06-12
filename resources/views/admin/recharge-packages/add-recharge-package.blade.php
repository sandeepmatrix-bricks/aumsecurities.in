@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Add Recharge Package</u></h4>
						<div class="card-content">
							<form action="{{route('admin.add_recharge_package')}}" method="post">
							{{csrf_field()}}
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-6">
												<label>Package Name <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="name" id="name" placeholder="Enter Package Name">
												
												@if ($errors->has('name'))
													<span class="text-danger">{{ $errors->first('name') }}</span>
												@endif
											</div>
											<div class="col-md-6">
												<label>Amount <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="amount" id="amount" placeholder="Enter Package Amount" oninput="this.value = this.value.replace(/[^0-9]/g, '');">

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
													<option value="1">Yes</option>
													<option value="0">No</option>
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