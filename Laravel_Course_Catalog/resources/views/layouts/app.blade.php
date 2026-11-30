<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Course Catalog')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f7f7f7; color: #222; }
        main { max-width: 900px; margin: auto; background: white; padding: 24px; border-radius: 8px; }
        a { color: #1558a6; }
        .course { border-bottom: 1px solid #ddd; padding: 14px 0; }
        .muted { color: #666; }
    </style>
</head>
<body>
<main>
    <h1><a href="{{ route('courses.index') }}">Course Catalog</a></h1>
    @yield('content')
</main>
</body>
</html>