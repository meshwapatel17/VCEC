import codecs
file_path = 'resources/views/welcome.blade.php'
with codecs.open(file_path, 'r', 'utf-8') as f:
    lines = f.readlines()

new_str = '''            <div class="video-slider-wrapper" style="position: relative; max-width: 100%; overflow: hidden;">
                @php
                    $videos = [];
                    if (!empty($home_watchus->video_url)) $videos[] = $home_watchus->video_url;
                    if (!empty($home_watchus->video_url2)) $videos[] = $home_watchus->video_url2;
                    if (!empty($home_watchus->video_url3)) $videos[] = $home_watchus->video_url3;
                @endphp

                @if(count($videos) > 0)
                    <div class="video-carousel" id="videoCarousel" style="display: flex; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; gap: 20px; padding-bottom: 20px; -ms-overflow-style: none; scrollbar-width: none;">
                        @foreach($videos as $vid)
                            <div class="video-card" style="flex: 0 0 100%; scroll-snap-align: center;">
                                <iframe src="{{ $vid }}"
                                        title="Classroom Video"
                                        style="width: 100%; aspect-ratio: 16/9; border: none; border-radius: 12px;"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen></iframe>
                            </div>
                        @endforeach
                    </div>
                    @if(count($videos) > 1)
                        <button onclick="document.getElementById('videoCarousel').scrollBy({left: -document.getElementById('videoCarousel').offsetWidth, behavior: 'smooth'})" style="position: absolute; top: 50%; left: 0px; transform: translateY(-50%); background: var(--primary); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; font-size: 20px; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 10;">&#10094;</button>
                        <button onclick="document.getElementById('videoCarousel').scrollBy({left: document.getElementById('videoCarousel').offsetWidth, behavior: 'smooth'})" style="position: absolute; top: 50%; right: 0px; transform: translateY(-50%); background: var(--primary); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; font-size: 20px; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 10;">&#10095;</button>
                    @endif
                    <style>.video-carousel::-webkit-scrollbar { display: none; }</style>
                @else
                    <div class="video-card">
                        <div class="video-placeholder">
                            <div>
                                <div class="video-placeholder-icon">▶</div>
                                <h3>Institute video will appear here</h3>
                                <p>Embed a YouTube video URL from the admin dashboard.</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>\n'''

lines[1676:1692] = [new_str]

with codecs.open(file_path, 'w', 'utf-8') as f:
    f.writelines(lines)
