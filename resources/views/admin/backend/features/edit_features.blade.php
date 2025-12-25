@extends('admin.admin_master')
@section('admin')
<script src="https://code.jquery.com/jquery-2.2.4.min.js" integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44=" crossorigin="anonymous"></script>
         <div class="content">

                    <!-- Start Content-->
                    <div class="container-xxl">

                        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                            <div class="flex-grow-1">
                                <h4 class="fs-18 fw-semibold m-0">Update Features</h4>
                            </div>
                        </div>
    <div class="tab-pane pt-4" id="profile_setting" role="tabpanel" aria-labelledby="setting_tab">

            <div class="row">
                <div class="col-lg-12 col-xl-12">
                    <div class="card border mb-0">

                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col">                      
                                    <h4 class="card-title mb-0">Update Features</h4>                      
                                </div><!--end col-->                                                       
                            </div>
                        </div>

                        <form action="{{ route('update.features') }}" method="post" >
                            @csrf
                      <div class="card-body">
                        <input type="hidden" name="id" value="{{ $feature->id }}">
                            <div class="form-group mb-3 row">
                                <label class="form-label"> Title</label>
                                <div class="col-lg-12 col-xl-12">
                                    <input class="form-control" value="{{ $feature->title }}" type="text" name="title" >
                                </div>
                            </div>
                                   <div class="form-group mb-3 row">
                                <label class="form-label"> Icon</label>
                                <div class="col-lg-12 col-xl-12">
                                    <input class="form-control" value="{{ $feature->icon }}" type="text" name="icon" >
                                </div>
                            </div>

                            <div class="form-group mb-3 row">
                                <label class="form-label"> Description</label>
                                <div class="col-lg-12 col-xl-12">
                                    <textarea name="description" class="form-control" placeholder="Required example" >{{$feature->description}}</textarea>
                                </div>
                            </div>
                              <button type="submit" class="btn btn-primary">Update Changes</button>
                      </div>
                    </form>
             

                        </div><!--end card-body-->
                </div>
    </div>

        </div>
    </div> <!-- end education -->


    <script type="text/javascript">
      $(document).ready(function(){
        $("#image").change(function(e){
            var reader=new FileReader();
            reader.onload=function(e){
                $("#showImage").attr('src',e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        })
      })
    </script>
                              
@endsection