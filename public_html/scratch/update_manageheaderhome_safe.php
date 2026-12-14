<?php
$newCode = <<<'PHP'
public function manageheaderhome(Request $request)
{
    $data = array();
    $data['affiliate_id'] = $request->affiliate_id;
    if ($request->filled('header_text')) {
        $data['header_text'] = $request->header_text;
    }
    if ($request->has('description')) {
        $data['description'] = $request->description;
    }

    $destinationPath = public_path('storage/homepage/headerimages/');
    if (!file_exists($destinationPath)) {
        @mkdir($destinationPath, 0777, true);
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

    // Auto-heal database: add any missing columns on the fly
    try {
        $existingCols = \Illuminate\Support\Facades\Schema::getColumnListing('app_program_affiliate_manage_home');
        foreach ($data as $colName => $val) {
            if (!in_array($colName, $existingCols)) {
                try {
                    \Illuminate\Support\Facades\DB::statement("ALTER TABLE `app_program_affiliate_manage_home` ADD COLUMN `$colName` TEXT NULL");
                } catch (\Exception $colEx) {}
            }
        }
    } catch (\Exception $schemaEx) {}

    try {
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
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('manageheaderhome error: ' . $e->getMessage());
        return response()->json([
            'success' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
}
PHP;

foreach (['app/Http/Controllers/AdminController.php', 'app/Http/Controllers/AppController.php'] as $controller) {
    if (!file_exists($controller)) continue;
    $content = file_get_contents($controller);
    $startPos = strpos($content, 'public function manageheaderhome(Request $request)');
    if ($startPos !== false) {
        $nextPos = strpos($content, '/// Manage Home About', $startPos);
        if ($nextPos === false) {
            $nextPos = strpos($content, 'public function managehhomeabout', $startPos);
        }
        if ($nextPos !== false) {
            $beforeNext = substr($content, $startPos, $nextPos - $startPos);
            $lastBrace = strrpos($beforeNext, '}');
            $endPos = $startPos + $lastBrace + 1;

            $content = substr_replace($content, $newCode . "\n\n", $startPos, $endPos - $startPos);
            file_put_contents($controller, $content);
            echo "Updated $controller successfully!\n";
        }
    }
}
