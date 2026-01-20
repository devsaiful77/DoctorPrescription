<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title></title>

    <link rel="stylesheet" href="{{ asset('contents/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('contents/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('contents/css/style.css') }}">
    <style>
        .v-field__field {
            padding: 0 !important;
            height: 38px !important;
        }

        .v-field__input {
            height: 38px !important;
            padding: 0 10px !important;
        }

        span.v-autocomplete__selection-text {
            margin-top: -7px !important;
        }

        input['type:file'],
        input['type:number'] select,
        input['type:text'] {
            height: 38px !important;
        }


        .alert {
            padding: 10px 10px;
            margin-bottom: 0px;
            font-weight: 700;
        }

        .v-card{
            padding: 20px 30px !important
        }

        .custom-bordered th,
        .custom-bordered td {
            border: 1px solid #ddd;
        }

        .search-wrapper {
            display: flex;
            gap: 15px;
        }

        .error-msg {
            color: red;
            font-size: 14px;
            margin-left: 10px;
            font-weight: 600;
            font-style: italic;
        }

        .table-image {
            width: 80px;
            height: 80px;
            margin: 10px 0px;
        }

    </style>

    @vite(['resources/js/app.js'])
</head>
<body>
    <div id="app"></div>
</body>
</html>
