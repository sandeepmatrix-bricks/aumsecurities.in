@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Update Basic Details</u></h4>
						<div class="card-content">
							<form action="{{route('admin.update_basic_details')}}" method="post">
							{{csrf_field()}}
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-6">
												<label>Chat Time (in minutes) <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="chat_time" placeholder="Enter Chat Time" value="{{$fetch_basic_details->chat_time}}" oninput="this.value = this.value.replace(/[^0-9]/g, '');"  maxlength="2">

												@if ($errors->has('chat_time'))
													<span class="text-danger">{{ $errors->first('chat_time') }}</span>
												@endif
											</div>
											<div class="col-md-6">
												<label>Video Call Time (in minutes) <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="video_call_time" placeholder="Enter Video Call Time" value="{{$fetch_basic_details->video_call_time}}" oninput="this.value = this.value.replace(/[^0-9]/g, '');"  maxlength="2">

												@if ($errors->has('video_call_time'))
													<span class="text-danger">{{ $errors->first('video_call_time') }}</span>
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
