<?php
$files = [
    'resources/views/Admin/managehome.blade.php',
    'resources/views/Admin/teacher/managehome.blade.php'
];

$cleanHtml = <<<'HTML'
                  <div class="row">
                    @for($i = 1; $i <= 10; $i++)
                    @php $imgField = 'image' . $i; @endphp
                    <div class="col-sm-4 col-md-4 mb-3">
                      <div class="mb-3">
                        <label class="form-label" for=""><b>Header Image {{ $i }}</b></label>
                        <input class="form-control form-control-sm" type="file" accept="image/*" name="image{{ $i }}" style="height:45px;line-height:30px;padding-top:6px;">

                        @if(!empty($affiliate_manage_home->$imgField))
                          <div class="mt-2 d-flex align-items-center gap-2">
                            <a href="{{ asset($affiliate_manage_home->$imgField) }}" target="_blank">
                              <img src="{{ asset($affiliate_manage_home->$imgField) }}" alt="Header Image {{ $i }}" style="height: 60px; max-width: 120px; border-radius: 6px; border: 1px solid #ddd; object-fit: cover;">
                            </a>
                            <small class="text-success" style="font-weight:600;">&#10003; Uploaded</small>
                          </div>
                        @endif
                      </div>
                    </div>
                    @endfor
                  </div>
HTML;

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);

    // Match the row containing Header Image loop
    $pattern = '/<div class="row">\s*@for\(\$i = 1; \$i <= 10; \$i\+\+\).*?@endfor\s*<\/div>/s';
    if (preg_match($pattern, $content)) {
        $content = preg_replace($pattern, $cleanHtml, $content, 1);
        file_put_contents($file, $content);
        echo "Unlocked header image upload for: $file\n";
    } else {
        echo "Pattern not found in $file\n";
    }
}
