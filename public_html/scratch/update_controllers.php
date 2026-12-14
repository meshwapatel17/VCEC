<?php
$adminController = 'app/Http/Controllers/AdminController.php';
$content = file_get_contents($adminController);

$newMethod = <<<'METHOD'
public function manageheaderhome(Request $request)
{
    $data = array();
    $data['affiliate_id'] = $request->affiliate_id;
    $data['header_text'] = $request->header_text;
    $data['description'] = $request->description;

    $destinationPath = public_path('storage/homepage/headerimages/');
    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0777, true);
    }

    for ($i = 1; $i <= 10; $i++) {
        $field = 'image' . $i;
        if ($request->hasFile($field)) {
            $file = $request->file($field);
            $name = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $name);
            $data[$field] = "/storage/homepage/headerimages/$name";
        }
    }

    $old = DB::table('app_program_affiliate_manage_home')->where('affiliate_id', $request->affiliate_id)->first();

    if ($old) {
        $manage_home = DB::table('app_program_affiliate_manage_home')->where('affiliate_id', $request->affiliate_id)->update($data);
    } else {
        $manage_home = DB::table('app_program_affiliate_manage_home')->insert($data);
    }

    return response()->json([
        'data' => $manage_home,
        'success' => 'success'
    ]);
}
METHOD;

// In AdminController.php
$startPos = strpos($content, 'public function manageheaderhome(Request $request)');
if ($startPos !== false) {
    $nextMethodPos = strpos($content, 'public function managehhomeabout', $startPos);
    if ($nextMethodPos !== false) {
        // Find the closing brace of manageheaderhome before managehhomeabout
        $beforeNext = substr($content, $startPos, $nextMethodPos - $startPos);
        $lastBrace = strrpos($beforeNext, '}');
        $endPos = $startPos + $lastBrace + 1;

        $content = substr_replace($content, $newMethod . "\n\n", $startPos, $endPos - $startPos);
        file_put_contents($adminController, $content);
        echo "AdminController.php updated successfully!\n";
    } else {
        echo "Could not find next method in AdminController.php\n";
    }
} else {
    echo "Could not find manageheaderhome in AdminController.php\n";
}

// In AppController.php
$appController = 'app/Http/Controllers/AppController.php';
if (file_exists($appController)) {
    $appContent = file_get_contents($appController);
    $appStart = strpos($appContent, 'public function manageheaderhome(Request $request)');
    if ($appStart !== false) {
        $appNext = strpos($appContent, 'public function managehhomeabout', $appStart);
        if ($appNext !== false) {
            $beforeNext = substr($appContent, $appStart, $appNext - $appStart);
            $lastBrace = strrpos($beforeNext, '}');
            $endPos = $appStart + $lastBrace + 1;

            $appContent = substr_replace($appContent, $newMethod . "\n\n", $appStart, $endPos - $appStart);
            file_put_contents($appController, $appContent);
            echo "AppController.php updated successfully!\n";
        }
    }
}
