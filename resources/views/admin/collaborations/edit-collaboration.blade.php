@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Edit Collaboration</u></h4>
						<div class="card-content">
							<form action="{{route('admin.edit_collaboration')}}" method="post" enctype="multipart/form-data">
							{{csrf_field()}}
								<input type="hidden" name="collaboration_id" value="{{$fetch_collaboration_details->id}}">
								<div class="row">
									<div class="col-md-8">
										<div class="form-group row">
											<div class="col-md-12">
												<label>Name <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="name" id="name" placeholder="Enter Name" value="{{$fetch_collaboration_details->name}}">
												<input type="hidden" class="form-control" name="slug" id="slug" value="{{$fetch_collaboration_details->slug}}">

												@if ($errors->has('name'))
													<span class="text-danger">{{ $errors->first('name') }}</span>
												@endif
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Sub-Title <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="sub_title" placeholder="Enter Sub-Title" value="{{$fetch_collaboration_details->sub_title}}">

												@if ($errors->has('sub_title'))
													<span class="text-danger">{{ $errors->first('sub_title') }}</span>
												@endif
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Video URL (Youtube Link) <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="video_src" placeholder="Enter Video URL" value="{{$fetch_collaboration_details->video_src}}">

												@if ($errors->has('video_src'))
													<span class="text-danger">{{ $errors->first('video_src') }}</span>
												@endif
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group row">
											<div class="col-md-12">
												<label>Image <span class="text-danger"> *</span></label>
												<input type="file" class="form-control" id="img_src" name="img_src" accept="image/*">
												<input type="hidden" name="old_img_src" value="{{$fetch_collaboration_details->img_src}}">

												@if ($errors->has('img_src'))
													<span class="text-danger">{{ $errors->first('img_src') }}</span>
												@endif

												<div class="image-preview" id="img_preview">
													<img src="{{asset('public/assets/images/collaborations/'.$fetch_collaboration_details->img_src)}}" alt="Image">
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
            document.addEventListener("DOMContentLoaded", function() {
                const titleInput = document.getElementById("name");
                const slugInput = document.getElementById("slug");
                
                titleInput.addEventListener("input", function() {
                    const titleValue = titleInput.value;
                    const slugValue = titleValue
                    .toLowerCase()
                    .replace(/ /g, "-")
                    .replace(/[^\w-]/g, "");
                    
                    slugInput.value = slugValue;
                });
            });
        </script>
		
		<script>
			document.addEventListener('DOMContentLoaded', function () {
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
