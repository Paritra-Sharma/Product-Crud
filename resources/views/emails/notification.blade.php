<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body>

    <h2>Product Issue Notification</h2>

    <p>Hello {{ $receiver->name }},</p>

    <p>The following products require your attention.</p>

    <h4>Selected Products</h4>

    <ul>

        @foreach($products as $product)

            <li>

                <strong>{{ $product->name }}</strong>

            </li>

        @endforeach

    </ul>
    <h4>Additional Details</h4>
    {!! $contant !!}
    <hr>
    <p>
        Reply to:
        <strong>{{ $sender }}</strong>
    </p>

</body>

</html>