@extends("layouts.app")
@section("title","Signin")

@section("content")

<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-4">
            @include("partials.message")
            <h1 class="text-center my-4">Your Fun Project</h1>
            <div>Signup new user accoount</div>
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{route('post.register')}}" method="post">
                        @csrf
                        <div class="form-grop md-3">
                            <label for="name">Name</label>
                            <input type="text" name="name" class="form-control">
                            @error("name")
                            <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="form-grop md-3">
                            <label for="email">E-mail</label>
                            <input type="email" name="email" class="form-control">
                            @error("email")
                            <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="password">password</label>
                            <input type="password" name="password" class="form-control">
                            @error("password")
                            <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="confirm_password">Confirm password</label>
                            <input type="password" name="confirm_password" class="form-control">
                            @error("confirm_password")
                            <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <button class="btn btn-primary">Signin</button>
                        </div>
                    </form>
                </div>

            </div>
            <div>Already have an account? <a href="{{route("login") }}">Signin</a></div>

        </div>

    </div>
</div>
@stop