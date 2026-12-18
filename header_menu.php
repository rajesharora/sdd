 <style>
.navbar 
{
	background-color:#ccc;
}
</style>

<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
  <!-- Brand -->
  <a class="navbar-brand" href="#">CSL - SDD </a>

  <!-- Links -->
  <ul class="navbar-nav ml-auto">
    <li class="nav-item">
      <a class="nav-link" href="sddview.php">Home</a>
    </li>
	<?php 
	if(isset($_SESSION['loginid']) && !empty($_SESSION['loginid']))
	{ 
	?>
	<li class="nav-item">
      <a class="nav-link" href="sendmail.php">Create Mail</a>
    </li>
	<li class="nav-item">
      <a class="nav-link" href="sendmultiplemail.php">Mail to Multiple </a>
    </li>
    
    <!-- Dropdown -->
	<?php
	if($_SESSION["usertype"]== 1 )
	{
	?>
	<li class="nav-item dropdown">
		<a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
		Employee <span class="caret"></span>
		</a>
		<div class="dropdown-menu">
			<a class="dropdown-item" href="user_reg.php">Add User</a>
			
		</div>
	</li>
		
	<li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
       Reports<span class="caret"></span>
      </a>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="report_empl.php">Employee Details </a>
		<a class="dropdown-item" href="report_email.php">Email Details </a>
      </div>
    </li>
	<?php
	}
	if($_SESSION["usertype"]!=1)
	{
	?>
	<li class="nav-item dropdown">
	
      <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
       Reports<span class="caret"></span>
      </a>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="report_useremail.php">Email Details</a>
		
			
      </div>

    </li>
	<?php
	}
	?>
	 <li class="nav-item">
      <a class="nav-link" href="logout.php"> <?php echo  strtok($_SESSION["loginid"], "-"); ?> Logout</a>
    </li>
	<?php } ?>
  </ul>
</nav>