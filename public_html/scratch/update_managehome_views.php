<?php
$files = [
    'resources/views/Admin/managehome.blade.php',
    'resources/views/Admin/teacher/managehome.blade.php'
];

$newHtml = <<<'HTML'
                  <div class="row">
                    @for($i = 1; $i <= 10; $i++)
                    @php $imgField = 'image' . $i; @endphp
                    <div class="col-sm-4 col-md-4 mb-3">
                      <div class="mb-3">
                        <label class="form-label" for="">Header Image {{ $i }}</label>
                        @if(($plan) == null)
                          <div class="btn_lock{{ $i }}" style="cursor:pointer;">
                            <a href="javascript:void(0);" class="btn_lock{{ $i }}">
                              <span>
                                <input class="form-control form-control-sm" type="text" name="image{{ $i }}" readonly placeholder="Choose Image" style="height:45px;line-height:35px;">
                                <img src="https://img.icons8.com/color/20/000000/lock--v1.png" style="float: right;margin-top: -27px;margin-right: 12px;"/>
                              </span>
                            </a>
                          </div>
                        @else
                          @if($plan->package === "Premium" || $plan->package === "Start-Up Plan" || $plan->package === "Sell_Course_Startup" || $plan->package === "Free Trial")
                            <input class="form-control form-control-sm" type="file" accept="image/*" name="image{{ $i }}">
                          @else
                            <div class="btn_lock{{ $i }}" style="cursor:pointer;">
                              <a href="javascript:void(0);" class="btn_lock{{ $i }}">
                                <span>
                                  <input class="form-control form-control-sm" type="text" name="image{{ $i }}" readonly placeholder="Choose Image" style="height:45px;line-height:35px;">
                                  <img src="https://img.icons8.com/color/20/000000/lock--v1.png" style="float: right;margin-top: -27px;margin-right: 12px;"/>
                                </span>
                              </a>
                            </div>
                          @endif
                        @endif

                        @if(!empty($affiliate_manage_home->$imgField))
                          <div class="mt-2 d-flex align-items-center gap-2">
                            <a href="{{ asset($affiliate_manage_home->$imgField) }}" target="_blank">
                              <img src="{{ asset($affiliate_manage_home->$imgField) }}" alt="Header Image {{ $i }}" style="height: 60px; max-width: 120px; border-radius: 6px; border: 1px solid #ddd; object-fit: cover;">
                            </a>
                            <small class="text-muted">Uploaded</small>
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

    // Find the row containing Header Image 1 to Header Image 3
    $startToken = '<label class="form-label" for="">Header Image 1</label>';
    $labelPos = strpos($content, $startToken);
    if ($labelPos === false) {
        echo "Could not find Header Image 1 in $file\n";
        continue;
    }

    // Find the opening <div class="row"> before Header Image 1
    $rowStart = strrpos(substr($content, 0, $labelPos), '<div class="row">');
    if ($rowStart === false) {
        echo "Could not find row start before Header Image 1 in $file\n";
        continue;
    }

    // Find the closing </div> of that row, which precedes <div class="flex" style="gap:5px;"> or button
    $searchAfter = $labelPos;
    $btnPos = strpos($content, 'id="btn_home"', $searchAfter);
    if ($btnPos === false) {
        echo "Could not find btn_home in $file\n";
        continue;
    }

    // The row closing </div> is just before the buttons
    $rowEnd = strrpos(substr($content, 0, $btnPos), '</div>');
    if ($rowEnd === false) {
        echo "Could not find row end in $file\n";
        continue;
    }
    $rowEnd += strlen('</div>');

    $originalBlock = substr($content, $rowStart, $rowEnd - $rowStart);
    $content = substr_replace($content, $newHtml, $rowStart, $rowEnd - $rowStart);

    file_put_contents($file, $content);
    echo "Successfully updated $file with 10 header image slots!\n";
}
