@extends('frontend.layouts.app')

@section('content')
<article>
    <h1>{{ $blog->title }}</h1>
    <div>{!! ml($blog->content) !!}</div>
</article>
<div id="disqus_thread"></div>
<script>
var disqus_config = function () {
this.page.url = "{{ url()->current() }}";
this.page.identifier = "blog-{{ $blog->id }}";
};
(function() {
var d = document, s = d.createElement('script');
s.src = 'https://YOUR-DISQUS-SHORTNAME.disqus.com/embed.js';
s.setAttribute('data-timestamp', +new Date());
(d.head || d.body).appendChild(s);
})();
</script>
@endsection