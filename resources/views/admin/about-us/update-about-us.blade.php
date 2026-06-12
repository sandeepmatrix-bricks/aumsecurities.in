@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Update About Us</u></h4>
						<div class="card-content">
							<form action="{{route('admin.update_about_us')}}" method="post" enctype="multipart/form-data">
							{{csrf_field()}}
								<div class="row">
									@php
										$fetch_about_us_details = DB::table('about_us')
																->where('id','=','1')
																->first();
									@endphp

									@if($fetch_about_us_details)
										<div class="col-md-12">
											<div class="form-group row">
												<div class="col-md-12">
													<label>Title <span class="text-danger"> *</span></label>
													<input type="text" class="form-control" name="title" id="title" placeholder="Enter Title" value="{{$fetch_about_us_details->title}}">

													@if ($errors->has('title'))
														<span class="text-danger">{{ $errors->first('title') }}</span>
													@endif
												</div>
											</div>
											<div class="form-group row">
												<div class="col-md-12">
													<label>Short Description <span class="text-danger"> *</span></label>
													<textarea class="form-control editor" name="short_description" id="short_description" placeholder="Enter Short Description">{{$fetch_about_us_details->short_description}}</textarea>

													@if ($errors->has('short_description'))
														<span class="text-danger">{{ $errors->first('short_description') }}</span>
													@endif
												</div>
											</div>
											<div class="form-group row">
												<div class="col-md-12">
													<label>Description <span class="text-danger"> *</span></label>
													<textarea class="form-control editor" name="description" id="description" placeholder="Enter Description">{{$fetch_about_us_details->description}}</textarea>

													@if ($errors->has('description'))
														<span class="text-danger">{{ $errors->first('description') }}</span>
													@endif
												</div>
											</div>
										</div>
									@else
										<div class="col-md-12">
											<div class="form-group row">
												<div class="col-md-12">
													<label>Title <span class="text-danger"> *</span></label>
													<input type="text" class="form-control" name="title" id="title" placeholder="Enter Title">

													@if ($errors->has('title'))
														<span class="text-danger">{{ $errors->first('title') }}</span>
													@endif
												</div>
											</div>
											<div class="form-group row">
												<div class="col-md-12">
													<label>Short Description <span class="text-danger"> *</span></label>
													<textarea class="form-control editor" name="short_description" id="short_description" placeholder="Enter Short Description"></textarea>

													@if ($errors->has('short_description'))
														<span class="text-danger">{{ $errors->first('short_description') }}</span>
													@endif
												</div>
											</div>
											<div class="form-group row">
												<div class="col-md-12">
													<label>Description <span class="text-danger"> *</span></label>
													<textarea class="form-control editor" name="description" id="description" placeholder="Enter Description"></textarea>

													@if ($errors->has('description'))
														<span class="text-danger">{{ $errors->first('description') }}</span>
													@endif
												</div>
											</div>
										</div>
									@endif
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