@extends('layouts.frontlayout')

@section('content')

<div class="container">
   <h1 class="my-4">Последние посты</h1>
    <a href="/posts/create" class="btn btn-success">Добавить</a>
    @foreach($posts as $post)


        <div class="card m-3" >
            <div class="row g-0"  >
                <div class="col-md-4">
                    <img src="{{$post->image}}" class="img-fluid rounded-start" alt="..." width="244" height="182">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title">{{$post['title']}}</h5>
                        <p class="card-text">{{$post['description']}}.</p>
                        <p class="card-text">
                            <small class="text-body-secondary">
                                <a href="/posts/{{$post->id}}" class="btn btn-primary">Подробнее</a>
                                <a href="/posts/edit/{{$post->id}}" class="btn btn-warning">Редактировать</a>
                                <a href="/posts/remove/{{$post->id}}" class="btn btn-danger">Удалить</a>
                            </small>
                        </p>
                    </div>
                </div>
            </div>
        </div>


    @endforeach
    <div class="row">
        <div class="col-12 d-flex justify-content-center">
            {{ $posts->links() }}
        </div>
    </div>






@endsection







