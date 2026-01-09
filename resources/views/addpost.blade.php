@extends("backend.main")
@section("backend-content")
    </head>

    <body>
        <div class="container">
            <div class="row">
                <div class="col-8 offset-4" style="margin-top: 70px">
                    <h1>Add Categroies</h1>
                    <form action="{{route('post.store')}}" method="POST">
                        @csrf
                        <label for="">Title</label>
                            <input type="text" name="title" id="" class="form-control">
                            <label for="">Subtitle</label>
                            <input type="text" name="Subtitle" id="" class="form-control">
                            <label for="">Description</label>
                            <input type="text" name="description" id="" class="form-control">
                            <input type="submit" value="Add Categroies" class="btn btn-info mt-3">
                    </form>
                </div>
            </div>
        </div>


        
@endsection