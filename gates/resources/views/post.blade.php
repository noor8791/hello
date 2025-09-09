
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
            <h3>Other User</h3>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-12 d-flex justify-content-end">
                        <a href="" class="btn btn-sm btn-success">Add Now</a>
                        <a href="{{ route("inner") }}" class="btn btn-sm btn-primary">kack</a>
                    </div>
                </div>
                <table class="table table-striped table-bordered border-primary mt-2">
                   <tr>
                    <th>Id</th>
                    <th>title</th>
                    <th>Description</th>
                    <th>edit</th>
                    <th>delete</th>
                   </tr>
                   @foreach ($user as $item)
                     <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->description }}</td>
                        <td><a href="" class="btn btn-sm btn-danger">edit</a></td>
                        <td><a href="" class="btn btn-sm btn-primary">edit</a></td>
                     </tr>
                   @endforeach
                </table>
            </div>
        </div>
    </div>
</body>
</html>