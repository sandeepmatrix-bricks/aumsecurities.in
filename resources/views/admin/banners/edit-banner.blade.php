@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Edit Banner</u></h4>
						<div class="card-content">
						<form action="{{route('admin.edit_banner')}}" method="post" enctype="multipart/form-data">
						{{csrf_field()}}
                            <input type="hidden" name="banner_id" value="{{$fetch_banner_details->id}}">
							<div class="row">
								<div class="col-md-8">
									<div class="form-group row">
										<div class="col-md-12">
											<label>Title <span class="text-danger"> *</span></label>
											<input type="text" class="form-control" name="title" placeholder="Enter Title" value="{{$fetch_banner_details->title}}">

											@if ($errors->has('title'))
												<span class="text-danger">{{ $errors->first('title') }}</span>
											@endif
										</div>
									</div>
									<div class="form-group row">
										<div class="col-md-12">
											<label>Sub-Title <span class="text-danger"> *</span></label>
											<input type="text" class="form-control" name="sub_title" placeholder="Enter Sub-Title" value="{{$fetch_banner_details->sub_title}}">

											@if ($errors->has('sub_title'))
												<span class="text-danger">{{ $errors->first('sub_title') }}</span>
											@endif
										</div>
									</div>
									{{-- <div class="form-group row">
										<div class="col-md-12">
											<label>Link</label>
											<input type="text" class="form-control" name="link" placeholder="Enter Link" value="{{$fetch_banner_details->link}}">
										</div>
									</div> --}}
									<div class="form-group row">
										<div class="col-md-6">
											<label>Background Image <span class="text-danger"> *</span></label>
											<input type="file" class="form-control" id="bg_img_src" name="bg_img_src" accept="image/*">
											<input type="hidden" name="old_bg_img_src" value="{{$fetch_banner_details->bg_img_src}}">

											@if ($errors->has('bg_img_src'))
												<span class="text-danger">{{ $errors->first('bg_img_src') }}</span>
											@endif
										</div>
									</div>
									<div class="form-group row">
										<div class="col-md-12">
											<div class="bg-image-preview" id="bg_img_preview">
												<img src="{{asset('public/assets/images/banners/'.$fetch_banner_details->bg_img_src)}}" alt="Banner Image">
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group row">
										<div class="col-md-12">
											<label>Image <span class="text-danger"> *</span></label>
											<input type="file" class="form-control" id="img_src" name="img_src" accept="image/*">
											<input type="hidden" name="old_img_src" value="{{$fetch_banner_details->img_src}}">

											@if ($errors->has('img_src'))
												<span class="text-danger">{{ $errors->first('img_src') }}</span>
											@endif

											<div class="image-preview" id="img_preview">
												<img src="{{asset('public/assets/images/banners/'.$fetch_banner_details->img_src)}}" alt="Image">
											</div>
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
		
		<script>
			document.addEventListener('DOMContentLoaded', function () {
				//	BG Image
				const bg_img_src = document.getElementById('bg_img_src');
				const bg_img_preview = document.getElementById('bg_img_preview');

				bg_img_src.addEventListener('change', function () {
					bg_preview_image(bg_img_src, bg_img_preview);
				});

				function bg_preview_image(input, preview) 
				{
					if(input.files && input.files[0]) 
					{
						const reader = new FileReader();
						reader.onload = function(e){
							preview.querySelector('img').setAttribute('src', e.target.result);
						};
						reader.readAsDataURL(input.files[0]);
					}
				}

				//	Image
				const img_src = document.getElementById('img_src');
				const img_preview = document.getElementById('img_preview');

				img_src.addEventListener('change', function () {
					preview_image(img_src, img_preview);
				});

				function preview_image(input, preview) 
				{
					if(input.files && input.files[0]) 
					{
						const reader = new FileReader();
						reader.onload = function(e){
							preview.querySelector('img').setAttribute('src', e.target.result);
						};
						reader.readAsDataURL(input.files[0]);
					}
				}
			});
		</script>

		<style>
			.bg-image-preview 
			{
				width: 100%;
				height: 400px;
				margin-top: 10px;
			}

			.bg-image-preview img 
			{
				width: 100%;
				max-height: 100%;
				border: 1px solid #ccc;
			}

			.image-preview 
			{
				width: 100%;
				height: 200px;
				margin-top: 10px;
			}

			.image-preview img 
			{
				max-width: 100%;
				max-height: 100%;
				border: 1px solid #ccc;
			}
		</style>
