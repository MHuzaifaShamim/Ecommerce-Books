@extends("backend.main")
@section("backend-content")

    <body>
        <div class="container">
            <div class="row">
                <div class="col-8 offset-3" style="margin-top: 70px">
                    <h1>Add Book</h1>
                    <form action="{{route('book.update',$book->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <label for="">Title</label>
                        <input type="text" name="Title" class="form-control" value="{{$book->Title}}">
                        <label for="">Description</label>
                        <input type="text" name="Description" class="form-control" value="{{$book->Description}}">
                        <label for="">Price</label>
                        <input type="text" name="Price" class="form-control" value="{{$book->Price}}">
                        <label for="">Image</label>
                        <input type="file" name="Image" class="form-control">
                        {{-- Display image --}}
                        <img src="{{asset('Image/'.$book->Image)}}" alt="" width="50px">
                        <br>
                        <input type="Submit" value="Add Product" class="btn btn-info mt-3">
                    </form>
                </div>
            </div>
           </div>
      @endsection