<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Welcome to CodeIgniter</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-Q2O0kR3qg7jvXeTTmYFhGf2l3TrmJ6I4iI9B5r+0W8p7c1Vd8UZlt6+7HgE5v9Zq1w0qSL4T5ZlHj7y62/jW9Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />


	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

	<style>
		html, body {
			height: 100%;
			margin: 0;
			overflow-y: hidden;
		}

		#main {
			height: calc(100vh - 60px); 
		}

		#left, #right {
			height: 100%;
		}

		.third table {
			width: 100% !important; 
			table-layout: fixed;
		}

		
	</style>
</head>

<body>
<div>

<nav class="navbar navbar-expand-lg navbar-dark bg-body-tertiary border-bottom" style="height:60px">
	<div class="container-fluid">

		<a class="navbar-brand">
			<img src="https://sansoftwares.com/wp-content/uploads/2025/12/sansoftwares-1-5.webp"
				 alt="Logo image is not load"
				 style="width: 200px; height: 40px;">
		</a>

		<button class="btn btn-primary" id="toggleSidebar">☰</button>

	</div>
</nav>

<!-- main div start from here -->
<div id="main" class="container-fluid">
	<div class="row h-100">








	<!-- left side bar start form here  -->
		<div id="left" class="col-2 bg-light border-end">

  <div class="nav flex-column mt-3" id="sidebarMenu">

    <button onclick="location.href='/cool/dashboard'" class="nav-link text-dark d-flex align-items-center gap-2">
     <i class="bi bi-dash-square-fill"></i>
      <span class="flex-grow-1 sidebar-text">Dashboards</span>
    </button>
    <hr style="border-color:#000000">

    <button onclick="location.href='/cool/userhome'" class="nav-link text-dark d-flex align-items-center gap-2">
      <i class="bi bi-people"></i>
      <span class="flex-grow-1 sidebar-text">Users Master</span>
    </button>
    <hr style="border-color:#000000">

    <button onclick="location.href='/cool/client'" class="nav-link text-dark d-flex align-items-center gap-2">
      <i class="bi bi-person-lines-fill"></i>
      <span class="flex-grow-1 sidebar-text">Client Master</span>
    </button>
    <hr style="border-color:#000000">

    <button onclick="location.href='/cool/home'" class="nav-link text-dark d-flex align-items-center gap-2">
      <i class="bi bi-box-seam"></i>
      <span class="flex-grow-1 sidebar-text">Items Master</span>
    </button>
    <hr style="border-color:#000000">

    <button onclick="location.href='/cool/invoice'" class="nav-link text-dark d-flex align-items-center gap-2">
 <i class="bi bi-receipt"></i>
      <span class="flex-grow-1 sidebar-text">Invoice Master</span>
    </button>
    <hr style="border-color:#000000">

  </div>

</div>











		<!-- right side bar start form here  -->
		<div id="right" class="col-10 bg-light">

			<ul class="nav nav-tabs ms-4 mt-3" id="myTab" role="tablist">
				<li class="nav-item" role="presentation">
					<button class="nav-link active" id="showusers" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">Show Users</button>
				</li>
				<li class="nav-item" role="presentation">
					<button class="nav-link" id="adduser" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Add User</button>
				</li>
			</ul>

			<div class="tab-content ms-4 mt-2" id="myTabContent">

				<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">

					<!-- first div start from here -->
					<div class="first col-12 bg-secondary-subtle rounded mb-3 mt-3 p-3" style="height:90px; display:flex; align-items:center; gap:10px;">
						<input type="text" class="form-control w-25" id="searchUser" placeholder="Search User">

						<button class="btn btn-primary">Search</button>

						<button class="btn btn-secondary">Clear</button>
					</div>

					<!-- second div start from here -->
					<div class="second w-100 bg-secondary-subtle rounded mb-3 p-3" style="height:90px; display:flex; align-items:center; gap:10px;">
						<label class="fw-bold mb-0" for="limit">Limit</label>
						<select id="limit" class="form-select w-auto">
							<option value="5" selected>5</option>
							<option value="10">10</option>
							<option value="15">15</option>
							<option value="20">20</option>
							<option value="25">25</option>
							<option value="30">30</option>
							<option value="35">35</option>
							<option value="40">40</option>
						</select>

						<label class="fw-bold mb-0" for="status">Status</label>
						<select id="status" class="form-select w-auto">
							<option value="">All</option>
						</select>
					</div>

					<p id="currentPage" class="fw-bold mb-0"></p>

					<div class="paging mx-3"></div>

					<!-- third div start from here -->
					<div class="third w-100 bg-secondary-subtle rounded mb-3" style="height:500px; overflow-y:auto;">
						<table class="table table-hover w-100 mb-0">
							<thead>
								<tr class="table-dark">
									<th>S.NO</th>
									<th>
										Name 
										<span class="sort" data-column="name" data-order="ASC" style="cursor:pointer">↕</span>
									</th>
									<th>
										Email 
										<span class="sort" data-column="email" data-order="ASC" style="cursor:pointer">↕</span>
									</th>
									<th>Phone Number</th>
									<th>Status</th>
									<th>Actions</th>
								</tr>
							</thead>

							<tbody id="bodydata"></tbody>
						</table>
					</div>

				</div>








				<!--  this is add user tab start form here  -->
				<div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
  <div class="bg-light w-50 mt-5 p-4 rounded-4 shadow" style="margin: 0 auto; height:680px;">
    
  <h4 class="mb-4 text-center fw-bold text-black">Add User</h4>

  <form id="usermaster">
    
  
    <div class="form-floating mb-5">
      <input type="text" class="form-control" id="name" placeholder="Enter your name">
      <label for="name">Full Name</label>
    </div>

    
    <div class="form-floating mb-5">
      <input type="email" class="form-control" id="email" placeholder="Enter your email">
      <label for="email">Email address</label>
    </div>

  
    <div class="form-floating mb-5 ">
      <input type="tel" class="form-control" id="phone" placeholder="Enter your phone">
      <label for="phone">Phone Number</label>
    </div>


    <div class="form-floating mb-5 ">
      <input type="password" class="form-control" id="password" placeholder="Password">
      <label for="password">Password</label>
    </div>

   
    <div class="mb-5 ">
      <!-- <label for="status" class="form-label fw-semibold">Status</label> -->
      <select class="form-select">
        <option selected disabled>Select Status</option>
        <option>Active</option>
        <option>Inactive</option>
      </select>
    </div>

   
    <div class="d-flex gap-3 mb-5">
      <button type="submit" class="btn btn-primary w-50">Save</button>
      <button type="reset" class="btn btn-danger w-50">Reset</button>
    </div>

  </form>

</div>
</div>

			</div>

		</div>

	</div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>