@extends("backend.main")
@section("backend-content")

    <body>
        
       <div class="container">
        <div class="row">
            <div class="col-8 offset-3" style="margin-top: 100px">
                <h1 class="offset-2">View Catagories</h1>
                <table class="table" style="margin-top: 20px">
                    <thead>
                       <tr>
                        <th>Id</th>
                        <th>Title</th>
                        <th>SubTitle</th>
                        <th>Description</th>
                        <th>Edit</th>
                        <th>Delete</th>

                       </tr>
                    </thead>
                    <tbody>
                        @foreach ($post as $item)
                        <tr>
                            <td>{{$item->id}}</td>
                            <td>{{$item->title}}</td>
                            <td>{{$item->Subtitle}}</td>
                            <td>{{$item->description}}</td>
                            <td><a href="{{route('post.edit',$item->id)}}" class="btn btn-info">Eidt</a></td>
                            <td>
                                <form action="{{route('post.destroy',$item->id)}}" method="POST">
                                    @csrf
                                    @method('Delete')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>

                        </tr>
                            
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
       </div>
@endsection