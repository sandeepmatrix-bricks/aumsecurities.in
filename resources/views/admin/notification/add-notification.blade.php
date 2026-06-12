@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Add Notification</u></h4>
						<div class="card-content">
							<form action="{{route('admin.add_notification')}}" method="post">
							{{csrf_field()}}
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-12">
												<label>Title <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="title" placeholder="Enter Your Title" required>
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Message <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="message" placeholder="Enter Your Message" required>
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