<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8" />
		<!-- index.html (inside <head>, after the existing meta) -->
    	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
    	

        @stack('before-styles')
		<!-- Optional: avoid FOUT on Poppins -->
   	 	<link rel="preconnect" href="https://fonts.googleapis.com" />
    	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
		<link href="{{asset('output.css')}}" rel="stylesheet" />
		<link href="{{asset('main.css')}}" rel="stylesheet" />
		<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
		
        @stack('after-styles')
	</head>

    @yield('content')

    @stack('before-scripts')
    @stack('after-scripts')

</html>