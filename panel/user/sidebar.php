  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">

    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">

      <!-- Sidebar user panel (optional) -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="images/<?php echo $logged['image']; ?>" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p><?php echo ucwords($logged['namapetugas']); ?></p>
          <!-- Status -->
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>
      <!-- Sidebar Menu -->
      <ul class="sidebar-menu" data-widget="tree">
		<li class="header">Main Menu</li>
        <!-- Optionally, you can add icons to the links -->
        <li <?php if($thispage == "home") echo "class='active'";?>><a href="../user/"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
        <li <?php if($thispage == "pengaduan") echo "class='active'";?>><a href="pengaduan"><i class="fa fa-bullhorn"></i> <span>Pengaduan</span></a></li>
        <li <?php if($thispage == "petugas") echo "class='active'";?>><a href="petugas"><i class="fa fa-male"></i> <span>Petugas</span></a></li>
        <li  <?php if($thispage == "masyarakat") echo "class='active'";?>><a href="masyarakat"><i class="fa fa-users"></i> <span>Masyarakat</span></a></li>
        <li  <?php if($thispage == "profile") echo "class='active'";?>><a href="profile"><i class="fa fa-user"></i> <span>Profile</span></a></li>
        <?php if($level == "admin"){ ?>
        <li  <?php if($thispage == "report") echo "class='active'";?>><a href="report"><i class="fa fa-book"></i> <span>Report</span></a></li>
        <li class="treeview <?php if($ting == "setting") echo "active";?>">
          <a href="#">
            <i class="fa fa-cogs"></i> <span>Setting</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li  <?php if($thispage == "shome") echo "class='active'";?>><a href="shome"><i class="fa fa-circle-o"></i> <span>Setting Home</span></a></li>
            <li <?php if($thispage == "spanel") echo "class='active'";?>><a href="spanel"><i class="fa fa-circle-o"></i> <span>Setting Panel</span></a></li>
          </ul>
        </li>
        <?php } ?>
        <li><a href="logout"><i class="glyphicon glyphicon-off"></i> <span>Log Out</span></a></li>
      </ul>
      <!-- /.sidebar-menu -->
    </section>
    <!-- /.sidebar -->
  </aside>