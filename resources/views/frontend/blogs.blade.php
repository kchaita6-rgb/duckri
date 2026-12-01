@extends('frontend.layouts.default')
@section('content')
<style>
    .f_stylt1 {
        color: black;
        font-size: 14px;
    }

    .f_stylt2 {
        color: #000000;
        font-size: 20px;
    }
</style>
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <p class="breadcrumbs"><span class="mr-2"><a href="/">บทความ</a></span></p>
                <h1 class="mb-0 bread">Blog</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section ftco-degree-bg pt-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 p-0">
                <div class="col-lg-4 ftco-animate">
                    <div class="sidebar-box">
                        <form action="/blogs" class="search-form" id="myform">
                            <div class="form-group">
                                <a href="#" onclick="document.getElementById('myform').submit()"> <span class="icon ion-ios-search p-2" style=" cursor: pointer;"></span></a>
                     
                                <input type="text" class="form-control" name="search_text" value="{{ $search_text }}" placeholder="Type a keyword and hit enter">
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col-lg-12 ftco-animate">
                <div class="row p-2">

                    @forelse($myContent as $key=>$value)
                    <div class="col-md-12 d-flex ftco-animate p-1 mb-3">
                        <div class="row w-100 mx-0">
                            <div class="col-md-3 text-center mb-3 mb-md-0">
                                <img class="img-fluid" src="/backend/img/blogs/blog_{{ $value->id }}/{{ $value->img }}" alt="{{ $value->title }}" style="max-height: 249px;">
                            </div>
                            <div class="col-md-9">
                                <div class="text d-block pl-md-4">
                                    <div class="meta mb-3">
                                        <span class="f_stylt1">Date : {{ $value->created_at }}</span>
                                    </div>
                                    <h2 class="heading f_stylt2">{{ $value->title }}</h2>
                                    <p>{{ $value->description }}</p>
                                    <p><a href="/blog/{{ $value->id }}" class="btn btn-primary py-2 px-3">อ่านต่อ...</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-md-12 text-center py-5">
                        <p class="text-muted">ไม่พบบทความที่ตรงกับคำค้นหา "{{ $search_text }}"</p>
                    </div>
                    @endforelse

                    <!-- <div class="col-md-12 d-flex ftco-animate p-1">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <img src="/frontend/img/pp1.jpg" style="max-height: 249px;">
                            </div>
                            <div class="col-md-9">
                                <div class="text d-block pl-md-4">
                                    <div class="meta mb-3">
                                        <span class="f_stylt1">April 9, 2019</span>
                                    </div>
                                    <h2 class="heading f_stylt2">Even the all-powerful Pointing has no control about the blind texts</h2>
                                    <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                                    <p><a href="/blog" class="btn btn-primary py-2 px-3">อ่านต่อ...</a></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 d-flex ftco-animate p-1">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <img src="/frontend/img/pp1.jpg" style="max-height: 249px;">
                            </div>
                            <div class="col-md-9">
                                <div class="text d-block pl-md-4">
                                    <div class="meta mb-3">
                                        <span class="f_stylt1">April 9, 2019</span>
                                    </div>
                                    <h2 class="heading f_stylt2">Even the all-powerful Pointing has no control about the blind texts</h2>
                                    <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                                    <p><a href="/blog" class="btn btn-primary py-2 px-3">อ่านต่อ...</a></p>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <!-- <div class="col-md-12 d-flex ftco-animate">
                        <div class="blog-entry align-self-stretch d-md-flex">
                            <a href="/blog" class="block-20" style="background-image: url('/frontend/img/pp2.jpg');">
                            </a>
                            <div class="text d-block pl-md-4">
                                <div class="meta mb-3">
                                    <div><a href="#">April 9, 2019</a></div>
                                    <div><a href="#">Admin</a></div>
                                </div>
                                <h3 class="heading"><a href="#">Even the all-powerful Pointing has no control about the blind texts</a></h3>
                                <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                                <p><a href="/blog" class="btn btn-primary py-2 px-3">Read more</a></p>
                            </div>
                        </div>
                    </div> -->

                </div>
            </div>


        </div>
        @if($totalPage > 0)
        @php
            $searchQuery = !empty($search_text) ? '&search_text=' . urlencode($search_text) : '';
        @endphp
        <div class="row mt-5">
            <div class="col text-center">
                <div class="block-27">
                    <ul>
                        <li><a href="/blogs?page={{ ($currentPage > 1) ? ($currentPage - 1) : 1 }}{{ $searchQuery }}">&lt;</a></li>
                        @for($i = 1; $i <= $totalPage ;$i++)
                            <li class="{{ ($i == $currentPage) ? 'active':'' }}"><a href="/blogs?page={{ $i }}{{ $searchQuery }}">{{ $i }}</a></li>
                        @endfor
                        <li><a href="/blogs?page={{ ($currentPage < $totalPage) ? ($currentPage + 1) : $totalPage }}{{ $searchQuery }}">&gt;</a></li>
                    </ul>
                </div>
            </div>
        </div>
        @endif
    </div>
</section> <!-- .section -->

@endsection