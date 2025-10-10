<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Application PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
        }

        .section {
            margin-bottom: 20px;
        }

        h2 {
            color: #2b2b2b;
        }

        ul {
            padding-left: 15px;
        }
    </style>
</head>

<body>
    <h1>Application Details</h1>

    <div class="section">
        <h2>User Info</h2>
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Phone:</strong> {{ $user->phone }}</p>
        <p><strong>Birth Date:</strong> {{ $user->birth_date }}</p>
        <p><strong>Gender:</strong> {{ ucfirst($user->gender) }}</p>
        <p><strong>Country:</strong> {{ $user->country }}</p>
    </div>

    <div class="section">
        <h2>Application Info</h2>
        <p><strong>Comment:</strong> {{ $application->comment }}</p>
        <p><strong>Created At:</strong> {{ $application->created_at->format('Y-m-d H:i') }}</p>
    </div>

    <div class="section">
        <h2>Files</h2>
        <ul>
            @foreach ($files as $index => $file)
                <li>
                    <a href="{{ env('R2_URL') . '/' . $file->file }}" target="_blank">
                        File {{ $index + 1 }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</body>

</html>