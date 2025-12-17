@extends('layouts.admindash')
@section('admin-head')
	<title>Dashboard - Healthcare Appointment</title>
	<meta content="" name="description" />
	<meta content="" name="keywords" />
@endsection
@section('content')
	<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
		<div class="container1">
			<div class="row mb-2">
			  <div class="col-sm-6">
				<h1 class="m-0">Dashboard</h1>
			  </div><!-- /.col -->
			  <div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
				  <li class="breadcrumb-item"><a href="#">Home</a></li>
				  <li class="breadcrumb-item active">Dashboard</li>
				</ol>
			  </div><!-- /.col -->
			</div><!-- /.row -->
		</div><!-- /.container -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
	
	<div class="content">
		<div class="container-fluid">
		
			<div class="container1">

				<div class="row">
		          <div class="col-lg-3 col-6">
		            <!-- small box -->
		            <div class="small-box bg-info">
		              <div class="inner">
		                <h3>{{ $totalPackage }}</h3>
		                <p>Total Package</p>
		              </div>
		              <div class="icon">
		                <i class="ion ion-card"></i>
		              </div>
		              <a href="{{ url('admin/packageList') }}" class="small-box-footer">View More <i class="fas fa-shopping-cart"></i></a>
		            </div>
		          </div>
		          <!-- ./col -->
		          <div class="col-lg-3 col-6">
		            <!-- small box -->
		            <div class="small-box bg-success">
		              <div class="inner">
		                <h3>{{ $totalUsers }}</h3>
		                <p>Total Customers</p>
		              </div>
		              <div class="icon">
		                <i class="icon ion-person-stalker"></i>
		              </div>
		              <a href="{{ url('admin/customerLists') }}" class="small-box-footer">View More <i class="fas fa-arrow-circle-right"></i></a>
		            </div>
		          </div>

		          <!-- ./col -->
		          <div class="col-lg-3 col-6">
		            <!-- small box -->
		            <div class="small-box bg-warning">
		              <div class="inner">
		                <h3>0</h3>
		                <p>Total Refer</p>
		              </div>
		              <div class="icon">
		                <i class="ion ion-pricetag"></i>
		              </div>
		              <a href="" class="small-box-footer">View More <i class="fas fa-arrow-circle-right"></i></a>
		            </div>
		          </div>
		          <!-- ./col -->
		          <div class="col-lg-3 col-6">
		            <!-- small box -->
		            <div class="small-box bg-danger">
		              <div class="inner">
		                <h3>$0</h3>
		                <p>Total Invoices</p>
		              </div>
		              <div class="icon">
		                <i class="ion ion-cash"></i>
		              </div>
		              <a href="" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
		            </div>
		          </div>
		          <!-- ./col -->
		        </div>
		        
		        <div class="card">
		          <div class="card-header">
		            <h3 class="card-title">
		              <i class="fas fa-chart-pie mr-1"></i>
		              Monthly Invoices
		            </h3>
		          </div><!-- /.card-header -->
		          <div class="card-body">
		            <div class="tab-content p-0">
		              <!-- Morris chart - Sales -->
		              <div class="chart tab-pane active" id="revenue-chart" style="position: relative; height: 300px;">
		                  <canvas id="revenue-chart-canvas" height="300" style="height: 300px;"></canvas>
		               </div>
		            </div>
		          </div><!-- /.card-body -->
		        </div>

			</div>
     	
     	</div>
   </div>

  </div>
@endsection
@section('extra_footer')
<!-- ChartJS -->
<script src="{{ asset('admin/plugins/chart.js/Chart.min.js') }}"></script>

<script type="text/javascript">
	var salesChartCanvas = document.getElementById('revenue-chart-canvas').getContext('2d');

	var salesChartData = {
    labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
    datasets: [
      {
        label: 'Expenses',
        backgroundColor: 'rgba(60,141,188,0.9)',
        borderColor: 'rgba(60,141,188,0.8)',
        pointRadius: false,
        pointColor: '#3b8bba',
        pointStrokeColor: 'rgba(60,141,188,1)',
        pointHighlightFill: '#fff',
        pointHighlightStroke: 'rgba(60,141,188,1)',
        data: [28, 48, 40, 19, 86, 27, 90]
      },
      {
        label: 'Income',
        backgroundColor: 'rgba(210, 214, 222, 1)',
        borderColor: 'rgba(210, 214, 222, 1)',
        pointRadius: false,
        pointColor: 'rgba(210, 214, 222, 1)',
        pointStrokeColor: '#c1c7d1',
        pointHighlightFill: '#fff',
        pointHighlightStroke: 'rgba(220,220,220,1)',
        data: [65, 59, 80, 81, 56, 55, 40]
      }
    ]
  };

  var salesChartOptions = {
    maintainAspectRatio: false,
    responsive: true,
    legend: {
      display: false
    },
    scales: {
      xAxes: [{
        gridLines: {
          display: false
        }
      }],
      yAxes: [{
        gridLines: {
          display: false
        }
      }]
    }
  };

	var salesChart = new Chart(salesChartCanvas, { // lgtm[js/unused-local-variable]
    type: 'line',
    data: salesChartData,
    options: salesChartOptions
  });
</script>
@endsection