<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
            <i class="bi bi-calendar-event-fill me-2 fs-3 text-primary"></i>
            <span>SMART EVENT</span>
        </a>

        <button class="navbar-toggler border-0" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#menu" 
                aria-controls="menu" 
                aria-expanded="false" 
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto gap-2">
                <li class="nav-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <a class="nav-link" href="dashboard.php">
                        <i class="bi bi-grid-1x2-fill me-1.5"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item <?php echo $current_page == 'seminar.php' ? 'active' : ''; ?>">
                    <a class="nav-link" href="seminar.php">
                        <i class="bi bi-megaphone-fill me-1.5"></i> Seminar
                    </a>
                </li>

                <li class="nav-item <?php echo $current_page == 'workshop.php' ? 'active' : ''; ?>">
                    <a class="nav-link" href="workshop.php">
                        <i class="bi bi-laptop me-1.5"></i> Workshop
                    </a>
                </li>

                <li class="nav-item <?php echo $current_page == 'lomba.php' ? 'active' : ''; ?>">
                    <a class="nav-link" href="lomba.php">
                        <i class="bi bi-trophy me-1.5"></i> Lomba
                    </a>
                </li>

                <li class="nav-item <?php echo $current_page == 'pelatihan.php' ? 'active' : ''; ?>">
                    <a class="nav-link" href="pelatihan.php">
                        <i class="bi bi-person-fill-up me-1.5"></i> Pelatihan
                    </a>
                </li>

                <li class="nav-item <?php echo $current_page == 'tentang.php' ? 'active' : ''; ?>">
                    <a class="nav-link" href="tentang.php">
                        <i class="bi bi-info-circle me-1.5"></i> Tentang
                    </a>
                </li>


                <li class="nav-item ms-lg-2">
                    <a class="nav-link logout-btn px-3" href="logout.php">
                        <i class="bi bi-box-arrow-right me-1.5"></i> Keluar
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>