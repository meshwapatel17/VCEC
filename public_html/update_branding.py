import os

def update_file(path, replacements):
    if not os.path.exists(path):
        print(f"File not found: {path}")
        return
    with open(path, 'r', encoding='utf-8') as f:
        content = f.read()
    for old, new in replacements:
        content = content.replace(old, new)
    with open(path, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Updated {path}")

# 1. Update resources/views/layouts/master.blade.php
update_file('F:/vcee/resources/views/layouts/master.blade.php', [
    ("$businessName = $sitesettings->business_name ?? 'Your Institute';", "$businessName = (!empty($sitesettings->business_name) && $sitesettings->business_name !== 'Your Institute') ? $sitesettings->business_name : 'VCEC';"),
    ("$businessName  = 'Your Institute';", "$businessName  = 'VCEC';"),
    ("<title>Ascent Insitute</title>", "<title>@yield('title', $businessName . ' | Official Website')</title>"),
    ('<meta name="title" content="Ascent Insitute">', '<meta name="title" content="{{ $businessName }} | Official Website">')
])

# 2. Update resources/views/Admin/login.blade.php
update_file('F:/vcee/resources/views/Admin/login.blade.php', [
    ('"Ved Sir\'s Ascent Institute"', '"VCEC"'),
    ('\'Ved Sir\'s Ascent Institute\'', '\'VCEC\''),
])

# 3. Update resources/views/Admin/student/login.blade.php
update_file('F:/vcee/resources/views/Admin/student/login.blade.php', [
    ('"Ved Sir\'s Ascent Institute"', '"VCEC"'),
    ('\'Ved Sir\'s Ascent Institute\'', '\'VCEC\''),
])

# 4. Update resources/views/Admin/teacher/login.blade.php
update_file('F:/vcee/resources/views/Admin/teacher/login.blade.php', [
    ('"Ved Sir\'s Ascent Institute"', '"VCEC"'),
    ('\'Ved Sir\'s Ascent Institute\'', '\'VCEC\''),
])

# 5. Update resources/views/Admin/layouts/master.blade.php
update_file('F:/vcee/resources/views/Admin/layouts/master.blade.php', [
    ('<title>Home | Manage Your Institute</title>', '<title>VCEC | Manage Institute</title>'),
])

print("All branding files updated!")

