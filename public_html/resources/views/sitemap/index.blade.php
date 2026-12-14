<?php
header('X-Robots-Tag: noindex');
header('Content-language: en');
echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    
    @foreach($course as $totalcourse)
    
    @php($total_page = ceil(($totalcourse->total_course)/200))
    
    @endforeach
    
    @for($i = 1; $i <= $total_page; $i++)
    
    <sitemap>
        <loc>https://partner.digitalclassworld.com/sitemap.xml/course/{{$i}}</loc>
    </sitemap>
    
    @endfor
    
    

    
    @foreach($partner as $totaltutor)
    
    @php($total_tutor_page = ceil(($totaltutor->total_tutor)/200))
    
    @endforeach
    
    @for($i = 1; $i <= $total_tutor_page; $i++)
    
    <sitemap>
        <loc>https://partner.digitalclassworld.com/sitemap.xml/partners/{{$i}}</loc>
    </sitemap>
    
    @endfor
    
    
    @foreach($category as $totalcategory)
    
    @php($total_category_page = ceil(($totalcategory->total_category)/200))
    
    @endforeach
    
    @for($i = 1; $i <= $total_category_page; $i++)
    
    <sitemap>
        <loc>https://partner.digitalclassworld.com/sitemap.xml/blogs/{{$i}}</loc>
    </sitemap>
    
    @endfor
    
  

</sitemapindex>