import os, re

vcec_logo = "https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827"

# 1. Update resources/views/layouts/master.blade.php
master_path = 'F:/vcee/resources/views/layouts/master.blade.php'
with open(master_path, 'r', encoding='utf-8') as f:
    c = f.read()

# Replace logo definition
c = re.sub(
    r'\$logo\s*=\s*\$sitesettings->logo\s*\?\?\s*\'\';',
    f"$logo         = !empty($sitesettings->logo) ? $sitesettings->logo : '{vcec_logo}';",
    c
)
c = re.sub(
    r'\$logo\s*=\s*\'\';',
    f"$logo          = '{vcec_logo}';",
    c
)

with open(master_path, 'w', encoding='utf-8') as f:
    f.write(c)
print("Updated master.blade.php with VCEC logo")

# 2. Update Admin/login.blade.php
def update_login_view(path):
    if not os.path.exists(path):
        return
    with open(path, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Replace logo block
    old_logo_block = """if (!empty($rawLogo)) {
    $logo = preg_match('/^https?:\\/\\//i', $rawLogo)
        ? $rawLogo
        : asset(ltrim($rawLogo, '/'));
} elseif (file_exists(public_path('storage/logo/6a8ee86290ba5.jpeg'))) {
    $logo = asset('storage/logo/6a8ee86290ba5.jpeg');
} else {
    $logo = '';
}"""
    new_logo_block = f"""if (!empty($rawLogo) && preg_match('/^https?:\\/\\//i', $rawLogo)) {{
    $logo = $rawLogo;
}} else {{
    $logo = '{vcec_logo}';
}}"""
    content = content.replace(old_logo_block, new_logo_block)
    content = content.replace("asset('storage/logo/6a8ee86290ba5.jpeg')", f"'{vcec_logo}'")
    content = content.replace("storage/logo/6a8ee86290ba5.jpeg", vcec_logo)
    
    with open(path, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Updated {path} with VCEC logo")

update_login_view('F:/vcee/resources/views/Admin/login.blade.php')
update_login_view('F:/vcee/resources/views/Admin/student/login.blade.php')
update_login_view('F:/vcee/resources/views/Admin/teacher/login.blade.php')

# 3. Update Admin/layouts/testmaster.blade.php
testmaster_path = 'F:/vcee/resources/views/Admin/layouts/testmaster.blade.php'
with open(testmaster_path, 'r', encoding='utf-8') as f:
    tm = f.read()

# Safe wrap DB calls
safe_queries = """
try {
    $courses = DB::table('app_program_affliliate_course_listing')->where('affiliate_id', $adminlogin->id)->get();
} catch (\\Throwable $e) { $courses = collect(); }

try {
    $sitesetting = DB::table('app_program_affiliate_account')->where('url_slug', $url_slug)->first();
} catch (\\Throwable $e) { $sitesetting = null; }

try {
    $socialmedia = DB::table('app_program_affiliate_sitesettings')->where('affiliate_id', $adminlogin->id)->first();
} catch (\\Throwable $e) { $socialmedia = null; }

$currentDateTime = \\Carbon\\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s');

try {
    $plan = DB::table('app_program_premuim')->where('affiliate_id', $adminlogin->id)->first();
} catch (\\Throwable $e) { $plan = null; }

$font_color = $socialmedia->font_color ?? '#000000';
$hashtags = explode('#', $font_color);
$hashtags = array_filter($hashtags);
$iconcolor = $hashtags[1] ?? '000000';

try {
    $menubar = DB::table('app_program_sidebar')->where('affiliate_id', $adminlogin->id)->first();
} catch (\\Throwable $e) { $menubar = null; }

try {
    $trial_plan = DB::table('app_program_trails')->where('affiliate_id', $adminlogin->id)->first();
} catch (\\Throwable $e) { $trial_plan = null; }

try {
    $zoom_setting = DB::table('affiliate_zoom_setting')->where('affiliate_id', $adminlogin->id)->first();
} catch (\\Throwable $e) { $zoom_setting = null; }
"""

# Replace lines 40 to 129
old_block_start = "$courses = DB::table('app_program_affliliate_course_listing')"
old_block_end = "->first();\n\n/*\n|--------------------------------------------------------------------------\n| LOGO / FAVICON"

pos1 = tm.find(old_block_start)
pos2 = tm.find(old_block_end)

if pos1 != -1 and pos2 != -1:
    end_of_zoom = tm.find("->first();", pos2) + len("->first();")
    tm = tm[:pos1] + safe_queries.strip() + tm[end_of_zoom:]
    print("Wrapped testmaster.blade.php queries safely")

# Also replace fallback logo in testmaster
tm = tm.replace("asset('storage/logo/6a8ee86290ba5.jpeg')", f"'{vcec_logo}'")
tm = re.sub(
    r'\$logoUrl\s*=\s*asset\(\'assets/img/favicon\.ico\'\);',
    f"$logoUrl = '{vcec_logo}';",
    tm
)

with open(testmaster_path, 'w', encoding='utf-8') as f:
    f.write(tm)
print("Updated testmaster.blade.php")

