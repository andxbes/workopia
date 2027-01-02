@extends( 'layout' )


@section( 'title' )
    Create Job
@endsection
@section( 'content' )
    <h1>Create New Job</h1>
    <form action="" method="POST">
        <input type="text" name="title" placeholder="title">
        <textarea name="description" placeholder="title"></textarea>
        <button type="submit">Submit</button>
    </form>
@endsection
