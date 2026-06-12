@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Edit FAQ</u></h4>
						<div class="card-content">
							<form action="{{route('admin.edit_faq')}}" method="post" enctype="multipart/form-data">
							{{csrf_field()}}
								<input type="hidden" name="faq_id" value="{{$fetch_faq_details->id}}">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-12">
												<label>Title <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="title" id="title" placeholder="Enter Title" value="{{$fetch_faq_details->title}}">

												@if ($errors->has('title'))
													<span class="text-danger">{{ $errors->first('title') }}</span>
												@endif
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Description <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="description" id="description" placeholder="Enter Description" value="{{$fetch_faq_details->description}}">

												@if ($errors->has('description'))
													<span class="text-danger">{{ $errors->first('description') }}</span>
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
