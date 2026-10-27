<!DOCTYPE html>
<html lang="{{ config('app.locale') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<link rel="icon" type="image/x-icon" href="{{ Vite::asset('resources/images/favicon.png') }}">
    <title>
		@hasSection('title')
            @yield('title') | {{ config('app.name') }}
        @else
            {{ config('app.name') }}
        @endif
	</title>
    @vite(['resources/sass/dashboard/app.scss', 'resources/js/dashboard/app.js'])
	@livewireStyles
</head>
<body>

    <main class="d-flex w-100">
		<div class="container d-flex flex-column">
			<div class="row vh-100">
				<div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
					<div class="d-table-cell align-middle">
						<div class="card">
							<div class="card-body">
								<div class="m-sm-4">
									@yield('content')
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
	</main>
	@livewireScriptConfig
</body>
</html>
