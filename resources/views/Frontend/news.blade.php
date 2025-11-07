@extends('Frontend.layout')
@section('title')
    News Blog
@endsection
@section('content')
    <main class="shop news-blog">
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3 class="main-title mt-4">
                            NEWS BLOG
                        </h3>
                    </div>
                </div>
                <div class="row">
                    @foreach($news as $new)

                        <div class="col-6 col-md-4 col-lg-3">
                            <figure>
                                <div class="thumbnail">
                                    <a href="{{ route('news.news_detail',  $new->id )}}">
                                        <img src="{{$new->image}}" alt="">
                                    </a>
                                </div>
                                <div class="detail">
                                    <h5 class="title">{{$new->title}}</h5>
                                </div>
                            </figure>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>
@endsection