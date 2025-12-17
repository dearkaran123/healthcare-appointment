@extends('layouts.frontend')
@section('front-head')
	<title>Healthcare Appointment</title>
	<meta content="" name="description" />
	<meta content="" name="keywords" />
@endsection
@section('content')
    
	<div class="container">

		<h2>Appointment API Demo</h2>

		<!-- Login -->
		<h3>Login</h3>
		<div class="row">
			<div class="col-sm-4">
				<input type="email" class="form-control" id="email" placeholder="Email"><br><br>
				<input type="password" class="form-control" id="password" placeholder="Password"><br><br>
				<button onclick="login()" class="btn btn-success">Login</button>
			</div>
		</div>
		<hr>

		<!-- API Actions -->
		<h3>Actions</h3>
		<button onclick="getAppointments()"  class="btn btn-success">Get All Appointments</button>

		<h3>Response</h3>
		<pre id="output"></pre>

	</div>
	
@endsection


@section('front-footer')
<script>
    const API_BASE = '{{url("/")}}/api';
    let authToken = localStorage.getItem('token');

    function setOutput(data) {
		console.log(data);
        document.getElementById('output').textContent = JSON.stringify(data, null, 2);
	}

    function setError(message) {
        document.getElementById('output').innerHTML =
            '<span class="error">' + message + '</span>';
    }

    async function login() {
        try {
            const response = await fetch(`${API_BASE}/auth/tokenForFrontend`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    email: document.getElementById('email').value,
                    password: document.getElementById('password').value
                })
            });

            if (!response.ok) {
                throw new Error('Invalid login credentials');
            }

            const data = await response.json();
            authToken = data.data.api_token;
			console.log(authToken);
			
			localStorage.setItem('token', authToken);
            setOutput({ message: 'Login successful', token: authToken });

        } catch (error) {
            setError(error.message);
        }
    }

    async function getAppointments() {
        if (!authToken) {
            setError('Please login first');
            return;
        }

        try {
            const response = await fetch(`${API_BASE}/appointments`, {
                headers: {
                    'Authorization': `Bearer ${authToken}`
                }
            });

            if (!response.ok) {
                throw new Error('Failed to fetch appointments');
            }

            const data = await response.json();
            setOutput(data);

        } catch (error) {
            setError(error.message);
        }
    }
</script>

@endsection