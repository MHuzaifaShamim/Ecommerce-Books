@extends("backend.main")
@section("backend-content")

    <body>
        <div class="container">
            <div class="row">
                <div class="col-8 offset-3" style="margin-top: 70px">
                    <h1>View Book</h1>
                    <table class="table">
                        <thead>
                           <tr>
                            <th>Id</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Post Title</th>
                            <th>Images</th>
                            <th>Edit</th>
                            <th>Delete</th>
    
                           </tr>
                        </thead>
                        <tbody>
                            @foreach ($books as $b)
                                 <tr>
                                 <td>{{$b->id}}</td>
                                 <td>{{$b->Title}}</td> 
                                 <td>{{$b->Description}}</td> 
                                 <td>{{$b->Price}}</td>  
                                 <td>{{$b->post ? $b->post->title : 'no post found'}}</td>   
                                 <td><img src="{{asset('Image/'.$b->Image)}}" alt="" style="width: 50px"></td>
                                 <td><a href="{{route('book.edit',$b->id)}}" class="btn btn-success">Edit</a></td>
                                 <td>
                                 <form action="{{route('book.destroy',$b->id)}}" method="POST">
                                 @csrf
                                 @method('DELETE')    
                                 <button type="submit" class="btn btn-danger">Delete</button>
                                 </form>  
                             </td>
                         
                                 </tr>                               
                            @endforeach
                     </table>
                </div>
            </div>
           </div>
           @endsection