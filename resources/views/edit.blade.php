@extends("backend.main")
@section("backend-content")

    <body>
       <div class="container">
        <div class="row">
            <div class="col-8 offset-3" style="margin-top: 70px">
                <h1>Add Catagories</h1>
                <form action="{{route('post.update',$post->id)}}" method="POST">
                    @csrf
                    @method('PUT')
                    <label for="">Title</label>
                    <input type="text" name="title" id="" class="form-control" value="{{$post->title}}">
                    <label for="">Subtitle</label>
                    <input type="text" name="Subtitle" id="" class="form-control" value="{{$post->Subtitle}}">
                    <label for="">Description</label>
                    <input type="text" name="description" id="" class="form-control" value="{{$post->description}}">
                    <input type="submit" value="Add Post" class="btn btn-info mt-3">
                </form>
            </div>
        </div>
       </div>
@endsection
