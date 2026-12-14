<?php
use Illuminate\Support\Str;
header('X-Robots-Tag: noindex,follow');
echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    
    @foreach ($partner as $partners)
    @php($name = Str::slug($partners->business_name, '-'))

						      
    
        <url>
            <loc>https://partner.digitalclassworld.com/{{$name}}</loc>
            <changefreq>weekly</changefreq>
           
        </url>
    @endforeach
</urlset>