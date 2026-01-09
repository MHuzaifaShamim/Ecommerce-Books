@extends("backend.main")
@section("backend-content")
    <body>
        
       <div class="container">
        <div class="row">
            <div class="col-8 offset-4" style="margin-top: 70px">
                <h1>Add Book</h1>
                <form action="{{route('book.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label for="">Title</label>
                    <input type="text" name="Title" class="form-control">
                    <label for="">Description</label>
                    <input type="text" name="Description" class="form-control">
                    <label for="">Price</label>
                    <input type="text" name="Price" class="form-control">
                    <label for="">Image</label>
                    <input type="file" name="Image" class="form-control">
                    <select name="post_id" id="">
                        @foreach ($post as $p)
                        <option value="{{$p->id}}">{{$p->title}}</option>
                        @endforeach
                    </select>
                    <input type="Submit" value="Add Product" class="btn btn-info mt-5">
                </form>
            </div>
        </div>
       </div>
       @endsection