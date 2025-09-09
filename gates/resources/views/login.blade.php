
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
            <div class="col-md-5">
                <div class="card my-4 shadow-sm">
                    <div class="card-header">
                        <h3>Login Page</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route("loginchack") }}" method="get">
                            @csrf
                            <div class="my-2">
                                <label for="email" class="form-label">Email Id</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                            <div class="my-2">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="my-2">
                                <input type="submit" class="btn btn-ms btn-success" value="Login">
                                <a href="/" class="btn btn-sm btn-dark">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>