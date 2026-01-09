@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Feedback List</h2>
    <a href="{{ route('feedback.create') }}" class="btn btn-primary mb-3">Add New Feedback</a>
    @if($feedbacks->isEmpty())
        <p>No feedback available.</p>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($feedbacks as $feedback)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $feedback->name }}</td>
                        <td>{{ $feedback->email }}</td>
                        <td>{{ $feedback->message }}</td>
                        <td>
                            <a href="{{ route('feedback.edit', $feedback->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('feedback.destroy', $feedback->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this feedback?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
