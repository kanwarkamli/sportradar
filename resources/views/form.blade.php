<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add New Entry</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
</head>
<body>
<div class="container">
    <h1>Add New Entry</h1>

    @if(Session::has('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
            @php
                Session::forget('success');
            @endphp
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Foul!</strong> Please check your inputs.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url('store') }}">

        {{ csrf_field() }}

        <div class="mb-3">
            <label class="form-label" for="inputName">Author Name:</label>
            <input
                type="text"
                name="name"
                id="inputName"
                class="form-control @error('name') is-invalid @enderror"
                placeholder="Name">

            @error('name')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="inputAddress">Author Address:</label>
            <input
                type="text"
                name="address"
                id="inputAddress"
                class="form-control @error('address') is-invalid @enderror"
                placeholder="Address">

            @if ($errors->has('address'))
                <span class="text-danger">{{ $errors->first('address') }}</span>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label" for="inputAge">Author Age:</label>
            <input
                type="text"
                name="age"
                id="inputAge"
                class="form-control @error('age') is-invalid @enderror"
                placeholder="Age">

            @if ($errors->has('age'))
                <span class="text-danger">{{ $errors->first('age') }}</span>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label" for="inputBookTitle">Book Title:</label>
            <input
                type="text"
                name="title"
                id="inputBookTitle"
                class="form-control @error('title') is-invalid @enderror"
                placeholder="Book Title">

            @if ($errors->has('title'))
                <span class="text-danger">{{ $errors->first('title') }}</span>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label" for="inputReleaseDate">Release Date:</label>
            <input
                type="text"
                name="release_date"
                id="inputReleaseDate"
                class="date form-control @error('release_date') is-invalid @enderror"
                placeholder="Release Date">

            @if ($errors->has('release_date'))
                <span class="text-danger">{{ $errors->first('release_date') }}</span>
            @endif
        </div>

        <div class="mb-3">
            <button class="btn btn-success btn-submit">Submit</button>
            <a class="btn btn-primary" href="{{ url('view') }}" role="button">Show Data</a>
        </div>
    </form>
</div>
</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.3/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript">
    $(function() {
        $('.date').datepicker();
    });
</script>
</html>
