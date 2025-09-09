
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="row">
            <h3>inner page</h3>
        </div>
        <div class="row">
            <div class="col-md-12">
                <a href="{{ route("other",Auth::id()) }}" class="btn btn-sm btn-success">profile Page</a>
                <a href="{{ route("postpage",Auth::id()) }}" class="btn btn-sm btn-dark">post page</a>
                <a href="{{ route("logout") }}" class="btn btn-sm btn-danger">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>