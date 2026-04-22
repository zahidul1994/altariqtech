<?= '<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL ?>
<rss version="2.0" 
    xmlns:media="http://search.yahoo.com/mrss/" 
    xmlns:dc="http://purl.org/dc/elements/1.1/"
    xmlns:atom="http://www.w3.org/2005/Atom">

    <channel>
        <title><![CDATA[ Latest News & Article Sohibd ]]></title>
        <link>{{ url('/rssfeeds') }}</link>
        <description><![CDATA[{{ Helper::setting()->meta_description }}]]></description>
        <language>en</language>
        <pubDate>{{ now()->toRssString() }}</pubDate>
        
        {{-- Fix for "Missing atom:link" error --}}
        <atom:link href="{{ url()->current() }}" rel="self" type="application/rss+xml" />

        {{-- News Items --}}
        @foreach($newses as $news)
            <item>
                <title><![CDATA[{{ $news->title }}]]></title>
                <link>{{ url('/news/' . rawurlencode($news->slug)) }}</link>
                <description><![CDATA[{{ $news->introduction }}]]></description>
                
                @if($news->photo)
                    <media:content url="{{ ($news->photo) }}" medium="image" />
                    <enclosure url="{{ ($news->photo) }}" length="0" type="image/jpeg" />
                @endif

                <dc:creator><![CDATA[{{ $news->user->name }}]]></dc:creator>
                
                <category>News</category>
                
                {{-- Fix for "guid is not sufficiently unique": Prefix the ID --}}
                <guid isPermaLink="false">news-{{ $news->id }}</guid>
                <pubDate>{{ $news->created_at->toRssString() }}</pubDate>
            </item>
        @endforeach

        {{-- Blog Items --}}
        @foreach($blogs as $blog)
            <item>
                <title><![CDATA[{{ $blog->title }}]]></title>
                <link>{{ url('/blog/' . rawurlencode($blog->slug)) }}</link>
                <description><![CDATA[{{ $blog->introduction }}]]></description>
                
                @if($blog->photo)
                    <media:content url="{{ ($blog->photo) }}" medium="image" />
                    <enclosure url="{{ ($blog->photo) }}" length="0" type="image/jpeg" />
                @endif

                <dc:creator><![CDATA[{{ $blog->user->name }}]]></dc:creator>
                <category>Blog</category>
               
                <guid isPermaLink="false">blog-{{ $blog->id }}</guid>
                <pubDate>{{ $blog->created_at->toRssString() }}</pubDate>
            </item>
        @endforeach
    </channel>
</rss>