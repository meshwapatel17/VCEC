<?php
header('X-Robots-Tag: noindex,follow');
echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    

    @foreach ($blog as $blogs)
    
     @php ($name = $blogs->blog_slug)
						      
    
        <url>
            <loc>https://partner.digitalclassworld.com/blog-view/{{$name}}</loc>
            
            <changefreq>weekly</changefreq>
           
        </url>
    @endforeach
</urlset>