@extends('layouts.frontlayout')

@section('content')
    @foreach($posts as $post)


        <div class="card m-3" >
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="{{$post->image}}" class="img-fluid rounded-start" alt="...">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title">{{$post['title']}}</h5>
                        <p class="card-text">{{$post['description']}}.</p>
                        <p class="card-text"><small class="text-body-secondary">
                            <a href="/post/{{$post->id}}" class="btn btn-primary">Подробнее</a>
                            </small></p>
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
