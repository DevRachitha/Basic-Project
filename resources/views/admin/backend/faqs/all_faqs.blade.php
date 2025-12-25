@extends('admin.admin_master')
@section('admin')
         <div class="content">

                    <!-- Start Content-->
                    <div class="container-xxl">

                        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                            <div class="flex-grow-1">
                                <h4 class="fs-18 fw-semibold m-0">All Faqs</h4>
                            </div>
                        </div>

                             <!-- Datatables  -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">

                               
                                    <div class="card-body">
                                        <table id="datatable" class="table table-bordered dt-responsive table-responsive nowrap">
                                            <thead>
                                            <tr>
                                                <th>Sl</th>
                                                <th>Title</th>
                                                <th>Description</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($faqs as $key=>$faq)
                                                <tr>
                                                    <td>{{$key+1}}</td>
                                                    <td>{{$faq->title}}</td>
                                                    <td>{{Str::limit($faq->description,50,'....')}}</td>
                                                    <td>
                                                        <a href="{{ route('edit.faqs',$faq->id) }}" class="btn btn-success btn-sm">Edit</a>
                                                        <a href="{{ route('delete.faqs',$faq->id) }}" class="btn btn-danger btn-sm" id=delete>Delete</a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                          
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
         </div>

@endsection