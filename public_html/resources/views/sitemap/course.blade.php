<?php
header('X-Robots-Tag: noindex,follow');
echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    

    @foreach ($course as $courses)
    
     @php ($name = $courses->course_slug)
						      
    
        <url>
            <loc>https://partner.digitalclassworld.com/course/{{ $name }}/courseview</loc>
            
            <changefreq>weekly</changefreq>
           
        </url>
    @endforeach
</urlset>