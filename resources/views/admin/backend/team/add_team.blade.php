@extends('admin.admin_master')
@section('admin')
<script src="https://code.jquery.com/jquery-2.2.4.min.js" integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44=" crossorigin="anonymous"></script>
         <div class="content">

                    <!-- Start Content-->
                    <div class="container-xxl">

                        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                            <div class="flex-grow-1">
                                <h4 class="fs-18 fw-semibold m-0">All Team Members</h4>
                            </div>
                        </div>
    <div class="tab-pane pt-4" id="profile_setting" role="tabpanel" aria-labelledby="setting_tab">

            <div class="row">
                <div class="col-lg-12 col-xl-12">
                    <div class="card border mb-0">

                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col">                      
                                    <h4 class="card-title mb-0">All Team Members</h4>                      
                                </div><!--end col-->                                                       
                            </div>
                        </div>

                        <form id="myForm" action="{{ route('store.team') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="">
                      <div class="card-body">
                            <div class="form-group mb-3 row">
                                <label class="form-label"> Name</label>
                                <div class="form-group col-lg-12 col-xl-12">
                                    <input class="form-control" type="text" name="name">
                                </div>
                            </div>
                                   <div class="form-group mb-3 row">
                                <label class="form-label"> Position</label>
                                <div class="form-group col-lg-12 col-xl-12">
                                <input class="form-control" type="text" name="position">

                                </div>
          

                                   <div class="form-group mb-3 row">
                                <label class="form-label"> Image</label>
                                <div class="col-lg-12 col-xl-12">
                                    <input type="file" class="form-control" name="image" id="image">
                                 
                                </div>
                            </div>
                                   <div class="form-group mb-3 row">
                                <div class="col-lg-12 col-xl-12">
                                   <img src="" alt="" srcset="" width="100px" id="showImage" class="rounded-circle avatar-xxl img-thumbnail float-start" >
                                 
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

        <script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                name: {
                    required : true,
                }, 
                position: {
                    required : true,
                }, 
                
            },
            messages :{
                name: {
                    required : 'Please Enter Name',
                }, 
                  position: {
                    required : 'Please Enter Positon',
                }, 
                 

            },
            errorElement : 'span', 
            errorPlacement: function (error,element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight : function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight : function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            },
        });
    });
    
</script>
                              
@endsection